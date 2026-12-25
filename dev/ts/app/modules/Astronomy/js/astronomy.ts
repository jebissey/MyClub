import { t } from "/app/modules/Common/js/i18n.js";

/**
 * Astronomy module: Sun, Moon and naked-eye planets.
 * Looking south: East on the left (negative), West on the right (positive), azimuth beyond ±90° is possible.
 */

const BODIES = [
    { name: 'Sun', key: 'astronomy.sun', color: '#ffdd44', size: 18, nakedEye: true },
    { name: 'Moon', key: 'astronomy.moon', color: '#e0e0e0', size: 14, nakedEye: true },
    { name: 'Mercury', key: 'astronomy.mercury', color: '#b0b0b0', size: 8, nakedEye: true },
    { name: 'Venus', key: 'astronomy.venus', color: '#f5e6c8', size: 10, nakedEye: true },
    { name: 'Mars', key: 'astronomy.mars', color: '#ff6b4a', size: 9, nakedEye: true },
    { name: 'Jupiter', key: 'astronomy.jupiter', color: '#e8c48a', size: 12, nakedEye: true },
    { name: 'Saturn', key: 'astronomy.saturn', color: '#f0d090', size: 11, nakedEye: true },
];

const AZIMUTH_LIMIT = 120; // degrees from the South, beyond ±90° so that summer sunrises and sunsets fit

const escapeHtml = (text) => String(text).replace(/[&<>"']/g, (c) => (
    { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
));

class AstronomyManager {
    constructor(config = {}) {
        this.observer = new Astronomy.Observer(
            config.latitude ?? 48.8566,
            config.longitude ?? 2.3522,
            0
        );
        this.currentDate = this.parseDate(config.currentDate);
    }

    labelOf(body) {
        return t(body.key);
    }

    parseDate(value) {
        if (typeof value === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(value)) {
            const parsed = new Date(value + 'T00:00:00');
            if (!isNaN(parsed.getTime())) {
                return parsed;
            }
        }
        return new Date();
    }

    init() {
        document.getElementById('currentDateLabel').textContent =
            this.currentDate.toLocaleDateString(undefined, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });

        this.setupLocationForm();
        this.setupDatePicker();
        this.setupTimeSlider();
        this.refreshAll();
    }

    // ── Date picker ──────────────────────────────────────────────────────

    setupDatePicker() {
        const label = document.getElementById('currentDateLabel');
        const picker = document.getElementById('datePicker');

        label.addEventListener('click', () => {
            if (typeof picker.showPicker === 'function') {
                picker.showPicker();
            } else {
                picker.click();
            }
        });

        picker.addEventListener('change', () => {
            if (!picker.value) return;
            const url = new URL(window.location.href);
            url.searchParams.set('date', picker.value);
            url.searchParams.delete('saved');
            window.location.href = url.toString();
        });
    }

    // ── Location ─────────────────────────────────────────────────────────

    setupLocationForm() {
        const btnGeo = document.getElementById('btnGeo');
        btnGeo.addEventListener('click', () => this.handleGeolocation());
        // The lat/lng/name form is submitted natively to /astronomy/save.
    }

    handleGeolocation() {
        if (!navigator.geolocation) {
            this.setStatus(t('astronomy.geolocation_not_supported'));
            return;
        }
        this.setStatus(t('astronomy.searching_position'));
        navigator.geolocation.getCurrentPosition(
            (pos) => this.onGeolocationSuccess(pos),
            () => this.setStatus(t('astronomy.position_unavailable')),
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }

    onGeolocationSuccess(pos) {
        document.getElementById('lat').value = pos.coords.latitude.toFixed(5);
        document.getElementById('lng').value = pos.coords.longitude.toFixed(5);
        document.getElementById('locName').value = t('astronomy.my_position');
        document.getElementById('locationForm').requestSubmit();
    }

    setStatus(msg) {
        const el = document.getElementById('locStatus');
        if (el) el.textContent = msg;
    }

    // ── Time slider ──────────────────────────────────────────────────────

    setupTimeSlider() {
        const slider = document.getElementById('timeSlider');
        const now = new Date();
        const minutes = now.getHours() * 60 + now.getMinutes();

        slider.value = minutes;
        this.updateTimeLabel(minutes);

        slider.addEventListener('input', () => {
            const mins = parseInt(slider.value, 10);
            this.updateTimeLabel(mins);
            this.updateSky(mins);
            this.updatePlanetDetails(mins);
        });
    }

    updateTimeLabel(totalMinutes) {
        const h = Math.floor(totalMinutes / 60);
        const m = totalMinutes % 60;
        document.getElementById('timeLabel').textContent =
            String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0');
    }

    dateAtMinutes(totalMinutes) {
        const d = new Date(this.currentDate);
        d.setHours(0, 0, 0, 0);
        d.setMinutes(totalMinutes);
        return d;
    }

    // ── Astronomy Engine calculations ────────────────────────────────────

    getEquatorial(bodyName, date) {
        return Astronomy.Equator(bodyName, date, this.observer, true, true);
    }

    getHorizontal(bodyName, date) {
        const equ = this.getEquatorial(bodyName, date);
        return Astronomy.Horizon(date, this.observer, equ.ra, equ.dec, 'normal');
    }

    /**
     * Astronomical azimuth → "looking south" azimuth
     * Astronomy Engine: 0 = North, 90 = East, 180 = South, 270 = West
     * We want: 0 = South, positive = West, negative = East
     */
    toSouthAzimuth(azFromNorth) {
        let az = azFromNorth - 180;
        if (az > 180) az -= 360;
        if (az < -180) az += 360;
        return az;
    }

    searchRiseSet(bodyName, direction /* +1 rise, -1 set */) {
        try {
            const start = new Date(this.currentDate);
            start.setHours(0, 0, 0, 0);
            const result = Astronomy.SearchRiseSet(bodyName, this.observer, direction, start, 1);
            return result ? result.date : null;
        } catch (e) {
            return null;
        }
    }

    formatTime(date) {
        if (!date) return '—';
        return date.toLocaleTimeString(undefined, { hour: '2-digit', minute: '2-digit' });
    }

    // ── Rise and set table ───────────────────────────────────────────────

    refreshRiseSetTable() {
        const tbody = document.querySelector('#riseSetTable tbody');
        tbody.innerHTML = '';

        for (const body of BODIES) {
            const rise = this.searchRiseSet(body.name, +1);
            const set = this.searchRiseSet(body.name, -1);

            const now = new Date();
            const hor = this.getHorizontal(body.name, now);
            const visible = hor.altitude > 0;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <span class="badge me-1" style="background:${body.color}; width:12px; height:12px; display:inline-block;"></span>
                    ${escapeHtml(this.labelOf(body))}
                </td>
                <td>${this.formatTime(rise)}</td>
                <td>${this.formatTime(set)}</td>
                <td>${visible ? '✓' : '—'}</td>
            `;
            tbody.appendChild(tr);
        }
    }

    // ── Animated sky ─────────────────────────────────────────────────────

    updateSky(totalMinutes) {
        const container = document.getElementById('skyObjects');
        container.innerHTML = '';

        const date = this.dateAtMinutes(totalMinutes);
        const width = container.clientWidth;
        const height = container.clientHeight;

        const azToX = (az) => {
            const clamped = Math.max(-AZIMUTH_LIMIT, Math.min(AZIMUTH_LIMIT, az));
            return ((clamped + AZIMUTH_LIMIT) / (2 * AZIMUTH_LIMIT)) * width;
        };

        const altToY = (alt) => {
            const a = Math.max(0, Math.min(90, alt));
            return height - (a / 90) * (height * 0.92) - 8;
        };

        for (const body of BODIES) {
            const hor = this.getHorizontal(body.name, date);
            const az = this.toSouthAzimuth(hor.azimuth);
            const alt = hor.altitude;

            if (alt < -5) continue;

            const x = azToX(az);
            const y = altToY(Math.max(0, alt));

            const el = document.createElement('div');
            el.className = 'sky-body position-absolute rounded-circle d-flex align-items-center justify-content-center';
            el.style.cssText = `
                left: ${x}px;
                top: ${y}px;
                width: ${body.size}px;
                height: ${body.size}px;
                background: ${body.color};
                transform: translate(-50%, -50%);
                box-shadow: 0 0 8px ${body.color};
                font-size: 9px;
                color: #111;
            `;
            const label = this.labelOf(body);
            el.title = `${label}\n${t('astronomy.altitude')}: ${alt.toFixed(1)}°\n`
                + `${t('astronomy.azimuth')} (${t('astronomy.south')}): ${az.toFixed(1)}°`;
            el.textContent = label[0];
            container.appendChild(el);
        }
    }

    // ── Planet details ───────────────────────────────────────────────────

    updatePlanetDetails(totalMinutes) {
        const tbody = document.querySelector('#planetDetailsTable tbody');
        tbody.innerHTML = '';

        const date = this.dateAtMinutes(totalMinutes);

        for (const body of BODIES) {
            if (!body.nakedEye) continue;

            const hor = this.getHorizontal(body.name, date);
            const az = this.toSouthAzimuth(hor.azimuth);

            let mag = '—';
            let illum = '—';

            try {
                if (body.name !== 'Sun') {
                    const ill = Astronomy.Illumination(body.name, date);
                    mag = ill.mag.toFixed(1);
                    if (ill.phase_fraction !== undefined) {
                        illum = (ill.phase_fraction * 100).toFixed(0) + ' %';
                    }
                }
            } catch (_) { /* ignore */ }

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <span class="badge me-1" style="background:${body.color}; width:10px; height:10px; display:inline-block;"></span>
                    ${escapeHtml(this.labelOf(body))}
                </td>
                <td>${hor.altitude.toFixed(1)}°</td>
                <td>${az.toFixed(1)}°</td>
                <td>${mag}</td>
                <td>${illum}</td>
            `;
            tbody.appendChild(tr);
        }
    }

    // ── Global refresh ───────────────────────────────────────────────────

    refreshAll() {
        const slider = document.getElementById('timeSlider');
        const mins = parseInt(slider.value, 10);
        this.refreshRiseSetTable();
        this.updateSky(mins);
        this.updatePlanetDetails(mins);
    }
}

const astronomy = new AstronomyManager(window.astroConfig ?? {});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => astronomy.init());
} else {
    astronomy.init();
}

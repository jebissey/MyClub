import CalendarService from './CalendarService.js';
import DateUtils from './DateUtils.js';

export default class GoogleCalendar extends CalendarService {

    // @phpContract event: EventDetailRow
    getUrl() {
        const event = this.event;
        const base = 'https://calendar.google.com/calendar/render';

        const dates =
            `${DateUtils.formatForGoogle(this.startTime)}/` +
            `${DateUtils.formatForGoogle(this.endTime)}`;

        return `${base}?action=TEMPLATE` +
            `&text=${encodeURIComponent(event.summary)}` +
            `&dates=${encodeURIComponent(dates)}` +
            `&details=${encodeURIComponent(this.getDetailsText())}` +
            `&location=${encodeURIComponent(event.location)}`;
    }
}

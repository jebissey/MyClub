import CalendarService from './CalendarService.js';
import DateUtils from './DateUtils.js';

export default class ICalCalendar extends CalendarService {

    // @phpContract event: EventDetailRow
    download() {
        const event = this.event;
        const content = `
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//YourApp//EN
BEGIN:VEVENT
UID:${Date.now()}@yourapp.com
DTSTAMP:${DateUtils.formatForICS(new Date())}
DTSTART:${DateUtils.formatForICS(this.startTime)}
DTEND:${DateUtils.formatForICS(this.endTime)}
SUMMARY:${event.summary}
DESCRIPTION:${this.getDetailsText().replace(/\n/g, '\\n')}
LOCATION:${event.location}
END:VEVENT
END:VCALENDAR`.trim();

        const blob = new Blob([content], { type: 'text/calendar;charset=utf-8' });
        const url = URL.createObjectURL(blob);

        const a = document.createElement('a');
        a.href = url;
        a.download = `${event.summary.replace(/\s+/g, '_')}.ics`;
        a.click();

        URL.revokeObjectURL(url);
    }
}

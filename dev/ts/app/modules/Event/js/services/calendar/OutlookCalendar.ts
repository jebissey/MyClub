import CalendarService from './CalendarService.js';

export default class OutlookCalendar extends CalendarService {

    // @phpContract event: EventDetailRow
    getUrl() {
        const event = this.event;
        const base = 'https://outlook.live.com/calendar/0/deeplink/compose';

        return `${base}?subject=${encodeURIComponent(event.summary)}` +
            `&startdt=${encodeURIComponent(this.startTime.toISOString())}` +
            `&enddt=${encodeURIComponent(this.endTime.toISOString())}` +
            `&body=${encodeURIComponent(this.getDetailsText())}` +
            `&location=${encodeURIComponent(event.location)}`;
    }
}

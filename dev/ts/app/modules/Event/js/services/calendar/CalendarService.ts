export default class CalendarService {

    // @phpContract event: EventDetailRow
    constructor(event) {
        this.event = event;
        this.startTime = new Date(event.startTime);
        this.endTime = new Date(
            this.startTime.getTime() + event.duration * 1000
        );
    }

    // @phpContract event: EventDetailRow
    getDetailsText() {
        const event = this.event;
        return `${event.description}\n\nPlus d'infos : ${window.location.href}`;
    }
}

export default class ChartPanel {
    #wrapper: HTMLElement;
    #spinner: HTMLElement;
    #error: HTMLElement;

    constructor(wrapperId: string, spinnerId: string, errorId: string) {
        this.#wrapper = document.getElementById(wrapperId)!;
        this.#spinner = document.getElementById(spinnerId)!;
        this.#error   = document.getElementById(errorId)!;
    }

    setLoading(loading: boolean): void {
        this.#spinner.classList.toggle('d-none', !loading);
        this.#wrapper.classList.toggle('d-none',  loading);
        this.#error.classList.add('d-none');
    }

    showError(message: string): void {
        this.#spinner.classList.add('d-none');
        this.#wrapper.classList.add('d-none');
        this.#error.textContent = message;
        this.#error.classList.remove('d-none');
    }
}
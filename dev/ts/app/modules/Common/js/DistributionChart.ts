import ChartPanel from './ChartPanel.js';

export interface DistributionEntry {
    tranche: string;
    count: number;
    isHighlighted: boolean;
}

const COLORS = {
    orange:    { bg: 'rgba(255, 159, 64, 0.6)', border: 'rgba(255, 159, 64, 1)' },
    highlight: 'rgba(255, 99, 132, 1)',
};

const POINT = { default: 5, currentUser: 10, hover: 12 };

export default class DistributionChart {
    #panel;
    #instance: InstanceType<typeof Chart> | null = null;

    constructor() {
        this.#panel = new ChartPanel(
            'creationTimeChartWrapper',
            'creationTimeSpinner',
            'creationTimeError',
        );
    }

    destroy() {
        this.#instance?.destroy();
        this.#instance = null;
    }

    setLoading(loading: boolean): void { this.#panel.setLoading(loading); }
    showError(message: string): void  { this.#panel.showError(message);  }

    // @phpContract entry: DurationBucket
    render(rawData: DistributionEntry[]): void {
        const points = rawData.map((entry) => {
            const { tranche, count, isHighlighted } = entry;

            return {
                x: tranche,
                y: count,
                isHighlighted,
                radius: isHighlighted ? POINT.currentUser : POINT.default,
            };
        });

        this.#panel.setLoading(false);

        this.#instance = new Chart(
            (document.getElementById('creationTimeChart') as HTMLCanvasElement).getContext('2d')!,
            {
                type: 'line',
                data: {
                    datasets: [{
                        data:                 points,
                        backgroundColor:      COLORS.orange.bg,
                        borderColor:          COLORS.orange.border,
                        tension:              0.4,
                        showLine:             false,
                        pointBackgroundColor: points.map(p =>
                            p.isHighlighted ? COLORS.highlight : COLORS.orange.border
                        ),
                        pointRadius:      points.map(p => p.radius),
                        pointHoverRadius: POINT.hover,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        // beginAtZero and stepSize are ignored by a logarithmic scale
                        y: {
                            beginAtZero: true,
                            type: 'logarithmic',
                            ticks: {
                                stepSize: 1,
                                callback: (v: number | string) => Number.isInteger(v) ? v : null,
                            },
                            title: { display: true, text: 'Nombre de pages' },
                        } as object,
                        x: { title: { display: true, text: 'Temps de création (ms)' } },
                    },
                    plugins: { legend: { display: false } },
                },
            }
        );
    }
}
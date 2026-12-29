import ChartPanel from './ChartPanel.js';

export interface TrendEntry {
    label: string;
    count: number;
    avgDuration: number | null;
}

const TEAL = { bg: 'rgba(75, 192, 192, 0.5)', border: 'rgba(75, 192, 192, 1)' };

export default class TrendChart {
    #panel;
    #instance: InstanceType<typeof Chart> | null = null;

    constructor() {
        this.#panel = new ChartPanel(
            'creationTimeTrendWrapper',
            'creationTimeTrendSpinner',
            'creationTimeTrendError',
        );
    }

    destroy() {
        this.#instance?.destroy();
        this.#instance = null;
    }

    setLoading(loading: boolean): void { this.#panel.setLoading(loading); }
    showError(message: string): void  { this.#panel.showError(message);  }

    // @phpContract d: DurationTrendPoint
    render(rawData: TrendEntry[]): void {
        const labels   = rawData.map(d => d.label);
        const maxCount = Math.max(...rawData.map(d => d.count), 1);

        const points = rawData
            .map((d, i) => ({
                x:     i,
                y:     d.avgDuration,
                r:     Math.max(4, Math.round(Math.sqrt(d.count / maxCount) * 28)),
                label: d.label,
                count: d.count,
            }))
            .filter((p): p is typeof p & { y: number } => p.y !== null && p.y > 0);

        this.#panel.setLoading(false);

        this.#instance = new Chart(
            (document.getElementById('creationTimeTrendChart') as HTMLCanvasElement).getContext('2d')!,
            {
                type: 'bubble',
                data: {
                    datasets: [{
                        label:           'Durée moy. de création',
                        data:            points,
                        backgroundColor: TEAL.bg,
                        borderColor:     TEAL.border,
                        borderWidth:     1,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            title: { display: true, text: 'Période' },
                            ticks: {
                                stepSize:    1,
                                maxRotation: 45,
                                minRotation: 0,
                                callback:    (_: unknown, i: number) => labels[i] ?? '',
                            },
                            min: -0.5,
                            max: 11.5,
                        },
                        y: {
                            beginAtZero: true,
                            title: { display: true, text: 'Durée moy. (ms)' },
                        },
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => [
                                    `Période : ${labels[(ctx.raw as { x: number; y: number; count: number }).x] ?? (ctx.raw as { x: number; y: number; count: number }).x}`,
                                    `Durée moy. : ${(ctx.raw as { x: number; y: number; count: number }).y} ms`,
                                    `Pages : ${(ctx.raw as { x: number; y: number; count: number }).count}`,
                                ],
                            },
                        },
                    },
                },
            }
        );
    }
}
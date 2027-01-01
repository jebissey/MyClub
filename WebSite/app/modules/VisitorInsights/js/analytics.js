import Chart from 'https://cdn.jsdelivr.net/npm/chart.js@3.9.1/auto/+esm';
import { t } from "/app/modules/Common/js/i18n.js";
const colorPalette = [
    '#36A2EB', '#FF6384', '#4BC0C0', '#FFCE56', '#9966FF',
    '#FF9F40', '#8BC34A', '#FF5722', '#607D8B', '#009688'
];
const commonOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'right',
            labels: {
                boxWidth: 10,
                padding: 10,
                font: { size: 10 }
            }
        }
    }
};
const createPieChart = (id, data) => {
    new Chart(document.getElementById(id), {
        type: 'pie',
        data: {
            labels: data.labels,
            datasets: [{
                    data: data.data,
                    backgroundColor: colorPalette,
                    borderWidth: 1
                }]
        },
        options: commonOptions
    });
};
const createBarChart = (id, data) => {
    new Chart(document.getElementById(id), {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [{
                    label: t('visitor_insights.analytics.visits'),
                    data: data.data,
                    backgroundColor: colorPalette[0],
                    borderWidth: 1
                }]
        },
        options: {
            ...commonOptions,
            scales: {
                y: { beginAtZero: true },
                x: { maxRotation: 45, minRotation: 45 }
            }
        }
    });
};
// Rows are in UTC: hours are shown in the time zone of the browser
const createPeakHoursChart = (id, rows) => {
    const series = [
        {
            key: 'connectedVisitors',
            label: t('visitor_insights.analytics.connected_visitors'),
            color: 'rgba(40, 167, 69, 0.8)'
        },
        {
            key: 'anonymousVisitors',
            label: t('visitor_insights.analytics.anonymous_visitors'),
            color: 'rgba(54, 162, 235, 0.8)'
        },
        {
            key: 'indexingBots',
            label: t('visitor_insights.analytics.indexing_bots'),
            color: 'rgba(253, 126, 20, 0.8)'
        },
        {
            key: 'securityProbes',
            label: t('visitor_insights.analytics.security_probes'),
            color: 'rgba(220, 53, 69, 0.8)'
        }
    ];
    const totals = series.map(() => new Array(24).fill(0));
    rows.forEach(row => {
        const hour = new Date(`${row.utcHour.replace(' ', 'T')}:00:00Z`).getHours();
        series.forEach(({ key }, i) => totals[i][hour] += row[key]);
    });
    // Joins the tops of the connected visitor bars, which are at the bottom of the stack
    const connectedLine = {
        type: 'line',
        label: t('visitor_insights.analytics.connected_visitors'),
        data: totals[0],
        stack: 'connectedLine',
        order: -1,
        borderColor: 'rgb(20, 108, 67)',
        backgroundColor: 'rgb(20, 108, 67)',
        borderWidth: 2,
        pointRadius: 3,
        tension: 0
    };
    const isBar = datasetIndex => datasetIndex < series.length;
    new Chart(document.getElementById(id), {
        type: 'bar',
        data: {
            labels: Array.from({ length: 24 }, (_, hour) => `${String(hour).padStart(2, '0')}:00`),
            datasets: [
                ...series.map(({ label, color }, i) => ({
                    label,
                    data: totals[i],
                    backgroundColor: color
                })),
                connectedLine
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                // The line repeats the connected visitor bars: it has no legend entry and no tooltip line
                legend: { labels: { filter: item => isBar(item.datasetIndex) } },
                tooltip: { filter: item => isBar(item.datasetIndex) }
            },
            scales: {
                x: { stacked: true },
                y: { stacked: true, beginAtZero: true }
            }
        }
    });
};
document.addEventListener('DOMContentLoaded', () => {
    const data = window.analyticsData;
    createPeakHoursChart('peakHoursChart', data.hourly);
    createPieChart('osChart', data.os);
    createPieChart('browserChart', data.browser);
    createBarChart('resolutionChart', data.resolution);
    new Chart(document.getElementById('typeChart'), {
        type: 'doughnut',
        data: {
            labels: data.type.labels,
            datasets: [{
                    data: data.type.data,
                    backgroundColor: colorPalette,
                    borderWidth: 1
                }]
        },
        options: commonOptions
    });
});

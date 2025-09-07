import Chart from 'chart.js/auto'; 

function initBorrowingsChart() {
    // 1. Find the canvas element on the page.
    const canvas = document.getElementById('borrowingsChart');

    // 2. If the canvas element doesn't exist on this page, STOP immediately.
    if (!canvas) {
        return;
    }

    // 3. Before trying to parse, check if the data attribute actually exists.
    const chartDataAttribute = canvas.dataset.chartData;
    if (!chartDataAttribute) {
        console.error('The chart canvas is missing the required data-chart-data attribute.');
        return;
    }

    // 4. Only parse the data if we're sure it exists.
    const chartData = JSON.parse(chartDataAttribute);

    // 5. Initialize the chart. This will now work because 'Chart' is defined.
    new Chart(canvas.getContext('2d'), {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Books Issued',
                data: chartData.data,
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                borderColor: 'rgba(78, 115, 223, 1)',
                borderWidth: 3,
                pointRadius: 3,
                pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += context.parsed.y + ' books';
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
}

// Run our chart initialization function after the page has fully loaded.
document.addEventListener('DOMContentLoaded', initBorrowingsChart);
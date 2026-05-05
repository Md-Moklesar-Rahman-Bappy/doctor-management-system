// ==========================================
// Dashboard Charts - dashboard.js
// ==========================================

// Use script tag approach for Chart.js since it's loaded via CDN in Blade
// This file handles the chart initialization

document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit for Chart.js to load from CDN
    const checkChart = setInterval(() => {
        if (typeof Chart !== 'undefined') {
            clearInterval(checkChart);
            initCharts();
        }
    }, 100);

    // Timeout after 5 seconds
    setTimeout(() => clearInterval(checkChart), 5000);
});

function initCharts() {
    fetch('/api/dashboard-chart-data')
        .then(res => res.json())
        .then(data => {
            // Prescriptions Chart - Colorful Gradient
            const ctx1 = document.getElementById('prescriptionsChart')?.getContext('2d');
            if (ctx1) {
                const gradient = ctx1.createLinearGradient(0, 0, 0, 300);
                gradient.addColorStop(0, 'rgba(99, 102, 241, 0.2)');
                gradient.addColorStop(1, 'rgba(139, 92, 246, 0.05)');

                new Chart(ctx1, {
                    type: 'line',
                    data: {
                        labels: data.prescriptions.labels,
                        datasets: [{
                            label: 'Prescriptions',
                            data: data.prescriptions.data,
                            borderColor: '#6366f1',
                            backgroundColor: gradient,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                            pointHoverRadius: 8,
                            pointBackgroundColor: '#6366f1',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            borderWidth: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: '#f1f5f9'
                                }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            // Gender Chart - Vibrant Colors
            const ctx2 = document.getElementById('genderChart')?.getContext('2d');
            if (ctx2) {
                new Chart(ctx2, {
                    type: 'doughnut',
                    data: {
                        labels: ['Male', 'Female', 'Other'],
                        datasets: [{
                            data: [data.gender.male, data.gender.female, data.gender.other],
                            backgroundColor: ['#6366f1', '#10b981', '#f59e0b'],
                            borderWidth: 0,
                            hoverOffset: 8,
                            hoverBorderWidth: 2,
                            hoverBorderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true,
                                    font: {
                                        size: 13,
                                        weight: '500'
                                    }
                                }
                            }
                        }
                    }
                });
            }
        })
        .catch(err => console.error('Chart data error:', err));
}

const ctx_first = document.getElementById('myChart-first').getContext('2d');
const ctx_second = document.getElementById('myChart-second').getContext('2d');
const ctx_third = document.getElementById('myChart-third').getContext('2d');
const ctx_fourth = document.getElementById('myChart-fourth').getContext('2d');
function doChart(ctx) {
    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
            datasets: [{
                label: 'Monthly Sales',
                data: [12, 19, 3, 5, 2, 3, 7],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(199, 199, 199, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(199, 199, 199, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });    
}

doChart(ctx_first)
doChart(ctx_second)
doChart(ctx_third)
doChart(ctx_fourth)

const linectx_first = document.getElementById('lineChart-first').getContext('2d');
const linectx_second = document.getElementById('lineChart-second').getContext('2d');
const linectx_third = document.getElementById('lineChart-third').getContext('2d');
function doLineChart(ctx) {
    const lineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
            datasets: [{
                label: 'Monthly Revenue',
                data: [15, 25, 10, 30, 20, 35, 50],
                backgroundColor: 'rgba(97, 218, 251, 0.2)',
                borderColor: '#61dafb',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: '#61dafb'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#61dafb'
                    }
                },
                y: {
                    ticks: {
                        color: '#61dafb',
                        beginAtZero: true
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    }
                }
            }
        }
    });
}

doLineChart(linectx_first)
doLineChart(linectx_second)
doLineChart(linectx_third)


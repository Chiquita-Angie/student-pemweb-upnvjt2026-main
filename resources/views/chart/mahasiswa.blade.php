<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chart Mahasiswa per Angkatan</title>

    {{-- Bootstrap 5 CSS --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <style>
        body {
            background-color: #f0f4f8;
        }
        .card-chart {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .card-header-custom {
            background: linear-gradient(135deg, #1e3a5f, #2e86de);
            color: white;
            border-radius: 16px 16px 0 0 !important;
            padding: 1.25rem 1.5rem;
        }
        .card-header-custom h5 {
            margin: 0;
            font-weight: 600;
            font-size: 1.1rem;
        }
        .chart-container {
            position: relative;
            height: 400px;
            padding: 1.5rem;
        }
    </style>
</head>
<body>

<div class="container py-5">

    {{-- Judul Halaman --}}
    <div class="mb-4">
        <h2 class="fw-bold text-dark">Dashboard Statistik Mahasiswa</h2>
        <p class="text-muted">Visualisasi jumlah mahasiswa berdasarkan angkatan</p>
    </div>

    {{-- Card Chart --}}
    <div class="card card-chart">

        {{-- Card Header --}}
        <div class="card-header card-header-custom">
            <h5>📊 Jumlah Mahasiswa tiap Angkatan</h5>
        </div>

        {{-- Card Body: Canvas Chart --}}
        <div class="card-body p-0">
            <div class="chart-container">
                <canvas id="studentChart"></canvas>
            </div>
        </div>

        {{-- Card Footer: Info ringkas --}}
        <div class="card-footer bg-white border-top-0 rounded-bottom px-4 pb-3">
            <small class="text-muted">
                Total angkatan tercatat: <strong>{{ count($labels) }}</strong> &nbsp;|&nbsp;
                Total mahasiswa: <strong>{{ array_sum($totals) }}</strong>
            </small>
        </div>

    </div>

</div>

{{-- Bootstrap 5 JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Script Chart.js --}}
<script>
    // Data dari Laravel (di-encode ke JSON agar aman dipakai JS)
    const labels = @json($labels);
    const totals = @json($totals);

    // Konfigurasi Chart.js - Line Chart
    const ctx = document.getElementById('studentChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Mahasiswa',
                data: totals,
                fill: true,                              // Area di bawah garis diisi
                backgroundColor: 'rgba(46, 134, 222, 0.15)',
                borderColor: '#2e86de',
                borderWidth: 2.5,
                pointBackgroundColor: '#1e3a5f',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8,
                tension: 0.4,                            // Garis melengkung (smooth)
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: { size: 13 },
                        color: '#333'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ' ' + context.parsed.y + ' mahasiswa';
                        }
                    }
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Angkatan',
                        font: { size: 13, weight: '600' },
                        color: '#555'
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Jumlah Mahasiswa',
                        font: { size: 13, weight: '600' },
                        color: '#555'
                    },
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,                     // Jarak antar tick = 1
                        precision: 0                     // Tanpa desimal
                    }
                }
            }
        }
    });
</script>

</body>
</html>


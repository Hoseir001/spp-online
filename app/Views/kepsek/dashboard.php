<?= $this->extend('layouts/kepsek') ?>

<?= $this->section('content') ?>
<!-- CDN Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="row g-4 mb-4">
    <!-- Card Total Pendapatan -->
    <div class="col-md-6 col-lg-6">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body p-4">
                <h6 class="text-white-50">Total SPP Masuk (Lunas)</h6>
                <h2 class="fw-bold m-0">Rp <?= number_format($total_lunas, 0, ',', '.') ?></h2>
            </div>
        </div>
    </div>

    <!-- Card Total Tunggakan -->
    <div class="col-md-6 col-lg-6">
        <div class="card border-0 shadow-sm bg-danger text-white">
            <div class="card-body p-4">
                <h6 class="text-white-50">Total Sisa Tunggakan (Belum Bayar)</h6>
                <h2 class="fw-bold m-0">Rp <?= number_format($total_tunggakan, 0, ',', '.') ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Grafik Batang Bulanan -->
    <div class="col-12 col-lg-8 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-dark">Arus Keuangan SPP Per Bulan</h6>
            </div>
            <div class="card-body p-4">
                <canvas id="monthlyChart" style="max-height: 350px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Grafik Donat (Rasio Persentase) -->
    <div class="col-12 col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-dark">Rasio Pembayaran</h6>
            </div>
            <div class="card-body p-4 d-flex align-items-center justify-content-center">
                <canvas id="ratioChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. SETUP GRAPH BULANAN (BAR CHART)
    const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
    const monthlyChart = new Chart(ctxMonthly, {
        type: 'bar',
        data: {
            labels: <?= $months ?>,
            datasets: [
                {
                    label: 'Pendapatan (Rp)',
                    data: <?= $lunas_chart ?>,
                    backgroundColor: '#198754', // Hijau
                    borderWidth: 0
                },
                {
                    label: 'Tunggakan (Rp)',
                    data: <?= $tunggakan_chart ?>,
                    backgroundColor: '#dc3545', // Merah
                    borderWidth: 0
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // 2. SETUP GRAPH DONAT (DOUGHNUT CHART)
    const ctxRatio = document.getElementById('ratioChart').getContext('2d');
    const ratioChart = new Chart(ctxRatio, {
        type: 'doughnut',
        data: {
            labels: ['Lunas', 'Belum Bayar'],
            datasets: [{
                data: [<?= $total_lunas ?>, <?= $total_tunggakan ?>],
                backgroundColor: ['#198754', '#dc3545'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true
        }
    });
</script>
<?= $this->endSection() ?>
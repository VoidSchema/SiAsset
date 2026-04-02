<!-- Main Beranda Dashboard -->
<?php include('beranda/judul.php') ?>
<?php include('beranda/statistik.php') ?>
<?php include('beranda/persentase.php') ?>
<?php include('beranda/transaksi.php') ?>

<!-- Chart.js Injection -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Shared Chart Variables for Light/Dark mode compatibility
    const root = document.documentElement;
    const isDark = root.getAttribute('data-bs-theme') === 'dark';
    
    // Warna tema khusus EAM
    const colors = {
        primary: getComputedStyle(root).getPropertyValue('--accent').trim() || '#3b82f6',
        success: '#10b981',
        warning: '#f59e0b',
        danger: '#ef4444',
        info: '#0ea5e9',
        purple: '#8b5cf6',
        text: isDark ? '#e2e8f0' : '#475569',
        border: isDark ? '#334155' : '#e2e8f0'
    };

    Chart.defaults.color = colors.text;
    Chart.defaults.borderColor = colors.border;
    Chart.defaults.font.family = "'Inter', sans-serif";

    // 1. Inisialisasi Doughnut Chart (Distribusi Status)
    const statusCtx = document.getElementById('statusChart');
    if(statusCtx) {
        <?php
        $statusLabels = array_keys($status_dist ?? []);
        $statusData = array_values($status_dist ?? []);
        ?>
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($statusLabels) ?>,
                datasets: [{
                    data: <?= json_encode($statusData) ?>,
                    backgroundColor: [colors.success, colors.warning, colors.info, colors.danger, colors.primary],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { boxWidth: 12, padding: 20 }
                    }
                }
            }
        });
    }

    // 2. Inisialisasi Bar Chart (Top 5 Kategori)
    const categoryCtx = document.getElementById('categoryChart');
    if(categoryCtx) {
        <?php
        $catLabels = array_column($kategori_chart ?? [], 'nama_kategori');
        $catData = array_column($kategori_chart ?? [], 'total_nilai');
        ?>
        new Chart(categoryCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($catLabels) ?>,
                datasets: [{
                    label: 'Nilai Kapitalisasi (Rp)',
                    data: <?= json_encode($catData) ?>,
                    backgroundColor: colors.primary,
                    borderRadius: 6,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) return 'Rp ' + (value / 1000000) + ' Jt';
                                return 'Rp ' + value;
                            }
                        },
                        grid: { borderDash: [4, 4] }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
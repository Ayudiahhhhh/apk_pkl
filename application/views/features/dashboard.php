<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading with Gradient Background -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4 p-4 rounded" style="background: linear-gradient(135deg, #6e81d4ff 0%, #764ba2 100%); color: white;">
        <div>
            <h1 class="h2 mb-2 text-white">
                <i class="fas fa-truck-loading mr-3"></i><?= ucfirst($this->session->userdata('level')); ?> Dashboard
            </h1>
            <p class="mb-0 text-white-50">
                <i class="fas fa-chart-line mr-2"></i>Ringkasan metrik <?= $this->session->userdata('level'); ?> dan performa per toko
            </p>
        </div>
        <div class="text-right">
            <div class="text-white-50 small">
                <i class="fas fa-calendar-alt mr-1"></i><?= date('d F Y'); ?>
            </div>
            <div class="text-white-50 small">
                <i class="fas fa-clock mr-1"></i><?= date('H:i'); ?> WIB
            </div>
        </div>
    </div>

    <!-- Summary Cards with Enhanced Styling -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg h-100 card-hover" style="border-radius: 15px; overflow: hidden;">
                <div class="card-body p-4" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: white;">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-2 letter-spacing">
                                <i class="fas fa-store mr-1"></i>Jumlah Toko
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-white counter" data-target="<?= (int)($total_toko ?? 0); ?>">0</div>
                            <div class="text-white-50 small mt-1">
                                <i class="fas fa-arrow-up mr-1"></i>Toko Aktif
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-white bg-opacity-20 p-3 rounded-circle">
                                <i class="fas fa-store fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg h-100 card-hover" style="border-radius: 15px; overflow: hidden;">
                <div class="card-body p-4" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); color: white;">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-2 letter-spacing">
                                <i class="fas fa-exchange-alt mr-1"></i>Total Transaksi
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-white counter" data-target="<?= (int)($total_transaksi ?? 0); ?>"><?= (int)($total_transaksi ?? 0); ?></div>
                            <div class="text-white-50 small mt-1">
                                <i class="fas fa-chart-line mr-1"></i>Transaksi
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-white bg-opacity-20 p-3 rounded-circle">
                                <i class="fas fa-truck-loading fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg h-100 card-hover" style="border-radius: 15px; overflow: hidden;">
                <div class="card-body p-4" style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); color: white;">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-2 letter-spacing">
                                <i class="fas fa-cubes mr-1"></i>Total Item
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-white counter" data-target="<?= (int)($total_item ?? 0); ?>"><?= (int)($total_item ?? 0); ?></div>
                            <div class="text-white-50 small mt-1">
                                <i class="fas fa-boxes mr-1"></i>Item
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-white bg-opacity-20 p-3 rounded-circle">
                                <i class="fas fa-cubes fa-2x text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($current_level === 'admin' && !empty($per_user)): ?>
    <!-- Per User Summary (Admin Only) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-users mr-2"></i>Ringkasan <?= $this->session->userdata('level'); ?> per User
            </h6>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3"><i class="fas fa-chart-bar mr-1"></i>Visualisasi data per user dalam bentuk grafik</p>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header py-3 bg-gradient-info">
                            <h6 class="m-0 font-weight-bold text-white">
                                <i class="fas fa-store mr-2"></i>Total Toko per User
                            </h6>
                        </div>
                        <div class="card-body">
                            <canvas id="chartUserToko" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header py-3 bg-gradient-success">
                            <h6 class="m-0 font-weight-bold text-white">
                                <i class="fas fa-exchange-alt mr-2"></i>Total Transaksi per User
                            </h6>
                        </div>
                        <div class="card-body">
                            <canvas id="chartUserTransaksi" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header py-3 bg-gradient-warning">
                            <h6 class="m-0 font-weight-bold text-white">
                                <i class="fas fa-cubes mr-2"></i>Total Item per User
                            </h6>
                        </div>
                        <div class="card-body">
                            <canvas id="chartUserItem" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Per Toko Summary with Modern Design -->
    <div class="card border-0 shadow-lg mb-4" style="border-radius: 15px; overflow: hidden;">
        <div class="card-header py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-store mr-3"></i>Ringkasan <?= $this->session->userdata('level'); ?> per Toko
                    </h5>
                    <?php if ($current_level === 'kepala_gudang'): ?>
                        <small class="text-white-50 mt-1 d-block">
                            <i class="fas fa-user mr-1"></i>Data Khusus Anda
                        </small>
                    <?php endif; ?>
                </div>
                <div class="text-white-50">
                    <i class="fas fa-chart-pie fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="card-body p-4" style="background: linear-gradient(180deg, #f8f9fc 0%, #ffffff 100%);">

            <p class="text-muted small mb-3"><i class="fas fa-chart-pie mr-1"></i>Visualisasi data per toko. Total: <strong><?= count($per_toko ?? []); ?> Toko</strong></p>
            
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header py-3 bg-gradient-success">
                            <h6 class="m-0 font-weight-bold text-white">
                                <i class="fas fa-exchange-alt mr-2"></i>Transaksi per Toko
                            </h6>
                        </div>
                        <div class="card-body">
                            <canvas id="chartTokoTransaksi" style="max-height: 350px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header py-3 bg-gradient-warning">
                            <h6 class="m-0 font-weight-bold text-white">
                                <i class="fas fa-cubes mr-2"></i>Total Item per Toko
                            </h6>
                        </div>
                        <div class="card-body">
                            <canvas id="chartTokoItem" style="max-height: 350px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS for Enhanced Dashboard -->
<style>
    /* Card Hover Effects */
    .card-hover {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }
    
    /* Letter Spacing for Labels */
    .letter-spacing {
        letter-spacing: 0.5px;
    }
    
    /* Counter Animation */
    .counter {
        transition: all 0.5s ease;
    }
    
    /* Background Opacity Helper */
    .bg-opacity-20 {
        background-color: rgba(255, 255, 255, 0.2) !important;
    }
    
    /* Icon Circle Animation */
    .icon-circle {
        transition: all 0.3s ease;
    }
    
    .card-hover:hover .icon-circle {
        transform: scale(1.1);
    }
    
    /* Gradient Text */
    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Enhanced Table Styling */
    .modern-table {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table-row-hover {
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }
    
    .table-row-hover:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        transform: translateX(5px);
        border-left: 3px solid #667eea;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .metric-card {
        transition: all 0.2s ease;
    }
    
    .metric-card:hover {
        transform: scale(1.05);
    }
    
    .empty-state {
        padding: 2rem;
        opacity: 0.7;
        transition: all 0.3s ease;
    }
    
    .empty-state:hover {
        opacity: 1;
        transform: translateY(-2px);
    }
    
    .bg-opacity-10 {
        background-color: rgba(78, 115, 223, 0.1) !important;
    }
    
    /* Badge Enhancements */
    .badge {
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .badge:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    
    /* Icon Circle Hover */
    .icon-circle {
        transition: all 0.3s ease;
    }
    
    .table-row-hover:hover .icon-circle {
        background-color: rgba(78, 115, 223, 0.2) !important;
        transform: scale(1.1);
    }
    
    /* Loading Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card, .row > div {
        animation: fadeInUp 0.6s ease forwards;
    }
    
    .card:nth-child(1) { animation-delay: 0.1s; }
    .card:nth-child(2) { animation-delay: 0.2s; }
    .card:nth-child(3) { animation-delay: 0.3s; }
</style>

<!-- Custom JavaScript for Enhanced Interactions -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Counter Animation
    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-target')) || 0;
        const increment = target / 100;
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current);
        }, 20);
    }
    
    // Initialize counters with a small delay to ensure DOM is fully loaded
    setTimeout(() => {
        document.querySelectorAll('.counter').forEach(counter => {
            animateCounter(counter);
        });
    }, 500);
    
    
    // Add pulse effect to cards on load
    setTimeout(() => {
        document.querySelectorAll('.card-hover').forEach((card, index) => {
            setTimeout(() => {
                card.style.animation = 'pulse 0.6s ease';
            }, index * 200);
        });
    }, 1000);
    
    // Enhanced tooltip for charts
    if (typeof Chart !== 'undefined') {
        Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(0,0,0,0.8)';
        Chart.defaults.plugins.tooltip.titleColor = '#fff';
        Chart.defaults.plugins.tooltip.bodyColor = '#fff';
        Chart.defaults.plugins.tooltip.cornerRadius = 8;
    }
    
    // Enhanced table interactions
    const tableRows = document.querySelectorAll('.table-row-hover');
    tableRows.forEach((row, index) => {
        // Staggered animation on load
        setTimeout(() => {
            row.style.opacity = '0';
            row.style.transform = 'translateY(20px)';
            row.style.transition = 'all 0.5s ease';
            
            setTimeout(() => {
                row.style.opacity = '1';
                row.style.transform = 'translateY(0)';
            }, 100);
        }, index * 100);
        
        // Enhanced hover effects
        row.addEventListener('mouseenter', function() {
            const badges = this.querySelectorAll('.badge');
            badges.forEach(badge => {
                badge.style.transform = 'scale(1.1)';
                badge.style.boxShadow = '0 6px 12px rgba(0,0,0,0.2)';
            });
        });
        
        row.addEventListener('mouseleave', function() {
            const badges = this.querySelectorAll('.badge');
            badges.forEach(badge => {
                badge.style.transform = 'scale(1)';
                badge.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';
            });
        });
    });
    
    // Add loading skeleton effect for empty state
    const emptyState = document.querySelector('.empty-state');
    if (emptyState) {
        emptyState.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
        });
    }
});

// Add CSS animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }
`;
document.head.appendChild(style);
// End DOMContentLoaded

// Chart.js Configuration and Data - Wait for window load to ensure Chart.js is loaded
window.addEventListener('load', function() {
    if (typeof Chart === 'undefined') {
        console.error('Chart.js library not loaded!');
        return;
    }

<?php if ($current_level === 'admin' && !empty($per_user)): ?>
// Data Per User
const userLabels = <?= json_encode(array_map(function($u) { return $u->username; }, $per_user)); ?>;
const userTokoData = <?= json_encode(array_map(function($u) { return (int)$u->total_toko; }, $per_user)); ?>;
const userTransaksiData = <?= json_encode(array_map(function($u) { return (int)$u->total_transaksi; }, $per_user)); ?>;
const userItemData = <?= json_encode(array_map(function($u) { return (int)$u->total_item; }, $per_user)); ?>;

// Chart User Toko
new Chart(document.getElementById('chartUserToko'), {
    type: 'bar',
    data: {
        labels: userLabels,
        datasets: [{
            label: 'Total Toko',
            data: userTokoData,
            backgroundColor: 'rgba(54, 185, 204, 0.8)',
            borderColor: 'rgba(54, 185, 204, 1)',
            borderWidth: 2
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
                        return 'Total: ' + context.parsed.y + ' toko';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});

// Chart User Transaksi
new Chart(document.getElementById('chartUserTransaksi'), {
    type: 'bar',
    data: {
        labels: userLabels,
        datasets: [{
            label: 'Total Transaksi',
            data: userTransaksiData,
            backgroundColor: 'rgba(28, 200, 138, 0.8)',
            borderColor: 'rgba(28, 200, 138, 1)',
            borderWidth: 2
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
                        return 'Total: ' + context.parsed.y + ' transaksi';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});

// Chart User Item
new Chart(document.getElementById('chartUserItem'), {
    type: 'bar',
    data: {
        labels: userLabels,
        datasets: [{
            label: 'Total Item',
            data: userItemData,
            backgroundColor: 'rgba(246, 194, 62, 0.8)',
            borderColor: 'rgba(246, 194, 62, 1)',
            borderWidth: 2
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
                        return 'Total: ' + context.parsed.y + ' item';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});
<?php endif; ?>

// Data Per Toko
<?php if (!empty($per_toko)): ?>
const tokoLabels = <?= json_encode(array_map(function($t) { return $t->nama_toko; }, $per_toko)); ?>;
const tokoTransaksiData = <?= json_encode(array_map(function($t) { return (int)$t->total_transaksi; }, $per_toko)); ?>;
const tokoItemData = <?= json_encode(array_map(function($t) { return (int)$t->total_item; }, $per_toko)); ?>;

// Generate random colors for each toko
const colors = [
    'rgba(78, 115, 223, 0.8)',
    'rgba(28, 200, 138, 0.8)',
    'rgba(246, 194, 62, 0.8)',
    'rgba(231, 74, 59, 0.8)',
    'rgba(54, 185, 204, 0.8)',
    'rgba(133, 135, 150, 0.8)',
    'rgba(255, 99, 132, 0.8)',
    'rgba(255, 159, 64, 0.8)',
    'rgba(255, 205, 86, 0.8)',
    'rgba(75, 192, 192, 0.8)'
];

// Chart Toko Transaksi
new Chart(document.getElementById('chartTokoTransaksi'), {
    type: 'doughnut',
    data: {
        labels: tokoLabels,
        datasets: [{
            data: tokoTransaksiData,
            backgroundColor: colors.slice(0, tokoLabels.length),
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    font: { size: 11 }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed || 0;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        return label + ': ' + value + ' (' + percentage + '%)';
                    }
                }
            }
        }
    }
});

// Chart Toko Item
new Chart(document.getElementById('chartTokoItem'), {
    type: 'pie',
    data: {
        labels: tokoLabels,
        datasets: [{
            data: tokoItemData,
            backgroundColor: colors.slice(0, tokoLabels.length),
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    font: { size: 11 }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed || 0;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        return label + ': ' + value + ' (' + percentage + '%)';
                    }
                }
            }
        }
    }
});
<?php endif; ?>
}); // End window.load
</script>

 <!-- Footer -->
            <!-- <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2020</span>
                    </div>
                </div>
            </footer> -->
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">yakin mau keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">jika iya klik logout</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="<?= site_url('logout'); ?>">Logout</a>
                </div>
            </div>
        </div>
    </div>

 <!-- Bootstrap core JavaScript-->
 <script src="<?php echo base_url() ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?php echo base_url() ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?php echo base_url() ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?php echo base_url() ?>assets/js/sb-admin-2.min.js"></script>

    <!-- Chart.js (load first) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Chart.js Data Labels plugin -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

    <!-- Dashboard Chart init (guarded) -->
    <script>
    (function(){
        var el = document.getElementById('userChart');
        var hasData = (typeof window !== 'undefined') && window.dashboardGrafik && Array.isArray(window.dashboardGrafik.labels) && Array.isArray(window.dashboardGrafik.values);
        if (!el || typeof Chart === 'undefined' || !hasData) return;

        var container = el.parentElement || el;
        var labels = window.dashboardGrafik.labels || [];
        var values = window.dashboardGrafik.values || [];

        // If no labels or all values are zero, show empty-state instead of chart
        var allZero = values.length > 0 && values.every(function(v){ return (parseFloat(v) || 0) === 0; });
        if (!labels.length || allZero) {
            var msg = document.createElement('div');
            msg.className = 'text-muted text-center py-5';
            msg.innerHTML = '<i class="fas fa-info-circle mr-2"></i>Tidak ada data untuk ditampilkan';
            container.innerHTML = '';
            container.appendChild(msg);
            return;
        }

        // Register DataLabels plugin if available
        if (window.ChartDataLabels && typeof Chart !== 'undefined') { Chart.register(window.ChartDataLabels); }

        var ctx = el.getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah User',
                    data: values,
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(255, 99, 132, 0.6)'
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(255, 99, 132, 1)'
                    ],
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 10, right: 10, bottom: 10, left: 10 } },
                plugins: {
                    legend: { display: true, position: 'bottom' },
                    title: { display: true, text: 'Distribusi User per Role' },
                    datalabels: {
                        anchor: 'end',
                        align: 'end',
                        color: '#111',
                        font: { weight: 'bold' },
                        formatter: function(value){ return value; }
                    }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    })();
    </script>

    <!-- Multiple charts init (users, inventory, tx) -->
    <script>
    (function(){
        if (typeof Chart === 'undefined' || typeof window === 'undefined' || !window.dashboardCharts) return;

        function makeBarChart(canvasId, chartData, colors, title){
            var el = document.getElementById(canvasId);
            if (!el) return;
            var container = el.parentElement || el;
            var labels = (chartData && Array.isArray(chartData.labels)) ? chartData.labels : [];
            var values = (chartData && Array.isArray(chartData.values)) ? chartData.values : [];

            // Empty-state handling: no labels or all zero values
            var allZero = values.length > 0 && values.every(function(v){ return (parseFloat(v) || 0) === 0; });
            if (!labels.length || allZero) {
                var msg = document.createElement('div');
                msg.className = 'text-muted text-center py-5';
                msg.innerHTML = '<i class="fas fa-info-circle mr-2"></i>Tidak ada data untuk ditampilkan';
                container.innerHTML = '';
                container.appendChild(msg);
                return;
            }
            var ctx = el.getContext('2d');
            var bg = colors && colors.bg ? colors.bg : 'rgba(54, 162, 235, 0.6)';
            var border = colors && colors.border ? colors.border : 'rgba(54, 162, 235, 1)';

            // Register DataLabels plugin if available
            if (window.ChartDataLabels) { Chart.register(window.ChartDataLabels); }

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: title || 'Data',
                        data: values,
                        backgroundColor: Array.isArray(bg) ? bg : values.map(function(){return bg;}),
                        borderColor: Array.isArray(border) ? border : values.map(function(){return border;}),
                        borderWidth: 1,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 10, right: 10, bottom: 10, left: 10 } },
                    plugins: {
                        legend: { display: true, position: 'bottom' },
                        title: { display: !!title, text: title },
                        datalabels: {
                            anchor: 'end',
                            align: 'end',
                            color: '#111',
                            font: { weight: 'bold' },
                            formatter: function(value){ return value; }
                        }
                    },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        var charts = window.dashboardCharts;
        makeBarChart('inventoryChart', charts.inventory, [
            'rgba(54, 162, 235, 0.6)',
            'rgba(99, 132, 255, 0.6)',
            'rgba(54, 235, 162, 0.6)'
        ], 'Inventory');

        makeBarChart('txCountChart', charts.tx_counts, [
            'rgba(75, 192, 192, 0.6)',
            'rgba(255, 99, 132, 0.6)'
        ], 'Jumlah Transaksi');

        makeBarChart('txQtyChart', charts.tx_quantities, [
            'rgba(255, 206, 86, 0.6)',
            'rgba(255, 99, 132, 0.6)'
        ], 'Kuantitas Transaksi');
    })();
    </script>
</body>

</html>
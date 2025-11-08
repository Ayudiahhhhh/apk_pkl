<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

    <!-- Alert flash -->
    <?php if ($this->session->flashdata('message')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('message'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('error'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    <?php endif; ?>


    <!-- Charts Row: Users & Inventory -->
    <div class="row">
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Grafik Pengguna</h6>
                    <span class="badge badge-light text-primary">Total: <?= number_format((int)($users_total ?? 0), 0, ',', '.'); ?></span>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position:relative; height:340px;">
                        <canvas id="userChart"></canvas>
                    </div>
                    <script>
                        window.dashboardGrafik = <?= json_encode($grafik ?? ['labels'=>[], 'values'=>[]]); ?>;
                        window.dashboardCharts = <?= json_encode($charts ?? []); ?>;
                    </script>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="m-0 font-weight-bold">Grafik Inventory</h6>
                    <div class="d-flex gap-2">
                        <span class="badge badge-light text-info mr-1">Jenis: <?= number_format((int)($jenis_total ?? 0), 0, ',', '.'); ?></span>
                        <span class="badge badge-light text-info mr-1">Produk: <?= number_format((int)($barang_total ?? 0), 0, ',', '.'); ?></span>
                        <span class="badge badge-light text-info">Stok: <?= number_format((int)($total_stok ?? 0), 0, ',', '.'); ?></span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position:relative; height:340px;">
                        <canvas id="inventoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Charts Row: Transactions -->
    <div class="row mb-4">
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Grafik Jumlah Transaksi</h6>
                    <span class="badge badge-light text-warning">Total: <?= number_format((int)(($masuk_tx ?? 0) + ($keluar_tx ?? 0)), 0, ',', '.'); ?></span>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position:relative; height:340px;">
                        <canvas id="txCountChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Grafik Kuantitas Transaksi</h6>
                    <span class="badge badge-light text-danger">Total: <?= number_format((int)(($masuk_sum ?? 0) + ($keluar_sum ?? 0)), 0, ',', '.'); ?></span>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position:relative; height:340px;">
                        <canvas id="txQtyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Recent Activity -->
<div class="card shadow mb-4">
    <div class="card-header py-3 bg-secondary d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-white">Aktivitas Terbaru</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recent)): foreach ($recent as $r): ?>
                            <tr>
                                <td><?= htmlspecialchars(date('d-m-Y H:i', strtotime($r->tanggal)), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if (($r->jenis ?? '') === 'MASUK'): ?>
                                        <span class="badge badge-info">MASUK</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">KELUAR</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($r->nama_barang ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= (int)($r->jumlah ?? 0); ?></td>
                                <td><?= htmlspecialchars($r->username ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada aktivitas</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
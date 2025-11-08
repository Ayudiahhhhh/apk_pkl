<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-boxes text-primary mr-2"></i>Manajemen Produk
        </h1>
        <div class="btn-group" role="group">
            <button type="button" id="btnExportCsv" class="btn btn-success btn-sm" onclick="exportBarangExcel()">
                <i class="fas fa-file-excel mr-1"></i>Export Excel
            </button>
            <button type="button" id="btnExportPdf" class="btn btn-danger btn-sm" onclick="exportBarangPdf()">
                <i class="fas fa-file-pdf mr-1"></i>Export PDF
            </button>
        </div>
    </div>

    <div class="card shadow mb-4 border-left-primary">
        <div class="card-header py-3 bg-gradient-primary d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-table mr-2"></i>Data Produk
            </h6>
            <?php $level = $this->session->userdata('level'); $canManage = ($level === 'kepala_gudang' || $level === 'admin'); $isAdmin = ($level === 'admin'); ?>
            <?php if ($canManage): ?>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-light btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambahBarang">
                        <i class="fas fa-user-plus mr-1"></i> Tambah Produk
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <div class="card-body">
            <div class="row">
                <!-- Main Content - Table -->
                <div class="col-lg-9">
            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('message')): ?>
                <div class="alert alert-success alert-dismissible fade show border-left-success" role="alert">
                    <i class="fas fa-check-circle mr-2"></i><?= $this->session->flashdata('message'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-left-danger" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i><?= $this->session->flashdata('error'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

                    <!-- Search Section -->
                    <div class="row mb-3">
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                                <input type="text" id="searchBarang" class="form-control" placeholder="Cari nama barang atau jenis...">
                            </div>
                        </div>
                        <div class="col-md-5 text-right">
                            <select id="entriesPerPage" class="form-control form-control-sm">
                                <option value="10">10 per halaman</option>
                                <option value="25">25 per halaman</option>
                                <option value="50">50 per halaman</option>
                                <option value="100">100 per halaman</option>
                            </select>
                        </div>
                    </div>

            <div class="table-responsive">
                <table id="tableBarang" class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="text-center" width="5%">
                                <i class=""></i> No
                            </th>
                            <th scope="col" width="25%">
                                <i class="fas fa-box"></i> Nama Barang
                            </th>
                            <th scope="col" class="text-center" width="15%">
                                <i class="fas fa-tags"></i> Jenis
                            </th>
                            <?php if ($canManage): ?>
                                <th scope="col" class="text-center" width="12%">
                                    <i class="fas fa-arrow-down text-success"></i> Masuk
                                </th>
                                <th scope="col" class="text-center" width="12%">
                                    <i class="fas fa-arrow-up text-danger"></i> Keluar
                                </th>
                            <?php endif; ?>
                            <th scope="col" class="text-center" width="12%">
                                <i class="fas fa-warehouse"></i> Stok
                            </th>
                            <?php if ($canManage): ?>
                                <th scope="col" class="text-center col-action" width="19%">
                                    <i class="fas fa-cogs"></i> Aksi
                                </th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody id="barangTableBody">
                        <?php if (!empty($barang)): ?>
                            <?php $no = 1;
                            foreach ($barang as $b): ?>
                                <?php
                                $stok = (int)$b->stok;
                                $badge = 'bg-success';
                                if ($stok <= 10) {
                                    $badge = 'bg-danger';
                                } else if ($stok <= 50) {
                                    $badge = 'bg-warning text-dark';
                                }
                                ?>
                                <tr class="barang-row hover-shadow" data-nama="<?= htmlspecialchars($b->nama_barang, ENT_QUOTES, 'UTF-8'); ?>" data-jenis="<?= htmlspecialchars($b->nama_jenis ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    <td class="text-center font-weight-bold text-primary row-number"><?= $no++; ?></td>
                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($b->foto)): ?>
                                                <img src="<?= base_url($b->foto); ?>" alt="foto" class="rounded mr-2" style="width:40px;height:40px;object-fit:cover;border:2px solid #e3e6f0;">
                                            <?php else: ?>
                                                <div class="icon-circle bg-primary text-white mr-2">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="font-weight-bold mb-0"><?= htmlspecialchars($b->nama_barang, ENT_QUOTES, 'UTF-8'); ?></div>
                                                <?php if (!empty($b->keterangan)): ?>
                                                    <small class="text-muted"><?= htmlspecialchars($b->keterangan, ENT_QUOTES, 'UTF-8'); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-info badge-pill"><?= htmlspecialchars($b->nama_jenis ?? '-', ENT_QUOTES, 'UTF-8'); ?></span>
                                    </td>
                                    <?php if ($canManage): ?>
                                        <td class="text-center">
                                            <span class="badge badge-success badge-pill px-2 py-1"><?= (int)($b->total_masuk ?? 0); ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-danger badge-pill px-2 py-1"><?= (int)($b->total_keluar ?? 0); ?></span>
                                        </td>
                                    <?php endif; ?>
                                    <td class="text-center">
                                        <span class="badge <?= $badge; ?> badge-pill px-3 py-2 font-weight-bold">
                                            <?= $stok; ?> pcs
                                        </span>
                                    </td>
                                    <?php if ($canManage): ?>
                                        <td class="text-center col-action">
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalEditBarang<?= (int)$b->barang_id; ?>" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#modalHapusBarang<?= (int)$b->barang_id; ?>" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEditBarang<?= (int)$b->barang_id; ?>" tabindex="-1" aria-labelledby="labelEditBarang<?= (int)$b->barang_id; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-gradient-info text-white">
                                                <h5 class="modal-title font-weight-bold" id="labelEditBarang<?= (int)$b->barang_id; ?>">
                                                    <i class="fas fa-edit mr-2"></i>Edit Barang
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="<?= site_url('barang/update_barang/' . (int)$b->barang_id); ?>" method="post" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label font-weight-bold text-dark">
                                                                <i class="fas fa-box text-primary mr-1"></i>Nama Barang
                                                            </label>
                                                            <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($b->nama_barang, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Masukkan nama barang" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label font-weight-bold text-dark">
                                                                <i class="fas fa-tags text-info mr-1"></i>Jenis
                                                            </label>
                                                            <select name="jenis_id" class="form-control" required>
                                                                <option value="">- Pilih Jenis -</option>
                                                                <?php if (!empty($jenis)): foreach ($jenis as $j): ?>
                                                                        <option value="<?= (int)$j->jenis_id; ?>" <?= ((int)$j->jenis_id === (int)$b->jenis_id) ? 'selected' : ''; ?>><?= htmlspecialchars($j->nama_jenis, ENT_QUOTES, 'UTF-8'); ?></option>
                                                                <?php endforeach;
                                                                endif; ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label font-weight-bold text-dark">
                                                                <i class="fas fa-align-left text-secondary mr-1"></i>Keterangan
                                                            </label>
                                                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan barang (opsional)"><?= htmlspecialchars($b->keterangan ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label font-weight-bold text-dark">
                                                                <i class="fas fa-warehouse text-success mr-1"></i>Stok
                                                            </label>
                                                            <input type="number" name="stok" class="form-control" value="<?= (int)$b->stok; ?>" min="0" placeholder="0">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label font-weight-bold text-dark">
                                                                <i class="fas fa-camera text-warning mr-1"></i>Foto (opsional)
                                                            </label>
                                                            <div class="d-flex align-items-center">
                                                                <?php if (!empty($b->foto)): ?>
                                                                    <div class="mr-3">
                                                                        <img src="<?= base_url($b->foto); ?>" alt="Current Photo" class="rounded border" style="width:60px;height:60px;object-fit:cover;">
                                                                    </div>
                                                                <?php else: ?>
                                                                    <div class="mr-3">
                                                                        <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                                                                            <i class="fas fa-image text-muted"></i>
                                                                        </div>
                                                                        <small class="d-block text-muted text-center mt-1">Tidak Ada Foto</small>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <div class="flex-grow-1">
                                                                    <input type="file" name="foto" class="form-control" accept="image/*">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Hapus -->
                                <div class="modal fade" id="modalHapusBarang<?= (int)$b->barang_id; ?>" tabindex="-1" aria-labelledby="labelHapusBarang<?= (int)$b->barang_id; ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-gradient-danger text-white">
                                                <h5 class="modal-title font-weight-bold" id="labelHapusBarang<?= (int)$b->barang_id; ?>">
                                                    <i class="fas fa-exclamation-triangle mr-2"></i>Konfirmasi Hapus
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="<?= site_url('barang/delete_barang/' . (int)$b->barang_id); ?>" method="post">
                                                <div class="modal-body">
                                                    Apakah Anda yakin ingin menghapus barang <strong><?= htmlspecialchars($b->nama_barang, ENT_QUOTES, 'UTF-8'); ?></strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach;
                        else: ?>
                            <tr id="noDataRow">
                                <td colspan="<?= $canManage ? 7 : 4; ?>" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum Ada Data</h5>
                                        <p class="text-muted">Tidak ada data produk yang tersedia</p>
                                        <?php if ($canManage): ?>
                                            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahBarang">
                                                <i class="fas fa-plus mr-1"></i>Tambah Data Pertama
                                            </button>
                                        <?php else: ?>
                                            <small class="text-muted">Hubungi administrator untuk menambah data</small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

                    <!-- Pagination -->
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="dataTables_info" id="paginationInfo">
                                Menampilkan <span id="showingStart">0</span> sampai <span id="showingEnd">0</span> dari <span id="totalEntries">0</span> data
                            </div>
                        </div>
                        <div class="col-md-6">
                            <nav aria-label="Pagination">
                                <ul class="pagination justify-content-end mb-0" id="paginationControls">
                                    <!-- Pagination buttons will be generated by JavaScript -->
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Sidebar - Info & Guide -->
                <div class="col-lg-3">
                    <!-- Info Card -->
                    <div class="card border-left-primary shadow-sm mb-3">
                        <div class="card-body">
                            <div class="text-center mb-2">
                                <i class="fas fa-boxes fa-3x text-primary mb-2"></i>
                                <h5 class="font-weight-bold text-gray-800">Total Produk</h5>
                                <h2 class="text-primary mb-0">
                                    <span id="totalBarang"><?= count($barang); ?></span>
                                </h2>
                                <small class="text-muted">Produk Terdaftar</small>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Guide Card (Admin only) -->
                    <?php if ($isAdmin): ?>
                    <div class="card border-left-info shadow-sm mb-3">
                        <div class="card-header bg-info text-white py-2">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-info-circle mr-1"></i>Panduan
                            </h6>
                        </div>
                        <div class="card-body p-3">
                            <ul class="list-unstyled mb-0 small">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-2"></i>
                                    <strong>Tambah:</strong> Klik tombol "Tambah Produk"
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-edit text-info mr-2"></i>
                                    <strong>Edit:</strong> Klik ikon pensil pada kolom Aksi
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-trash text-danger mr-2"></i>
                                    <strong>Hapus:</strong> Klik ikon tempat sampah
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-search text-primary mr-2"></i>
                                    <strong>Cari:</strong> Ketik nama/jenis di kolom pencarian
                                </li>
                            </ul>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Statistics Card -->
                    <div class="card border-left-success shadow-sm">
                        <div class="card-header bg-success text-white py-2">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-chart-bar mr-1"></i>Statistik
                            </h6>
                        </div>
                        <div class="card-body p-3">
                            <div class="mb-2">
                                <small class="text-muted">Data Ditampilkan</small>
                                <div class="font-weight-bold text-dark">
                                    <span id="sidebarShowing">0</span> dari <span id="sidebarTotal">0</span>
                                </div>
                            </div>
                            <hr class="my-2">
                            <div class="mb-2">
                                <small class="text-muted">Halaman Aktif</small>
                                <div class="font-weight-bold text-primary">
                                    <span id="sidebarCurrentPage">1</span>
                                </div>
                            </div>
                            <hr class="my-2">
                            <div>
                                <small class="text-muted">Per Halaman</small>
                                <div class="font-weight-bold text-success">
                                    <span id="sidebarPerPage">10</span> data
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-labelledby="labelTambahBarang" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title font-weight-bold" id="labelTambahBarang">
                    <i class="fas fa-plus mr-2"></i>Tambah Barang
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= site_url('barang/create_barang'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold text-dark">
                                <i class="fas fa-box text-primary mr-1"></i>Nama Barang
                            </label>
                            <input type="text" name="nama_barang" class="form-control" placeholder="Masukkan nama barang" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold text-dark">
                                <i class="fas fa-tags text-info mr-1"></i>Jenis
                            </label>
                            <select name="jenis_id" class="form-control" required>
                                <option value="">- Pilih Jenis -</option>
                                <?php if (!empty($jenis)): foreach ($jenis as $j): ?>
                                        <option value="<?= (int)$j->jenis_id; ?>"><?= htmlspecialchars($j->nama_jenis, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach;
                                endif; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label font-weight-bold text-dark">
                                <i class="fas fa-align-left text-secondary mr-1"></i>Keterangan
                            </label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan barang (opsional)"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold text-dark">
                                <i class="fas fa-warehouse text-success mr-1"></i>Stok Awal
                            </label>
                            <input type="number" name="stok" class="form-control" value="0" min="0" placeholder="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold text-dark">
                                <i class="fas fa-camera text-warning mr-1"></i>Foto (opsional)
                            </label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.icon-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.pagination .page-item.active .page-link {
    background-color: #4e73df;
    border-color: #4e73df;
}
</style>

<script>
    // Pagination and Search functionality
    let currentPage = 1;
    let entriesPerPage = 10;
    let allRows = [];
    let filteredRows = [];

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize
        allRows = Array.from(document.querySelectorAll('.barang-row'));
        filteredRows = [...allRows];
        
        // Setup event listeners
        const searchInput = document.getElementById('searchBarang');
        const entriesSelect = document.getElementById('entriesPerPage');
        
        if (searchInput) searchInput.addEventListener('input', handleSearch);
        if (entriesSelect) entriesSelect.addEventListener('change', handleEntriesChange);
        
        // Initial render
        renderTable();
        
        // Preview foto functionality
        setupPhotoPreview();
    });

    function handleSearch(e) {
        const searchTerm = e.target.value.toLowerCase();
        filteredRows = allRows.filter(row => {
            const nama = row.dataset.nama.toLowerCase();
            const jenis = row.dataset.jenis.toLowerCase();
            return nama.includes(searchTerm) || jenis.includes(searchTerm);
        });
        currentPage = 1;
        renderTable();
    }

    function handleEntriesChange(e) {
        entriesPerPage = parseInt(e.target.value);
        currentPage = 1;
        renderTable();
    }

    function renderTable() {
        const tbody = document.getElementById('barangTableBody');
        const start = (currentPage - 1) * entriesPerPage;
        const end = start + entriesPerPage;
        const pageRows = filteredRows.slice(start, end);
        
        // Hide all rows
        allRows.forEach(row => row.style.display = 'none');
        
        // Show filtered rows for current page
        pageRows.forEach((row, index) => {
            row.style.display = '';
            const rowNumber = row.querySelector('.row-number');
            if (rowNumber) rowNumber.textContent = start + index + 1;
        });
        
        // Update main info
        document.querySelectorAll('#totalBarang').forEach(el => el.textContent = filteredRows.length);
        document.getElementById('showingStart').textContent = filteredRows.length > 0 ? start + 1 : 0;
        document.getElementById('showingEnd').textContent = Math.min(end, filteredRows.length);
        document.getElementById('totalEntries').textContent = filteredRows.length;
        
        // Update sidebar statistics
        document.getElementById('sidebarShowing').textContent = Math.min(end, filteredRows.length);
        document.getElementById('sidebarTotal').textContent = filteredRows.length;
        document.getElementById('sidebarCurrentPage').textContent = currentPage;
        document.getElementById('sidebarPerPage').textContent = entriesPerPage;
        
        // Render pagination
        renderPagination();
    }

    function renderPagination() {
        const totalPages = Math.ceil(filteredRows.length / entriesPerPage);
        const paginationControls = document.getElementById('paginationControls');
        paginationControls.innerHTML = '';
        
        if (totalPages <= 1) return;
        
        // Previous button
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
        prevLi.innerHTML = `<a class="page-link" href="#" onclick="changePage(${currentPage - 1}); return false;">‹</a>`;
        paginationControls.appendChild(prevLi);
        
        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                const li = document.createElement('li');
                li.className = `page-item ${i === currentPage ? 'active' : ''}`;
                li.innerHTML = `<a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>`;
                paginationControls.appendChild(li);
            } else if (i === currentPage - 2 || i === currentPage + 2) {
                const li = document.createElement('li');
                li.className = 'page-item disabled';
                li.innerHTML = '<span class="page-link">...</span>';
                paginationControls.appendChild(li);
            }
        }
        
        // Next button
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
        nextLi.innerHTML = `<a class="page-link" href="#" onclick="changePage(${currentPage + 1}); return false;">›</a>`;
        paginationControls.appendChild(nextLi);
    }

    function changePage(page) {
        const totalPages = Math.ceil(filteredRows.length / entriesPerPage);
        if (page < 1 || page > totalPages) return;
        currentPage = page;
        renderTable();
    }

    // Preview foto baru ketika user memilih file di modal edit
    function setupPhotoPreview() {
        const fileInputs = document.querySelectorAll('input[type="file"][name="foto"]');

        fileInputs.forEach(function(input) {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const parentDiv = e.target.closest('.d-flex');

                if (parentDiv) {
                    let previewDiv = parentDiv.querySelector('.mr-3');

                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            if (previewDiv) {
                                // Update existing preview
                                const img = previewDiv.querySelector('img');
                                const placeholder = previewDiv.querySelector('.bg-light');
                                const label = previewDiv.querySelector('small');

                                if (img) {
                                    img.src = e.target.result;
                                    img.style.display = 'block';
                                } else if (placeholder) {
                                    // Replace placeholder with image
                                    placeholder.innerHTML = '<img src="' + e.target.result + '" alt="Preview" class="rounded border" style="width:60px;height:60px;object-fit:cover;">';
                                }

                                if (label) {
                                    label.textContent = 'Foto Baru';
                                    label.classList.add('text-success');
                                }
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                }
            });
        });
    }

    // Export functions for Barang
    function tableToCSV(tableId) {
        const table = document.getElementById(tableId);
        if (!table) return '';
        const rows = Array.from(table.querySelectorAll('tr'));
        const csv = [];
        rows.forEach(tr => {
            const cells = Array.from(tr.querySelectorAll('th,td'))
                .filter(td => !td.querySelector('.btn-group')) // Skip action column
                .map(td => {
                    // Remove inner HTML, keep text only
                    let text = (td.innerText || '').trim();
                    // Escape quotes by doubling
                    text = '"' + text.replace(/"/g, '""') + '"';
                    return text;
                });
            if (cells.length) csv.push(cells.join(','));
        });
        return csv.join('\n');
    }

    function downloadFile(filename, content, mime) {
        const blob = new Blob([content], {
            type: mime
        });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    function exportBarangExcel() {
        const table = document.getElementById('tableBarang');
        const rows = Array.from(table.querySelectorAll('tr')).filter(tr => tr.style.display !== 'none');
        const csv = rows.map(tr => {
            return Array.from(tr.querySelectorAll('th,td'))
                .filter(td => !td.querySelector('.btn-group'))
                .map(td => '"' + (td.innerText || '').trim().replace(/"/g, '""') + '"')
                .join(',');
        }).join('\n');
        
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        const now = new Date();
        a.download = `data_barang_${now.getFullYear()}-${(now.getMonth()+1).toString().padStart(2,'0')}-${now.getDate().toString().padStart(2,'0')}.csv`;
        a.click();
        URL.revokeObjectURL(url);
    }

    function exportBarangPdf() {
        // Open print window with table content
        const table = document.getElementById('tableBarang');
        if (!table) return;

        const w = window.open('', '_blank');
        const styles = document.querySelectorAll('link[rel="stylesheet"], style');

        // Build head with existing styles
        let head = '<meta charset="utf-8">\n<title>Export Data Barang</title>\n';
        styles.forEach(s => {
            head += s.outerHTML + '\n';
        });

        w.document.write(`<!doctype html><html><head>${head}<style>body{padding:20px} table{width:100%!important} .btn-group{display:none!important}</style></head><body>`);

        // Add header title
        w.document.write(`<h2 style="text-align:center">Data Barang</h2>`);
        w.document.write(`<p style="text-align:center">Tanggal: ${new Date().toLocaleDateString('id-ID')}</p>`);

        // Clone table and remove action column (by class)
        const tableClone = table.cloneNode(true);
        const actionCells = tableClone.querySelectorAll('th.col-action, td.col-action');
        actionCells.forEach(cell => cell.remove());

        w.document.write(tableClone.outerHTML);
        w.document.write('</body></html>');
        w.document.close();
        w.focus();

        // Print after styles load
        setTimeout(() => {
            w.print();
            w.close();
        }, 500);
    }
</script>
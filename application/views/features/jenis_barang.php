<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tags text-primary mr-2"></i>Jenis Produk
        </h1>
    </div>

    <?php $isAdmin = ($this->session->userdata('level') === 'admin'); ?>
    <?php if (!$isAdmin): ?>
    <!-- Info Alert (non-admin only) -->
    <div class="alert alert-info alert-dismissible fade show border-left-info" role="alert">
        <i class="fas fa-info-circle mr-2"></i>
        <strong>Informasi:</strong> Anda hanya dapat melihat data jenis produk. Untuk mengelola data, hubungi administrator.
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>

    <div class="card shadow mb-4 border-left-primary">
        <div class="card-header py-3 bg-gradient-primary d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-table mr-2"></i>Data Jenis Produk
            </h6>
            <?php if ($isAdmin): ?>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-light btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambahJenis">
                    <i class="fas fa-plus mr-1"></i> Tambah Jenis
                </button>
            </div>
            <?php endif; ?>
        </div>

        <div class="card-body">
            <div class="row">
                <!-- Main Content - Table -->
                <div class="col-lg-9">

                    <!-- Search Section -->
                    <div class="row mb-3">
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                                <input type="text" id="searchJenis" class="form-control" placeholder="Cari nama jenis atau keterangan...">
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
                <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="text-center" width="5%">
                                <i class="fas fa-hashtag"></i> No
                            </th>
                            <th scope="col" width="30%">
                                <i class="fas fa-tag"></i> Nama Jenis
                            </th>
                            <th scope="col" width="65%">
                                <i class="fas fa-sticky-note"></i> Keterangan
                            </th>
                            <?php if ($isAdmin): ?>
                            <th scope="col" class="text-center" width="12%">
                                <i class="fas fa-cogs"></i> Aksi
                            </th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody id="jenisTableBody">
                        <?php if (!empty($jenis_barang)): ?>
                            <?php $no = 1; foreach ($jenis_barang as $j): ?>
                                <tr class="jenis-row" data-nama="<?= htmlspecialchars($j->nama_jenis, ENT_QUOTES, 'UTF-8'); ?>" data-keterangan="<?= htmlspecialchars($j->keterangan ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    <td class="text-center font-weight-bold text-primary row-number"><?= $no++; ?></td>
                                    <td>
                                        <div class="font-weight-bold text-dark">
                                            <?= htmlspecialchars($j->nama_jenis, ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if (!empty($j->keterangan)): ?>
                                            <span class="text-dark"><?= nl2br(htmlspecialchars($j->keterangan, ENT_QUOTES, 'UTF-8')); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted font-italic">Tidak ada keterangan</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php if ($isAdmin): ?>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalEditJenis<?= (int)$j->jenis_id; ?>" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#modalHapusJenis<?= (int)$j->jenis_id; ?>" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <?php endif; ?>
                                </tr>

                                <?php if ($isAdmin): ?>
                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEditJenis<?= (int)$j->jenis_id; ?>" tabindex="-1" aria-labelledby="labelEditJenis<?= (int)$j->jenis_id; ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-gradient-info text-white">
                                                <h5 class="modal-title font-weight-bold" id="labelEditJenis<?= (int)$j->jenis_id; ?>">
                                                    <i class="fas fa-edit mr-2"></i>Edit Jenis
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="<?= site_url('jenis/update/' . (int)$j->jenis_id); ?>" method="post">
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold text-dark"><i class="fas fa-tag text-info mr-1"></i>Nama Jenis</label>
                                                        <input type="text" name="nama_jenis" class="form-control" value="<?= htmlspecialchars($j->nama_jenis, ENT_QUOTES, 'UTF-8'); ?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="font-weight-bold text-dark"><i class="fas fa-sticky-note text-secondary mr-1"></i>Keterangan</label>
                                                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Opsional"><?= htmlspecialchars($j->keterangan ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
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
                                <div class="modal fade" id="modalHapusJenis<?= (int)$j->jenis_id; ?>" tabindex="-1" aria-labelledby="labelHapusJenis<?= (int)$j->jenis_id; ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-gradient-danger text-white">
                                                <h5 class="modal-title font-weight-bold" id="labelHapusJenis<?= (int)$j->jenis_id; ?>">
                                                    <i class="fas fa-exclamation-triangle mr-2"></i>Konfirmasi Hapus
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="<?= site_url('jenis/delete/' . (int)$j->jenis_id); ?>" method="post">
                                                <div class="modal-body">
                                                    Apakah Anda yakin ingin menghapus jenis <strong><?= htmlspecialchars($j->nama_jenis, ENT_QUOTES, 'UTF-8'); ?></strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            <?php endforeach; else: ?>
                                <tr id="noDataRow">
                                    <td colspan="3" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Belum Ada Data</h5>
                                            <p class="text-muted">Tidak ada data jenis produk yang tersedia</p>
                                            <small class="text-muted">Hubungi administrator untuk menambah data</small>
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
                                <i class="fas fa-tags fa-3x text-primary mb-2"></i>
                                <h5 class="font-weight-bold text-gray-800">Total Jenis</h5>
                                <h2 class="text-primary mb-0">
                                    <span id="totalJenis"><?= count($jenis_barang ?? []); ?></span>
                                </h2>
                                <small class="text-muted">Jenis Produk</small>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Guide Card -->
                    <div class="card border-left-info shadow-sm mb-3">
                        <div class="card-header bg-info text-white py-2">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-info-circle mr-1"></i>Panduan
                            </h6>
                        </div>
                        <div class="card-body p-3">
                            <ul class="list-unstyled mb-0 small">
                                <li class="mb-2">
                                    <i class="fas fa-search text-primary mr-2"></i>
                                    <strong>Cari:</strong> Ketik di kolom pencarian
                                </li>
                                <?php if ($isAdmin): ?>
                                <li class="mb-2">
                                    <i class="fas fa-plus text-success mr-2"></i>
                                    <strong>Tambah:</strong> Klik tombol "Tambah Jenis"
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-edit text-info mr-2"></i>
                                    <strong>Edit:</strong> Klik ikon pensil pada kolom Aksi
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-trash text-danger mr-2"></i>
                                    <strong>Hapus:</strong> Klik ikon tempat sampah
                                </li>
                                <?php else: ?>
                                <li class="mb-2">
                                    <i class="fas fa-user-shield text-warning mr-2"></i>
                                    <strong>Kelola:</strong> Hubungi admin
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>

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

<?php if ($isAdmin): ?>
<!-- Modal Tambah Jenis -->
<div class="modal fade" id="modalTambahJenis" tabindex="-1" aria-labelledby="labelTambahJenis" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title font-weight-bold" id="labelTambahJenis">
                    <i class="fas fa-plus mr-2"></i>Tambah Jenis
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= site_url('jenis/create'); ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold text-dark"><i class="fas fa-tag text-info mr-1"></i>Nama Jenis</label>
                        <input type="text" name="nama_jenis" class="form-control" placeholder="Masukkan nama jenis" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-dark"><i class="fas fa-sticky-note text-secondary mr-1"></i>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Opsional"></textarea>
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
<?php endif; ?>

<!-- Custom JavaScript for Enhanced Interactions -->
<script>
// Pagination and Search functionality
let currentPage = 1;
let entriesPerPage = 10;
let allRows = [];
let filteredRows = [];

document.addEventListener('DOMContentLoaded', function() {
    // Initialize
    allRows = Array.from(document.querySelectorAll('.jenis-row'));
    filteredRows = [...allRows];
    
    // Setup event listeners
    const searchInput = document.getElementById('searchJenis');
    const entriesSelect = document.getElementById('entriesPerPage');
    
    if (searchInput) searchInput.addEventListener('input', handleSearch);
    if (entriesSelect) entriesSelect.addEventListener('change', handleEntriesChange);
    
    // Initial render
    renderTable();
});

function handleSearch(e) {
    const searchTerm = e.target.value.toLowerCase();
    filteredRows = allRows.filter(row => {
        const nama = row.dataset.nama.toLowerCase();
        const keterangan = row.dataset.keterangan.toLowerCase();
        return nama.includes(searchTerm) || keterangan.includes(searchTerm);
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
    const tbody = document.getElementById('jenisTableBody');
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
    document.querySelectorAll('#totalJenis').forEach(el => el.textContent = filteredRows.length);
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
</script>

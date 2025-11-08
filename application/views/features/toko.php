<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-store text-primary mr-2"></i>Manajemen Toko
        </h1>
        <div class="btn-group" role="group">
            <button type="button" id="btnExportCsv" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel mr-1"></i>Export Excel
            </button>
            <button type="button" id="btnExportPdf" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf mr-1"></i>Export PDF
            </button>
        </div>
    </div>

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

    <div class="card shadow mb-4 border-left-primary">
        <div class="card-header py-3 bg-gradient-primary d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-table mr-2"></i>Data Toko
            </h6>
            <button type="button" class="btn btn-light btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambahToko">
                <i class="fas fa-plus mr-1"></i>Tambah Toko
            </button>
        </div>

        <div class="card-body">
            <div class="row">
                <!-- Main Content - Table -->
                <div class="col-lg-9">
                    <!-- Search and Filter Section -->
                    <div class="row mb-3">
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                                <input type="text" id="searchToko" class="form-control" placeholder="Cari nama toko atau alamat...">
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
                <table id="tableToko" class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="text-center" width="5%">
                                <i class="fas fa-hashtag"></i> No
                            </th>
                            <th scope="col" width="30%">
                                <i class="fas fa-store"></i> Nama Toko
                            </th>
                            <th scope="col" width="45%">
                                <i class="fas fa-map-marker-alt"></i> Alamat
                            </th>
                            <th scope="col" class="text-center col-action" width="20%">
                                <i class="fas fa-cogs"></i> Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody id="tokoTableBody">
                        <?php if (!empty($toko)): $i=1; foreach ($toko as $t): ?>
                            <tr class="toko-row" data-nama="<?= htmlspecialchars($t->nama_toko, ENT_QUOTES, 'UTF-8'); ?>" data-alamat="<?= htmlspecialchars($t->alamat_toko ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                <td class="text-center font-weight-bold text-primary row-number"><?= $i++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-circle bg-primary text-white mr-2">
                                            <i class="fas fa-store"></i>
                                        </div>
                                        <div>
                                            <div class="font-weight-bold text-dark"><?= htmlspecialchars($t->nama_toko, ENT_QUOTES, 'UTF-8'); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($t->alamat_toko)): ?>
                                        <small class="text-muted">
                                            <i class="fas fa-map-marker-alt mr-1"></i><?= htmlspecialchars($t->alamat_toko, ENT_QUOTES, 'UTF-8'); ?>
                                        </small>
                                    <?php else: ?>
                                        <span class="text-muted font-italic">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center col-action">
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalEditToko<?= (int)$t->toko_id; ?>" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#modalHapusToko<?= (int)$t->toko_id; ?>" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Edit Toko -->
                            <div class="modal fade" id="modalEditToko<?= (int)$t->toko_id; ?>" tabindex="-1" aria-labelledby="labelEditToko<?= (int)$t->toko_id; ?>" aria-hidden="true">
                              <div class="modal-dialog modal-lg">
                                <div class="modal-content border-0 shadow">
                                  <div class="modal-header bg-gradient-info text-white">
                                    <h5 class="modal-title font-weight-bold" id="labelEditToko<?= (int)$t->toko_id; ?>">
                                        <i class="fas fa-edit mr-2"></i>Edit Toko
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <form action="<?= site_url('toko/update/' . (int)$t->toko_id); ?>" method="post">
                                      <div class="modal-body">
                                        <div class="form-group">
                                            <label class="form-label font-weight-bold text-dark">
                                                <i class="fas fa-store text-primary mr-1"></i>Nama Toko
                                            </label>
                                            <input type="text" name="nama_toko" class="form-control" value="<?= htmlspecialchars($t->nama_toko, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Masukkan nama toko" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label font-weight-bold text-dark">
                                                <i class="fas fa-map-marker-alt text-danger mr-1"></i>Alamat
                                            </label>
                                            <textarea name="alamat_toko" class="form-control" rows="3" placeholder="Masukkan alamat lengkap (opsional)"><?= htmlspecialchars($t->alamat_toko ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                            <small class="text-muted">Contoh: Jl. Mawar No. 1, Kec. Sukajadi, Kota Bandung</small>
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

                            <!-- Modal Hapus Toko -->
                            <div class="modal fade" id="modalHapusToko<?= (int)$t->toko_id; ?>" tabindex="-1" aria-labelledby="labelHapusToko<?= (int)$t->toko_id; ?>" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content border-0 shadow">
                                  <div class="modal-header bg-gradient-danger text-white">
                                    <h5 class="modal-title font-weight-bold" id="labelHapusToko<?= (int)$t->toko_id; ?>">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>Konfirmasi Hapus
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <form action="<?= site_url('toko/delete/' . (int)$t->toko_id); ?>" method="post">
                                      <div class="modal-body">
                                        Apakah Anda yakin ingin menghapus toko <strong><?= htmlspecialchars($t->nama_toko, ENT_QUOTES, 'UTF-8'); ?></strong>?
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                      </div>
                                  </form>
                                </div>
                              </div>
                            </div>
                        <?php endforeach; else: ?>
                            <tr id="noDataRow">
                                <td colspan="4" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum Ada Data</h5>
                                        <p class="text-muted">Tidak ada data toko yang tersedia</p>
                                        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahToko">
                                            <i class="fas fa-plus mr-1"></i>Tambah Data Pertama
                                        </button>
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
                                <i class="fas fa-store fa-3x text-primary mb-2"></i>
                                <h5 class="font-weight-bold text-gray-800">Total Toko</h5>
                                <h2 class="text-primary mb-0">
                                    <span id="totalToko"><?= (isset($toko) && is_countable($toko)) ? count($toko) : 0; ?></span>
                                </h2>
                                <small class="text-muted">Toko Terdaftar</small>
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
                                    <i class="fas fa-check-circle text-success mr-2"></i>
                                    <strong>Tambah:</strong> Klik tombol "Tambah Toko"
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
                                    <strong>Cari:</strong> Ketik nama/alamat di kolom pencarian
                                </li>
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

    <!-- Modal Tambah Toko -->
    <div class="modal fade" id="modalTambahToko" tabindex="-1" aria-labelledby="labelTambahToko" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
          <div class="modal-header bg-gradient-primary text-white">
            <h5 class="modal-title font-weight-bold" id="labelTambahToko">
                <i class="fas fa-plus mr-2"></i>Tambah Toko
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="<?= site_url('toko/create'); ?>" method="post">
              <div class="modal-body">
                <div class="form-group">
                    <label class="form-label font-weight-bold text-dark">
                        <i class="fas fa-store text-primary mr-1"></i>Nama Toko
                    </label>
                    <input type="text" name="nama_toko" class="form-control" placeholder="Masukkan nama toko" required>
                </div>
                <div class="form-group">
                    <label class="form-label font-weight-bold text-dark">
                        <i class="fas fa-map-marker-alt text-danger mr-1"></i>Alamat
                    </label>
                    <textarea name="alamat_toko" class="form-control" rows="3" placeholder="Masukkan alamat lengkap (opsional)"></textarea>
                    <small class="text-muted">Contoh: Jl. Melati No. 10, Kec. Sukasari, Kota Bandung</small>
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
    allRows = Array.from(document.querySelectorAll('.toko-row'));
    filteredRows = [...allRows];
    
    // Setup event listeners
    document.getElementById('searchToko').addEventListener('input', handleSearch);
    document.getElementById('entriesPerPage').addEventListener('change', handleEntriesChange);
    document.getElementById('btnExportCsv').addEventListener('click', exportTokoExcel);
    document.getElementById('btnExportPdf').addEventListener('click', exportTokoPdf);
    
    // Initial render
    renderTable();
});

function handleSearch(e) {
    const searchTerm = e.target.value.toLowerCase();
    filteredRows = allRows.filter(row => {
        const nama = row.dataset.nama.toLowerCase();
        const alamat = row.dataset.alamat.toLowerCase();
        return nama.includes(searchTerm) || alamat.includes(searchTerm);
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
    const tbody = document.getElementById('tokoTableBody');
    const start = (currentPage - 1) * entriesPerPage;
    const end = start + entriesPerPage;
    const pageRows = filteredRows.slice(start, end);
    
    // Hide all rows
    allRows.forEach(row => row.style.display = 'none');
    
    // Show filtered rows for current page
    pageRows.forEach((row, index) => {
        row.style.display = '';
        row.querySelector('.row-number').textContent = start + index + 1;
    });
    
    // Update main info
    document.querySelectorAll('#totalToko').forEach(el => el.textContent = filteredRows.length);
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

// Export functions
function exportTokoExcel() {
    const table = document.getElementById('tableToko');
    const rows = Array.from(table.querySelectorAll('tr')).filter(tr => tr.style.display !== 'none');
    const csv = rows.map(tr => {
        return Array.from(tr.querySelectorAll('th,td'))
            .filter(td => !td.classList.contains('col-action'))
            .map(td => '"' + (td.innerText || '').trim().replace(/"/g, '""') + '"')
            .join(',');
    }).join('\n');
    
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    const now = new Date();
    a.download = `data_toko_${now.getFullYear()}-${(now.getMonth()+1).toString().padStart(2,'0')}-${now.getDate().toString().padStart(2,'0')}.csv`;
    a.click();
    URL.revokeObjectURL(url);
}

function exportTokoPdf() {
    const table = document.getElementById('tableToko');
    const w = window.open('', '_blank');
    const styles = document.querySelectorAll('link[rel="stylesheet"], style');
    let head = '<meta charset="utf-8"><title>Export Data Toko</title>';
    styles.forEach(s => { head += s.outerHTML; });
    
    w.document.write(`<!doctype html><html><head>${head}<style>body{padding:20px} table{width:100%!important} .col-action{display:none!important}</style></head><body>`);
    w.document.write(`<h2 style="text-align:center">Data Toko</h2>`);
    w.document.write(`<p style="text-align:center">Tanggal: ${new Date().toLocaleDateString('id-ID')}</p>`);
    
    const tableClone = table.cloneNode(true);
    tableClone.querySelectorAll('.col-action').forEach(cell => cell.remove());
    tableClone.querySelectorAll('tr').forEach(tr => {
        if (tr.style.display === 'none') tr.remove();
    });
    
    w.document.write(tableClone.outerHTML);
    w.document.write('</body></html>');
    w.document.close();
    setTimeout(() => { w.print(); w.close(); }, 500);
}
</script>

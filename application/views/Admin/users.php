<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users text-warning mr-2"></i>Manajemen User
        </h1>
        <div class="btn-group" role="group">
            <div class="btn-group" role="group">
                <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownFilter" data-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-filter mr-1"></i>Filter Level
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownFilter">
                    <a class="dropdown-item <?= empty($selected_level) ? 'active' : ''; ?>" href="<?= base_url('user') ?>">
                        <i class="fas fa-list mr-2"></i>Semua Data
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item <?= ($selected_level === 'admin') ? 'active' : ''; ?>" href="<?= base_url('user?level=admin') ?>">
                        <i class="fas fa-user-shield mr-2"></i>Admin
                    </a>
                    <a class="dropdown-item <?= ($selected_level === 'kepala_gudang') ? 'active' : ''; ?>" href="<?= base_url('user?level=kepala_gudang') ?>">
                        <i class="fas fa-warehouse mr-2"></i>Kepala Gudang
                    </a>
                    <a class="dropdown-item <?= ($selected_level === 'dropping') ? 'active' : ''; ?>" href="<?= base_url('user?level=dropping') ?>">
                        <i class="fas fa-truck mr-2"></i>Dropping
                    </a>
                    <a class="dropdown-item <?= ($selected_level === 'sales') ? 'active' : ''; ?>" href="<?= base_url('user?level=sales') ?>">
                        <i class="fas fa-chart-line mr-2"></i>Sales
                    </a>
                </div>
            </div>
            <button type="button" id="btnExportCsv" class="btn btn-success btn-sm" onclick="testExportExcel()">
                <i class="fas fa-file-excel mr-1"></i>Export Excel
            </button>
            <button type="button" id="btnExportPdf" class="btn btn-danger btn-sm" onclick="testExportPdf()">
                <i class="fas fa-file-pdf mr-1"></i>Export PDF
            </button>

        </div>
    </div>

    <div class="card shadow mb-4 border-left-warning">
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-gradient-warning">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-table mr-2"></i>Daftar User
            </h6>
             <button type="button" class="btn btn-light btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambahUser">
                <i class="fas fa-user-plus mr-1"></i> Tambah User
            </button>
        </div>

        <div class="card-body">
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

            <div class="table-responsive">
                <table id="tableUsers" class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="text-center" width="8%">
                                <i class=""></i> No
                            </th>
                            <th scope="col" width="25%">
                                <i class="fas fa-user"></i> Username
                            </th>
                            <th scope="col" width="30%">
                                <i class="fas fa-id-card"></i> Nama Lengkap
                            </th>
                            <th scope="col" class="text-center" width="17%">
                                <i class="fas fa-shield-alt"></i> Level
                            </th>
                            <th scope="col" class="text-center" width="20%">
                                <i class="fas fa-cogs"></i> Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                            <?php $no = 1;
                            foreach ($users as $u): ?>
                                <tr class="hover-shadow">
                                    <td class="text-center font-weight-bold text-primary"><?= $no++; ?></td>
                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-circle bg-warning text-white mr-2">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <span class="font-weight-bold"><?= htmlspecialchars($u->username, ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                    </td>
                                    <td class="text-left">
                                        <span class="text-dark"><?= htmlspecialchars($u->nama_lengkap, ENT_QUOTES, 'UTF-8'); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        $level_colors = [
                                            'admin' => 'badge-danger',
                                            'kepala_gudang' => 'badge-primary',
                                            'dropping' => 'badge-info',
                                            'sales' => 'badge-success'
                                        ];
                                        $badge_class = $level_colors[$u->level] ?? 'badge-secondary';
                                        ?>
                                        <span class="badge <?= $badge_class; ?> badge-pill px-3 py-2 text-uppercase font-weight-bold">
                                            <?= htmlspecialchars(str_replace('_', ' ', $u->level), ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalEditUser<?= (int)$u->user_id; ?>" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#modalHapusUser<?= (int)$u->user_id; ?>" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Edit User -->
                                <div class="modal fade" id="modalEditUser<?= (int)$u->user_id; ?>" tabindex="-1" aria-labelledby="labelEditUser<?= (int)$u->user_id; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-gradient-info text-white">
                                                <h5 class="modal-title font-weight-bold" id="labelEditUser<?= (int)$u->user_id; ?>">
                                                    <i class="fas fa-user-edit mr-2"></i>Edit User
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="<?= site_url('usr/update/' . (int)$u->user_id); ?>" method="post">
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="form-label font-weight-bold text-dark">
                                                            <i class="fas fa-user text-info mr-1"></i>Username
                                                        </label>
                                                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($u->username, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Masukkan username" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-label font-weight-bold text-dark">
                                                            <i class="fas fa-lock text-warning mr-1"></i>Password (kosongkan bila tidak diubah)
                                                        </label>
                                                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-label font-weight-bold text-dark">
                                                            <i class="fas fa-id-card text-success mr-1"></i>Nama Lengkap
                                                        </label>
                                                        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($u->nama_lengkap, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Masukkan nama lengkap" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-label font-weight-bold text-dark">
                                                            <i class="fas fa-shield-alt text-primary mr-1"></i>Level
                                                        </label>
                                                        <select name="level" class="form-control" required>
                                                            <option value="">- Pilih Level -</option>
                                                            <?php foreach (($levels ?? ['admin', 'kepala_gudang', 'dropping', 'sales']) as $lv): ?>
                                                                <option value="<?= $lv; ?>" <?= ($u->level === $lv) ? 'selected' : ''; ?>><?= ucfirst(str_replace('_', ' ', $lv)); ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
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

                                <!-- Modal Hapus User -->
                                <div class="modal fade" id="modalHapusUser<?= (int)$u->user_id; ?>" tabindex="-1" aria-labelledby="labelHapusUser<?= (int)$u->user_id; ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-gradient-danger text-white">
                                                <h5 class="modal-title font-weight-bold" id="labelHapusUser<?= (int)$u->user_id; ?>">
                                                    <i class="fas fa-exclamation-triangle mr-2"></i>Konfirmasi Hapus
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="<?= site_url('usr/delete/' . (int)$u->user_id); ?>" method="post">
                                                <div class="modal-body">
                                                    Apakah Anda yakin ingin menghapus user <strong><?= htmlspecialchars($u->username, ENT_QUOTES, 'UTF-8'); ?></strong>?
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
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i><br>
                                    <span class="font-weight-bold">Belum ada data user</span><br>
                                    <small>Silakan tambah user baru</small>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-labelledby="labelTambahUser" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-gradient-warning text-white">
                <h5 class="modal-title font-weight-bold" id="labelTambahUser">
                    <i class="fas fa-user-plus mr-2"></i>Tambah User
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= site_url('usr/create'); ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label font-weight-bold text-dark">
                            <i class="fas fa-user text-info mr-1"></i>Username
                        </label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label font-weight-bold text-dark">
                            <i class="fas fa-lock text-warning mr-1"></i>Password
                        </label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label font-weight-bold text-dark">
                            <i class="fas fa-id-card text-success mr-1"></i>Nama Lengkap
                        </label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label font-weight-bold text-dark">
                            <i class="fas fa-shield-alt text-primary mr-1"></i>Level
                        </label>
                        <select name="level" class="form-control" required>
                            <option value="">- Pilih Level -</option>
                            <?php foreach (($levels ?? ['admin', 'kepala_gudang', 'dropping', 'sales']) as $lv): ?>
                                <option value="<?= $lv; ?>"><?= ucfirst(str_replace('_', ' ', $lv)); ?></option>
                            <?php endforeach; ?>
                        </select>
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
.hover-shadow:hover {
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.08);
}

.icon-circle {
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
}

.badge-pill {
    font-size: 0.875rem;
}

@media (max-width: 768px) {
    .icon-circle {
        width: 1.5rem;
        height: 1.5rem;
        font-size: 0.75rem;
    }
    
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
}
</style>

<script>
// Export table to CSV (Excel-friendly) - sama seperti barang keluar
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
    const blob = new Blob([content], { type: mime });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}

// Export functions - sama seperti barang keluar
function testExportExcel() {
    const csv = tableToCSV('tableUsers');
    const now = new Date();
    const level = new URLSearchParams(window.location.search).get('level') || 'all';
    const filename = `data_user_${level}_${now.getFullYear()}-${(now.getMonth()+1).toString().padStart(2,'0')}-${now.getDate().toString().padStart(2,'0')}.csv`;
    downloadFile(filename, csv, 'text/csv;charset=utf-8;');
}

function testExportPdf() {
    // Open print window with table content - sama seperti barang keluar
    const table = document.getElementById('tableUsers');
    if (!table) return;
    
    const w = window.open('', '_blank');
    const styles = document.querySelectorAll('link[rel="stylesheet"], style');
    
    // Build head with existing styles
    let head = '<meta charset="utf-8">\n<title>Export Data User</title>\n';
    styles.forEach(s => { head += s.outerHTML + '\n'; });
    
    w.document.write(`<!doctype html><html><head>${head}<style>body{padding:20px} table{width:100%!important} .btn-group{display:none!important}</style></head><body>`);
    
    // Add header title
    const level = new URLSearchParams(window.location.search).get('level');
    const headerTitle = level ? `Data User - ${level.charAt(0).toUpperCase() + level.slice(1)}` : 'Data User - Semua Level';
    w.document.write(`<h2 style="text-align:center">${headerTitle}</h2>`);
    w.document.write(`<p style="text-align:center">Tanggal: ${new Date().toLocaleDateString('id-ID')}</p>`);
    
    // Clone table and remove action column
    const tableClone = table.cloneNode(true);
    const actionHeaders = tableClone.querySelectorAll('th:last-child, td:last-child');
    actionHeaders.forEach(cell => cell.remove());
    
    w.document.write(tableClone.outerHTML);
    w.document.write('</body></html>');
    w.document.close();
    w.focus();
    
    // Print after styles load
    setTimeout(() => { w.print(); w.close(); }, 500);
}

// Initialize export buttons
document.addEventListener('DOMContentLoaded', function() {
    const btnCsv = document.getElementById('btnExportCsv');
    const btnPdf = document.getElementById('btnExportPdf');

    if (btnCsv) {
        btnCsv.addEventListener('click', testExportExcel);
    }

    if (btnPdf) {
        btnPdf.addEventListener('click', testExportPdf);
    }
});
</script>
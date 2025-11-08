<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tags text-info mr-2"></i>Manajemen Jenis Produk
        </h1>
        <div class="btn-group" role="group">
            <button type="button" id="btnExportCsv" class="btn btn-success btn-sm" onclick="exportJenisExcel()">
                <i class="fas fa-file-excel mr-1"></i>Export Excel
            </button>
            <button type="button" id="btnExportPdf" class="btn btn-danger btn-sm" onclick="exportJenisPdf()">
                <i class="fas fa-file-pdf mr-1"></i>Export PDF
            </button>
        </div>
    </div>

    <div class="card shadow mb-4 border-left-info">
        <div class="card-header py-3 bg-gradient-info d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-table mr-2"></i>Data Jenis Produk
            </h6>
            <button type="button" class="btn btn-light btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambahJenis">
                <i class="fas fa-user-plus mr-1"></i> Tambah Jenis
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
                <table id="tableJenis" class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="text-center" width="8%">
                                <i class=""></i> No
                            </th>
                            <th scope="col" width="30%">
                                <i class="fas fa-tag"></i> Nama Jenis
                            </th>
                            <th scope="col" width="42%">
                                <i class="fas fa-sticky-note"></i> Keterangan
                            </th>
                            <th scope="col" class="text-center" width="20%">
                                <i class="fas fa-cogs"></i> Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($jenis_barang)): ?>
                            <?php $no = 1; foreach ($jenis_barang as $j): ?>
                                <tr class="hover-shadow">
                                    <td class="text-center font-weight-bold text-primary"><?= $no++; ?></td>
                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-circle bg-info text-white mr-2">
                                                <i class="fas fa-tag"></i>
                                            </div>
                                            <span class="font-weight-bold"><?= htmlspecialchars($j->nama_jenis, ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                    </td>
                                    <td class="text-left">
                                        <?php if (!empty($j->keterangan)): ?>
                                            <span class="text-dark"><?= nl2br(htmlspecialchars($j->keterangan, ENT_QUOTES, 'UTF-8')); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted font-italic">Tidak ada keterangan</span>
                                        <?php endif; ?>
                                    </td>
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
                                </tr>

                                <!-- Modal Edit Jenis -->
                                <div class="modal fade" id="modalEditJenis<?= (int)$j->jenis_id; ?>" tabindex="-1" aria-labelledby="labelEditJenis<?= (int)$j->jenis_id; ?>" aria-hidden="true">
                                  <div class="modal-dialog modal-lg">
                                    <div class="modal-content border-0 shadow">
                                      <div class="modal-header bg-gradient-info text-white">
                                        <h5 class="modal-title font-weight-bold" id="labelEditJenis<?= (int)$j->jenis_id; ?>">
                                            <i class="fas fa-edit mr-2"></i>Edit Jenis Produk
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <form action="<?= site_url('jenis/update/' . (int)$j->jenis_id); ?>" method="post">
                                          <div class="modal-body">
                                              <div class="form-group">
                                                  <label class="form-label font-weight-bold text-dark">
                                                      <i class="fas fa-tag text-info mr-1"></i>Nama Jenis
                                                  </label>
                                                  <input type="text" name="nama_jenis" class="form-control" value="<?= htmlspecialchars($j->nama_jenis, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Masukkan nama jenis produk" required>
                                              </div>
                                              <div class="form-group">
                                                  <label class="form-label font-weight-bold text-dark">
                                                      <i class="fas fa-sticky-note text-secondary mr-1"></i>Keterangan
                                                  </label>
                                                  <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan jenis produk (opsional)"><?= htmlspecialchars($j->keterangan ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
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

                                <!-- Modal Hapus Jenis -->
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
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i><br>
                                    <span class="font-weight-bold">Belum ada data jenis produk</span><br>
                                    <small>Silakan tambah jenis produk baru</small>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Modal Tambah Jenis -->
<div class="modal fade" id="modalTambahJenis" tabindex="-1" aria-labelledby="labelTambahJenis" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-gradient-info text-white">
        <h5 class="modal-title font-weight-bold" id="labelTambahJenis">
            <i class="fas fa-plus mr-2"></i>Tambah Jenis Produk
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?= site_url('jenis/create'); ?>" method="post">
          <div class="modal-body">
              <div class="form-group">
                  <label class="form-label font-weight-bold text-dark">
                      <i class="fas fa-tag text-info mr-1"></i>Nama Jenis
                  </label>
                  <input type="text" name="nama_jenis" class="form-control" placeholder="Masukkan nama jenis produk" required>
              </div>
              <div class="form-group">
                  <label class="form-label font-weight-bold text-dark">
                      <i class="fas fa-sticky-note text-secondary mr-1"></i>Keterangan
                  </label>
                  <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan jenis produk (opsional)"></textarea>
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

<script>
// Export functions for Jenis Barang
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

function exportJenisExcel() {
    const csv = tableToCSV('tableJenis');
    const now = new Date();
    const filename = `data_jenis_barang_${now.getFullYear()}-${(now.getMonth()+1).toString().padStart(2,'0')}-${now.getDate().toString().padStart(2,'0')}.csv`;
    downloadFile(filename, csv, 'text/csv;charset=utf-8;');
}

function exportJenisPdf() {
    // Open print window with table content
    const table = document.getElementById('tableJenis');
    if (!table) return;
    
    const w = window.open('', '_blank');
    const styles = document.querySelectorAll('link[rel="stylesheet"], style');
    
    // Build head with existing styles
    let head = '<meta charset="utf-8">\n<title>Export Data Jenis Barang</title>\n';
    styles.forEach(s => { head += s.outerHTML + '\n'; });
    
    w.document.write(`<!doctype html><html><head>${head}<style>body{padding:20px} table{width:100%!important} .btn-group{display:none!important}</style></head><body>`);
    
    // Add header title
    w.document.write(`<h2 style="text-align:center">Data Jenis Barang</h2>`);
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
</script>
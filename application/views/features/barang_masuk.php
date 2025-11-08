<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-arrow-down text-success mr-2"></i>Manajemen Barang Masuk
        </h1>
         <div class="d-none d-sm-inline-block">
            <small class="text-muted">
                <i class="fas fa-calendar-alt mr-1"></i>
                Menampilkan data: <?php 
                $bulanNama = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                echo $bulanNama[$selected_bulan] . ' ' . $selected_tahun; 
                ?>
            </small>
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

    <div class="card shadow mb-4 border-left-success">
        <div class="card-header py-3 bg-gradient-success d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-table mr-2"></i>Data Barang Masuk
            </h6>
            <button type="button" class="btn btn-light btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambahMasuk">
            <i class="fas fa-user-plus mr-1"></i> Tambah Barang Masuk
        </button>
        </div>

        <div class="card-body">
            <div class="row">
                <!-- Main Content - Table -->
                <div class="col-lg-9">
            <!-- Filter Section -->
            <div class="card mb-3 border-left-info">
                <div class="card-body py-3">
                    <form method="get" action="<?= site_url('masuk'); ?>">
                        <div class="row align-items-end">
                            <div class="col-md-3 col-sm-6 mb-2">
                                <label class="form-label font-weight-bold text-dark">
                                    <i class="fas fa-calendar-alt text-info mr-1"></i>Bulan
                                </label>
                                <select name="bulan" class="form-control form-control-sm">
                                    <option value="">Semua Bulan</option>
                                    <?php 
                                    $bulan_names = [
                                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                    ];
                                    for ($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?= $i; ?>" <?= ($selected_bulan == $i ? 'selected' : ''); ?>>
                                            <?= $bulan_names[$i]; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-2">
                                <label class="form-label font-weight-bold text-dark">
                                    <i class="fas fa-calendar text-info mr-1"></i>Tahun
                                </label>
                                <select name="tahun" class="form-control form-control-sm">
                                    <option value="">Semua Tahun</option>
                                    <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                        <option value="<?= $y; ?>" <?= ($selected_tahun == $y ? 'selected' : ''); ?>>
                                            <?= $y; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3 col-sm-12 mb-2">
                                <div class="btn-group" role="group">
                                    <button type="submit" class="btn btn-info btn-sm">
                                        <i class="fas fa-filter mr-1"></i>Terapkan Filter
                                    </button>
                                    <a href="<?= site_url('masuk'); ?>" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-undo mr-1"></i>Reset
                                    </a>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Total data: <span class="font-weight-bold text-primary"><?= count($list); ?></span> record
                                </small>
                            </div>
                            <div class="col-md-3 col-sm-12 mb-2 text-md-right text-sm-left">
                                <div class="btn-group" role="group">
                                    <button type="button" id="btnExportCsv" class="btn btn-success btn-sm">
                                        <i class="fas fa-file-excel mr-1"></i>Export Excel
                                    </button>
                                    <button type="button" id="btnExportPdf" class="btn btn-danger btn-sm">
                                        <i class="fas fa-file-pdf mr-1"></i>Export PDF
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

                    <!-- Search Section -->
                    <div class="row mb-3">
                        <div class="col-md-7">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                                <input type="text" id="searchMasuk" class="form-control" placeholder="Cari nama barang atau keterangan...">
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
                <table id="tableMasuk" class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="text-center" width="5%">
                                <i class=""></i> No
                            </th>
                            <th scope="col" width="20%">
                                <i class="fas fa-box"></i> Barang
                            </th>
                            <th scope="col" class="text-center" width="10%">
                                <i class="fas fa-sort-numeric-up"></i> Jumlah
                            </th>
                            <th scope="col" class="text-center" width="15%">
                                <i class="fas fa-clock"></i> Tanggal
                            </th>
                            <th scope="col" class="text-center" width="12%">
                                <i class="fas fa-user"></i> User
                            </th>
                            <th scope="col" width="23%">
                                <i class="fas fa-sticky-note"></i> Keterangan
                            </th>
                            <th scope="col" class="text-center" width="15%">
                                <i class="fas fa-cogs"></i> Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody id="masukTableBody">
                        <?php if (!empty($list)): ?>
                            <?php $no = 1; foreach ($list as $r): ?>
                                <tr class="masuk-row hover-shadow" data-barang="<?= htmlspecialchars($r->nama_barang, ENT_QUOTES, 'UTF-8'); ?>" data-keterangan="<?= htmlspecialchars($r->keterangan ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    <td class="text-center font-weight-bold text-primary row-number"><?= $no++; ?></td>
                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                            <span class="font-weight-bold"><?= htmlspecialchars($r->nama_barang, ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-success badge-pill px-3 py-2">
                                            <?= (int)$r->jumlah_masuk; ?> pcs
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-dark font-weight-bold">
                                            <i class="fas fa-calendar-day mr-1"></i>
                                            <?= htmlspecialchars(date('d/m/Y', strtotime($r->tanggal_masuk)), ENT_QUOTES, 'UTF-8'); ?>
                                        </small><br>
                                        <small class="text-info">
                                            <i class="fas fa-clock mr-1"></i>
                                            <?= htmlspecialchars(date('H:i', strtotime($r->tanggal_masuk)), ENT_QUOTES, 'UTF-8'); ?>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="user-info">
                                            <small class="font-weight-bold"><?= htmlspecialchars($r->username ?? '-', ENT_QUOTES, 'UTF-8'); ?></small>
                                        </div>
                                    </td>
                                    <td class="text-left">
                                        <?php if (!empty($r->keterangan)): ?>
                                            <span class="text-dark"><?= htmlspecialchars($r->keterangan, ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted font-italic">Tidak ada keterangan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalViewMasuk<?= (int)$r->masuk_id; ?>" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning" data-toggle="modal" data-target="#modalEditMasuk<?= (int)$r->masuk_id; ?>" title="Edit Data">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#modalHapusMasuk<?= (int)$r->masuk_id; ?>" title="Hapus Data">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Detail -->
                                <div class="modal fade" id="modalViewMasuk<?= (int)$r->masuk_id; ?>" tabindex="-1" aria-labelledby="labelViewMasuk<?= (int)$r->masuk_id; ?>" aria-hidden="true">
                                  <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                      <div class="modal-header bg-gradient-info text-white">
                                        <h5 class="modal-title" id="labelViewMasuk<?= (int)$r->masuk_id; ?>">
                                            <i class="fas fa-info-circle mr-2"></i>Detail Barang Masuk
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="info-item mb-3">
                                                    <label class="text-muted small font-weight-bold">NAMA BARANG</label>
                                                    <div class="mt-1">
                                                        <i class="fas fa-box text-primary mr-1"></i>
                                                        <span class="font-weight-bold text-dark"><?= htmlspecialchars($r->nama_barang, ENT_QUOTES, 'UTF-8'); ?></span>
                                                    </div>
                                                </div>
                                                <div class="info-item mb-3">
                                                    <label class="text-muted small font-weight-bold">JUMLAH MASUK</label>
                                                    <div class="mt-1">
                                                        <span class="badge badge-success badge-pill px-3 py-2 font-size-sm">
                                                            <i class="fas fa-sort-numeric-up mr-1"></i><?= (int)$r->jumlah_masuk; ?> pcs
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="info-item mb-3">
                                                    <label class="text-muted small font-weight-bold">TANGGAL & WAKTU</label>
                                                    <div class="mt-1">
                                                        <div class="text-dark">
                                                            <i class="fas fa-calendar-day text-primary mr-1"></i>
                                                            <?= htmlspecialchars(date('d F Y', strtotime($r->tanggal_masuk)), ENT_QUOTES, 'UTF-8'); ?>
                                                        </div>
                                                        <div class="text-info small">
                                                            <i class="fas fa-clock mr-1"></i>
                                                            <?= htmlspecialchars(date('H:i:s', strtotime($r->tanggal_masuk)), ENT_QUOTES, 'UTF-8'); ?> WIB
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="info-item mb-3">
                                                    <label class="text-muted small font-weight-bold">USER PENGINPUT</label>
                                                    <div class="d-flex align-items-center mt-1">
                                                        <div class="icon-circle bg-info text-white mr-2">
                                                            <i class="fas fa-user"></i>
                                                        </div>
                                                        <div>
                                                            <div class="font-weight-bold"><?= htmlspecialchars($r->username ?? '-', ENT_QUOTES, 'UTF-8'); ?></div>
                                                            <small class="text-muted"><?= htmlspecialchars($r->user_level ?? '-', ENT_QUOTES, 'UTF-8'); ?></small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="info-item mb-3">
                                                    <label class="text-muted small font-weight-bold">KETERANGAN</label>
                                                    <div class="mt-1">
                                                        <?php if (!empty($r->keterangan)): ?>
                                                            <div class="p-2 bg-light rounded border-left border-info">
                                                                <i class="fas fa-sticky-note text-info mr-1"></i>
                                                                <span class="text-dark"><?= htmlspecialchars($r->keterangan, ENT_QUOTES, 'UTF-8'); ?></span>
                                                            </div>
                                                        <?php else: ?>
                                                            <span class="text-muted font-italic">Tidak ada keterangan</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                            <i class="fas fa-times mr-1"></i>Tutup
                                        </button>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEditMasuk<?= (int)$r->masuk_id; ?>" tabindex="-1" aria-labelledby="labelEditMasuk<?= (int)$r->masuk_id; ?>" aria-hidden="true">
                                  <div class="modal-dialog modal-lg">
                                    <div class="modal-content border-0 shadow">
                                      <div class="modal-header bg-gradient-warning text-white">
                                        <h5 class="modal-title font-weight-bold" id="labelEditMasuk<?= (int)$r->masuk_id; ?>">
                                            <i class="fas fa-edit mr-2"></i>Edit Barang Masuk
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <form action="<?= site_url('masuk/update/' . (int)$r->masuk_id); ?>" method="post">
                                          <div class="modal-body">
                                              <div class="row">
                                                  <div class="col-md-6">
                                                      <div class="form-group">
                                                          <label class="form-label font-weight-bold text-dark">
                                                              <i class="fas fa-box text-primary mr-1"></i>Nama Barang
                                                          </label>
                                                          <select name="barang_id" class="form-control" required>
                                                              <option value="">- Pilih Barang -</option>
                                                              <?php if (!empty($barang)): foreach ($barang as $b): ?>
                                                                  <option value="<?= (int)$b->barang_id; ?>" <?= ((int)$b->barang_id === (int)$r->barang_id) ? 'selected' : ''; ?>>
                                                                      <?= htmlspecialchars($b->nama_barang, ENT_QUOTES, 'UTF-8'); ?>
                                                                  </option>
                                                              <?php endforeach; endif; ?>
                                                          </select>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-6">
                                                      <div class="form-group">
                                                          <label class="form-label font-weight-bold text-dark">
                                                              <i class="fas fa-sort-numeric-up text-success mr-1"></i>Jumlah Masuk
                                                          </label>
                                                          <input type="number" name="jumlah_masuk" class="form-control" value="<?= (int)$r->jumlah_masuk; ?>" min="1" placeholder="Masukkan jumlah" required>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-6">
                                                      <div class="form-group">
                                                          <label class="form-label font-weight-bold text-dark">
                                                              <i class="fas fa-calendar-alt text-info mr-1"></i>Tanggal Masuk
                                                          </label>
                                                          <input type="datetime-local" name="tanggal_masuk" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($r->tanggal_masuk)); ?>" required>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-6">
                                                      <div class="form-group">
                                                          <label class="form-label font-weight-bold text-dark">
                                                              <i class="fas fa-user text-warning mr-1"></i>User (Kepala Gudang)
                                                          </label>
                                                          <select name="user_id" class="form-control" required>
                                                              <option value="">- Pilih User -</option>
                                                              <?php if (!empty($users)): foreach ($users as $u): ?>
                                                                  <option value="<?= (int)$u->user_id; ?>" <?= ((int)$u->user_id === (int)$r->user_id) ? 'selected' : ''; ?>>
                                                                      <?= htmlspecialchars($u->username, ENT_QUOTES, 'UTF-8'); ?>
                                                                  </option>
                                                              <?php endforeach; endif; ?>
                                                          </select>
                                                      </div>
                                                  </div>
                                                  <div class="col-md-12">
                                                      <div class="form-group">
                                                          <label class="form-label font-weight-bold text-dark">
                                                              <i class="fas fa-sticky-note text-secondary mr-1"></i>Keterangan
                                                          </label>
                                                          <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan (opsional)"><?= htmlspecialchars($r->keterangan ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                          <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                <i class="fas fa-times mr-1"></i>Batal
                                            </button>
                                            <button type="submit" class="btn btn-warning">
                                                <i class="fas fa-save mr-1"></i>Simpan Perubahan
                                            </button>
                                          </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>

                                <!-- Modal Hapus -->
                                <div class="modal fade" id="modalHapusMasuk<?= (int)$r->masuk_id; ?>" tabindex="-1" aria-labelledby="labelHapusMasuk<?= (int)$r->masuk_id; ?>" aria-hidden="true">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                      <div class="modal-header bg-gradient-danger text-white">
                                        <h5 class="modal-title" id="labelHapusMasuk<?= (int)$r->masuk_id; ?>">
                                            <i class="fas fa-exclamation-triangle mr-2"></i>Konfirmasi Hapus
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <form action="<?= site_url('masuk/delete/' . (int)$r->masuk_id); ?>" method="post">
                                          <div class="modal-body">
                                            <div class="text-center mb-3">
                                                <i class="fas fa-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                                            </div>
                                            <p class="text-center">Apakah Anda yakin ingin menghapus data barang masuk ini?</p>
                                            <div class="alert alert-warning">
                                                <strong>Barang:</strong> <?= htmlspecialchars($r->nama_barang, ENT_QUOTES, 'UTF-8'); ?><br>
                                                <strong>Jumlah:</strong> <?= (int)$r->jumlah_masuk; ?> pcs<br>
                                                <strong>Tanggal:</strong> <?= htmlspecialchars(date('d/m/Y H:i', strtotime($r->tanggal_masuk)), ENT_QUOTES, 'UTF-8'); ?>
                                            </div>
                                            <p class="text-danger small"><i class="fas fa-info-circle mr-1"></i>Tindakan ini akan mengurangi stok barang dan tidak dapat dibatalkan.</p>
                                          </div>
                                          <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                <i class="fas fa-times mr-1"></i>Batal
                                            </button>
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fas fa-trash mr-1"></i>Hapus
                                            </button>
                                          </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>
                            <?php endforeach; else: ?>
                             <tr id="noDataRow">
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum Ada Data</h5>
                                        <p class="text-muted">Tidak ada data barang Masuk untuk periode yang dipilih</p>
                                        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahMasuk">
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
                    <div class="card border-left-success shadow-sm mb-3">
                        <div class="card-body">
                            <div class="text-center mb-2">
                                <i class="fas fa-arrow-down fa-3x text-success mb-2"></i>
                                <h5 class="font-weight-bold text-gray-800">Total Data</h5>
                                <h2 class="text-success mb-0">
                                    <span id="totalMasuk"><?= count($list); ?></span>
                                </h2>
                                <small class="text-muted">Barang Masuk</small>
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
                                    <strong>Tambah:</strong> Klik tombol "Tambah Barang Masuk"
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-eye text-info mr-2"></i>
                                    <strong>Detail:</strong> Klik ikon mata untuk lihat detail
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-edit text-warning mr-2"></i>
                                    <strong>Edit:</strong> Klik ikon pensil pada kolom Aksi
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-trash text-danger mr-2"></i>
                                    <strong>Hapus:</strong> Klik ikon tempat sampah
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-search text-primary mr-2"></i>
                                    <strong>Cari:</strong> Ketik di kolom pencarian
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Statistics Card -->
                    <div class="card border-left-primary shadow-sm">
                        <div class="card-header bg-primary text-white py-2">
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
<div class="modal fade" id="modalTambahMasuk" tabindex="-1" aria-labelledby="labelTambahMasuk" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-gradient-success text-white">
        <h5 class="modal-title" id="labelTambahMasuk">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Barang Masuk
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?= site_url('masuk/create'); ?>" method="post">
          <div class="modal-body">
              <div class="row">
                  <div class="col-md-6">
                      <div class="form-group">
                          <label class="form-label font-weight-bold text-dark">
                              <i class="fas fa-box text-primary mr-1"></i>Barang
                          </label>
                          <select name="barang_id" class="form-control" required>
                              <option value="">- Pilih Barang -</option>
                              <?php if (!empty($barang)): foreach ($barang as $b): ?>
                                  <option value="<?= (int)$b->barang_id; ?>"><?= htmlspecialchars($b->nama_barang, ENT_QUOTES, 'UTF-8'); ?></option>
                              <?php endforeach; endif; ?>
                          </select>
                      </div>
                      <div class="form-group">
                          <label class="form-label font-weight-bold text-dark">
                              <i class="fas fa-user text-info mr-1"></i>User (Kepala Gudang)
                          </label>
                          <select name="user_id" class="form-control" required>
                              <option value="">- Pilih User -</option>
                              <?php if (!empty($users)): foreach ($users as $u): ?>
                                  <option value="<?= (int)$u->user_id; ?>"><?= htmlspecialchars($u->username, ENT_QUOTES, 'UTF-8'); ?></option>
                              <?php endforeach; endif; ?>
                          </select>
                      </div>
                      <div class="form-group">
                          <label class="form-label font-weight-bold text-dark">
                              <i class="fas fa-sort-numeric-up text-success mr-1"></i>Jumlah
                          </label>
                          <div class="input-group">
                              <input type="number" name="jumlah_masuk" class="form-control" min="1" placeholder="Masukkan jumlah" required>
                              <div class="input-group-append">
                                  <span class="input-group-text">pcs</span>
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="col-md-6">
                      <div class="form-group">
                          <label class="form-label font-weight-bold text-dark">
                              <i class="fas fa-calendar-alt text-warning mr-1"></i>Tanggal & Waktu
                          </label>
                          <input type="datetime-local" name="tanggal_masuk" class="form-control">
                          <small class="text-muted">
                              <i class="fas fa-info-circle mr-1"></i>Biarkan kosong untuk otomatis pakai waktu saat ini
                          </small>
                      </div>
                      <div class="form-group">
                          <label class="form-label font-weight-bold text-dark">
                              <i class="fas fa-sticky-note text-secondary mr-1"></i>Keterangan
                          </label>
                          <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan (opsional)"></textarea>
                      </div>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                <i class="fas fa-times mr-1"></i>Batal
            </button>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save mr-1"></i>Simpan Data
            </button>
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
    allRows = Array.from(document.querySelectorAll('.masuk-row'));
    filteredRows = [...allRows];
    
    // Setup event listeners
    const searchInput = document.getElementById('searchMasuk');
    const entriesSelect = document.getElementById('entriesPerPage');
    
    if (searchInput) searchInput.addEventListener('input', handleSearch);
    if (entriesSelect) entriesSelect.addEventListener('change', handleEntriesChange);
    
    const btnCsv = document.getElementById('btnExportCsv');
    const btnPdf = document.getElementById('btnExportPdf');
    if (btnCsv) btnCsv.addEventListener('click', exportMasukExcel);
    if (btnPdf) btnPdf.addEventListener('click', exportMasukPdf);
    
    // Initial render
    renderTable();
});

function handleSearch(e) {
    const searchTerm = e.target.value.toLowerCase();
    filteredRows = allRows.filter(row => {
        const barang = row.dataset.barang.toLowerCase();
        const keterangan = row.dataset.keterangan.toLowerCase();
        return barang.includes(searchTerm) || keterangan.includes(searchTerm);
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
    const tbody = document.getElementById('masukTableBody');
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
    document.querySelectorAll('#totalMasuk').forEach(el => el.textContent = filteredRows.length);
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

// Export functions for Barang Masuk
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

function exportMasukExcel() {
    const csv = tableToCSV('tableMasuk');
    const now = new Date();
    
    // Get filter parameters for filename
    const urlParams = new URLSearchParams(window.location.search);
    const bulan = urlParams.get('bulan') || 'all';
    const tahun = urlParams.get('tahun') || 'all';
    
    const filename = `data_barang_masuk_${bulan}_${tahun}_${now.getFullYear()}-${(now.getMonth()+1).toString().padStart(2,'0')}-${now.getDate().toString().padStart(2,'0')}.csv`;
    downloadFile(filename, csv, 'text/csv;charset=utf-8;');
}

function exportMasukPdf() {
    // Open print window with table content
    const table = document.getElementById('tableMasuk');
    if (!table) return;
    
    const w = window.open('', '_blank');
    const styles = document.querySelectorAll('link[rel="stylesheet"], style');
    
    // Build head with existing styles
    let head = '<meta charset="utf-8">\n<title>Export Data Barang Masuk</title>\n';
    styles.forEach(s => { head += s.outerHTML + '\n'; });
    
    w.document.write(`<!doctype html><html><head>${head}<style>body{padding:20px} table{width:100%!important} .btn-group{display:none!important}</style></head><body>`);
    
    // Add header title with filter info
    const urlParams = new URLSearchParams(window.location.search);
    const bulan = urlParams.get('bulan');
    const tahun = urlParams.get('tahun');
    
    let headerTitle = 'Data Barang Masuk';
    if (bulan || tahun) {
        const bulanNama = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const filterInfo = [];
        if (bulan) filterInfo.push(bulanNama[parseInt(bulan)]);
        if (tahun) filterInfo.push(tahun);
        if (filterInfo.length > 0) {
            headerTitle += ' - ' + filterInfo.join(' ');
        }
    }
    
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

</script>

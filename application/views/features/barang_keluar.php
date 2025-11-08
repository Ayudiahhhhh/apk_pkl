<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-box-open text-primary mr-2"></i>Manajemen Barang Keluar
        </h1>
        <div class="d-none d-sm-inline-block">
            <small class="text-muted">
                <i class="fas fa-calendar-alt mr-1"></i>
                Menampilkan data: <?php 
                $bulanNama = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                $bulanText = isset($selected_bulan) && $selected_bulan ? $bulanNama[(int)$selected_bulan] : 'Semua Bulan';
                $tahunText = isset($selected_tahun) && $selected_tahun ? (int)$selected_tahun : 'Semua Tahun';
                echo $bulanText . ' ' . $tahunText; 
                ?>
            </small>
        </div>
    </div>

    <div class="card shadow mb-4 border-left-primary">
        <div class="card-header py-3 bg-gradient-primary d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-table mr-2"></i>Data Barang Keluar
            </h6>
            <button type="button" class="btn btn-light btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambahKeluar">
                 <i class="fas fa-user-plus mr-1"></i> Tambah Barang Keluar 
            </button>
        </div>

        <div class="card-body">
            <?php if ($this->session->flashdata('message')): ?>
                <div class="alert alert-success alert-dismissible fade show border-left-success" role="alert">
                    <i class="fas fa-check-circle mr-2"></i><?= $this->session->flashdata('message'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-left-danger" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i><?= $this->session->flashdata('error'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <!-- Main Content - Table -->
                <div class="col-lg-9">

                    <!-- Filter Section -->
            <div class="card mb-3 border-left-info">
                <div class="card-body py-3">
                    <form method="get" action="<?= site_url('keluar'); ?>">
                        <div class="row align-items-end">
                            <div class="col-md-3 col-sm-6 mb-2">
                                <label class="form-label text-dark font-weight-bold">
                                    <i class="fas fa-calendar mr-1 text-info"></i>Bulan
                                </label>
                                <select name="bulan" class="form-control form-control-sm">
                                    <option value="" <?= (!isset($selected_bulan) || $selected_bulan === null || $selected_bulan === '' ? 'selected' : ''); ?>>Semua Bulan</option>
                                    <?php
                                    $bulanList = [
                                        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                                        7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
                                    ];
                                    $sb = isset($selected_bulan) ? (int)$selected_bulan : null;
                                    foreach ($bulanList as $num=>$name): ?>
                                        <option value="<?= $num; ?>" <?= ($sb === $num ? 'selected' : ''); ?>><?= $name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-2">
                                <label class="form-label text-dark font-weight-bold">
                                    <i class="fas fa-calendar-alt mr-1 text-info"></i>Tahun
                                </label>
                                <select name="tahun" class="form-control form-control-sm">
                                    <option value="" <?= (!isset($selected_tahun) || $selected_tahun === null || $selected_tahun === '' ? 'selected' : ''); ?>>Semua Tahun</option>
                                    <?php
                                    $st = isset($selected_tahun) ? (int)$selected_tahun : null;
                                    $yearNow = (int)date('Y');
                                    for ($y = $yearNow; $y >= $yearNow - 10; $y--): ?>
                                        <option value="<?= $y; ?>" <?= ($st === $y ? 'selected' : ''); ?>><?= $y; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-6 col-sm-12 mb-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="btn-group" role="group">
                                            <button type="submit" class="btn btn-info btn-sm">
                                                <i class="fas fa-filter mr-1"></i>Terapkan Filter
                                            </button>
                                            <a href="<?= site_url('keluar'); ?>" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-undo mr-1"></i>Reset
                                            </a>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Total data: <span class="font-weight-bold text-primary"><?= count($list); ?></span> record
                                        </small>
                                    </div>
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
                                <input type="text" id="searchKeluar" class="form-control" placeholder="Cari nama barang, toko, atau keterangan...">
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
                <table id="tableKeluar" class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="text-center" width="5%">
                                <i class=""></i> No
                            </th>
                            <th scope="col" width="20%">
                                <i class="fas fa-box"></i> Barang
                            </th>
                            <th scope="col" class="text-center" width="10%">
                                <i class="fas fa-sort-numeric-down"></i> Jumlah
                            </th>
                            <th scope="col" class="text-center" width="15%">
                                <i class="fas fa-clock"></i> Tanggal
                            </th>
                            <th scope="col" class="text-center" width="12%">
                                <i class="fas fa-user"></i> User
                            </th>
                            <th scope="col" class="text-center" width="15%">
                                <i class="fas fa-store"></i> Toko
                            </th>
                            <th scope="col" width="23%">
                                <i class="fas fa-sticky-note"></i> Keterangan
                            </th>
                            <th scope="col" class="text-center" width="15%">
                                <i class="fas fa-cogs"></i> Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody id="keluarTableBody">
                        <?php if (!empty($list)): ?>
                            <?php $no = 1; foreach ($list as $r): ?>
                                <tr class="keluar-row hover-shadow" data-barang="<?= htmlspecialchars($r->nama_barang, ENT_QUOTES, 'UTF-8'); ?>" data-toko="<?= htmlspecialchars($r->nama_toko ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-keterangan="<?= htmlspecialchars($r->keterangan ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    <td class="text-center font-weight-bold text-primary row-number"><?= $no++; ?></td>
                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                           
                                            <span class="font-weight-bold"><?= htmlspecialchars($r->nama_barang, ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-success badge-pill px-3 py-2">
                                            <?= (int)$r->jumlah_keluar; ?> pcs
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar-day mr-1"></i>
                                            <?= htmlspecialchars(date('d/m/Y', strtotime($r->tanggal_keluar)), ENT_QUOTES, 'UTF-8'); ?>
                                        </small><br>
                                        <small class="text-info">
                                            <i class="fas fa-clock mr-1"></i>
                                            <?= htmlspecialchars(date('H:i', strtotime($r->tanggal_keluar)), ENT_QUOTES, 'UTF-8'); ?>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="user-info">
                                            <small class="font-weight-bold"><?= htmlspecialchars($r->username ?? '-', ENT_QUOTES, 'UTF-8'); ?></small>
                                        </div>
                                    </td>
                                    <td class="text-left">
                                        <span class="font-weight-bold text-dark"><?= htmlspecialchars($r->nama_toko ?? '-', ENT_QUOTES, 'UTF-8'); ?></span>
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
                                            <button class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalViewKeluar<?= (int)$r->keluar_id; ?>" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning" data-toggle="modal" data-target="#modalEditKeluar<?= (int)$r->keluar_id; ?>" title="Edit Data">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#modalHapusKeluar<?= (int)$r->keluar_id; ?>" title="Hapus Data">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal View / Detail -->
                                <div class="modal fade" id="modalViewKeluar<?= (int)$r->keluar_id; ?>" tabindex="-1" aria-labelledby="labelViewKeluar<?= (int)$r->keluar_id; ?>" aria-hidden="true">
                                  <div class="modal-dialog modal-lg">
                                    <div class="modal-content border-0 shadow">
                                      <div class="modal-header bg-gradient-info text-white">
                                        <h5 class="modal-title font-weight-bold" id="labelViewKeluar<?= (int)$r->keluar_id; ?>">
                                            <i class="fas fa-info-circle mr-2"></i>Detail Barang Keluar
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
                                                    <div class="d-flex align-items-center mt-1">
                                                        <div class="icon-circle bg-primary text-white mr-2">
                                                            <i class="fas fa-box"></i>
                                                        </div>
                                                        <span class="font-weight-bold"><?= htmlspecialchars($r->nama_barang, ENT_QUOTES, 'UTF-8'); ?></span>
                                                    </div>
                                                </div>
                                                <div class="info-item mb-3">
                                                    <label class="text-muted small font-weight-bold">JUMLAH KELUAR</label>
                                                    <div class="mt-1">
                                                        <span class="badge badge-success badge-pill px-3 py-2 font-size-sm">
                                                            <i class="fas fa-sort-numeric-down mr-1"></i><?= (int)$r->jumlah_keluar; ?> pcs
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="info-item mb-3">
                                                    <label class="text-muted small font-weight-bold">TANGGAL & WAKTU</label>
                                                    <div class="mt-1">
                                                        <div class="text-dark">
                                                            <i class="fas fa-calendar-day text-primary mr-1"></i>
                                                            <?= htmlspecialchars(date('d F Y', strtotime($r->tanggal_keluar)), ENT_QUOTES, 'UTF-8'); ?>
                                                        </div>
                                                        <div class="text-info small">
                                                            <i class="fas fa-clock mr-1"></i>
                                                            <?= htmlspecialchars(date('H:i:s', strtotime($r->tanggal_keluar)), ENT_QUOTES, 'UTF-8'); ?> WIB
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="info-item mb-3">
                                                    <label class="text-muted small font-weight-bold">TOKO</label>
                                                    <div class="mt-1">
                                                        <i class="fas fa-store text-secondary mr-1"></i>
                                                        <span class="font-weight-bold text-dark"><?= htmlspecialchars($r->nama_toko ?? '-', ENT_QUOTES, 'UTF-8'); ?></span>
                                                    </div>
                                                </div>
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
                                                            <div class="bg-light p-2 rounded border-left border-primary">
                                                                <i class="fas fa-sticky-note text-warning mr-1"></i>
                                                                <?= htmlspecialchars($r->keterangan, ENT_QUOTES, 'UTF-8'); ?>
                                                            </div>
                                                        <?php else: ?>
                                                            <span class="text-muted font-italic">Tidak ada keterangan</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                            <i class="fas fa-times mr-1"></i>Tutup
                                        </button>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEditKeluar<?= (int)$r->keluar_id; ?>" tabindex="-1" aria-labelledby="labelEditKeluar<?= (int)$r->keluar_id; ?>" aria-hidden="true">
                                  <div class="modal-dialog modal-lg">
                                    <div class="modal-content border-0 shadow">
                                      <div class="modal-header bg-gradient-warning text-white">
                                        <h5 class="modal-title font-weight-bold" id="labelEditKeluar<?= (int)$r->keluar_id; ?>">
                                            <i class="fas fa-edit mr-2"></i>Ubah Barang Keluar
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <form action="<?= site_url('keluar/update'); ?>" method="post">
                                          <input type="hidden" name="keluar_id" value="<?= (int)$r->keluar_id; ?>">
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
                                                                  <option value="<?= (int)$b->barang_id; ?>" <?= ((int)$b->barang_id === (int)$r->barang_id ? 'selected' : ''); ?>><?= htmlspecialchars($b->nama_barang, ENT_QUOTES, 'UTF-8'); ?></option>
                                                              <?php endforeach; endif; ?>
                                                          </select>
                                                      </div>
                                                      <div class="form-group">
                                                          <label class="form-label font-weight-bold text-dark">
                                                              <i class="fas fa-user text-info mr-1"></i>User
                                                          </label>
                                                          <?php 
                                                              $uid_sess   = (int)$this->session->userdata('user_id');
                                                              $uname_sess = $this->session->userdata('username');
                                                          ?>
                                                          <input type="text" class="form-control" value="<?= htmlspecialchars($uname_sess, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                                          <input type="hidden" name="user_id" value="<?= $uid_sess; ?>">
                                                      </div>
                                                      <div class="form-group">
                                                          <label class="form-label font-weight-bold text-dark">
                                                              <i class="fas fa-store text-secondary mr-1"></i>Toko (milik Anda)
                                                          </label>
                                                          <select name="toko_id" class="form-control">
                                                              <option value="">- Pilih Toko (opsional) -</option>
                                                              <?php if (!empty($tokos)): foreach ($tokos as $t): ?>
                                                                  <option value="<?= (int)$t->toko_id; ?>" <?= ((int)($r->toko_id ?? 0) === (int)$t->toko_id ? 'selected' : ''); ?>><?= htmlspecialchars($t->nama_toko, ENT_QUOTES, 'UTF-8'); ?></option>
                                                              <?php endforeach; endif; ?>
                                                          </select>
                                                      </div>
                                                      <div class="form-group">
                                                          <label class="form-label font-weight-bold text-dark">
                                                              <i class="fas fa-sort-numeric-down text-success mr-1"></i>Jumlah
                                                          </label>
                                                          <div class="input-group">
                                                              <input type="number" name="jumlah_keluar" class="form-control" min="1" value="<?= (int)$r->jumlah_keluar; ?>" required>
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
                                                          <?php $dt = date('Y-m-d\TH:i', strtotime($r->tanggal_keluar)); ?>
                                                          <input type="datetime-local" name="tanggal_keluar" class="form-control" value="<?= $dt; ?>">
                                                          <small class="text-muted">Format: DD/MM/YYYY HH:MM</small>
                                                      </div>
                                                      <div class="form-group">
                                                          <label class="form-label font-weight-bold text-dark">
                                                              <i class="fas fa-sticky-note text-secondary mr-1"></i>Keterangan
                                                          </label>
                                                          <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan (opsional)"><?= htmlspecialchars($r->keterangan ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="alert alert-warning">
                                                  <i class="fas fa-exclamation-triangle mr-2"></i>
                                                  <strong>Perhatian:</strong> Perubahan jumlah atau barang akan mempengaruhi stok barang.
                                              </div>
                                          </div>
                                          <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                <i class="fas fa-times mr-1"></i>Batal
                                            </button>
                                            <button type="submit" class="btn btn-warning text-white">
                                                <i class="fas fa-save mr-1"></i>Simpan Perubahan
                                            </button>
                                          </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>

                                <!-- Modal Hapus -->
                                <div class="modal fade" id="modalHapusKeluar<?= (int)$r->keluar_id; ?>" tabindex="-1" aria-labelledby="labelHapusKeluar<?= (int)$r->keluar_id; ?>" aria-hidden="true">
                                  <div class="modal-dialog">
                                    <div class="modal-content border-0 shadow">
                                      <div class="modal-header bg-gradient-danger text-white">
                                        <h5 class="modal-title font-weight-bold" id="labelHapusKeluar<?= (int)$r->keluar_id; ?>">
                                            <i class="fas fa-exclamation-triangle mr-2"></i>Konfirmasi Hapus
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <form action="<?= site_url('keluar/delete/' . (int)$r->keluar_id); ?>" method="post">
                                          <div class="modal-body text-center py-4">
                                              <div class="mb-3">
                                                  <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                                              </div>
                                              <h5 class="text-dark mb-3">Yakin ingin menghapus data ini?</h5>
                                              <div class="alert alert-light border">
                                                  <div class="row text-left">
                                                      <div class="col-4 font-weight-bold text-muted">Barang:</div>
                                                      <div class="col-8"><?= htmlspecialchars($r->nama_barang, ENT_QUOTES, 'UTF-8'); ?></div>
                                                      <div class="col-4 font-weight-bold text-muted">Jumlah:</div>
                                                      <div class="col-8"><?= (int)$r->jumlah_keluar; ?> pcs</div>
                                                      <div class="col-4 font-weight-bold text-muted">Tanggal:</div>
                                                      <div class="col-8"><?= date('d/m/Y H:i', strtotime($r->tanggal_keluar)); ?></div>
                                                  </div>
                                              </div>
                                              <div class="alert alert-warning">
                                                  <i class="fas fa-info-circle mr-2"></i>
                                                  <strong>Perhatian:</strong> Stok barang akan dikembalikan setelah data dihapus.
                                              </div>
                                          </div>
                                          <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                <i class="fas fa-times mr-1"></i>Batal
                                            </button>
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fas fa-trash mr-1"></i>Ya, Hapus Data
                                            </button>
                                          </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>
                            <?php endforeach; else: ?>
                            <tr id="noDataRow">
                                <td colspan="8" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum Ada Data</h5>
                                        <p class="text-muted">Tidak ada data barang keluar untuk periode yang dipilih</p>
                                        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahKeluar">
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
                                <i class="fas fa-box-open fa-3x text-primary mb-2"></i>
                                <h5 class="font-weight-bold text-gray-800">Total Data</h5>
                                <h2 class="text-primary mb-0">
                                    <span id="totalKeluar"><?= count($list); ?></span>
                                </h2>
                                <small class="text-muted">Barang Keluar</small>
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
                                    <strong>Tambah:</strong> Klik tombol "Tambah Barang Keluar"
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
<div class="modal fade" id="modalTambahKeluar" tabindex="-1" aria-labelledby="labelTambahKeluar" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-gradient-primary text-white">
        <h5 class="modal-title font-weight-bold" id="labelTambahKeluar">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Barang Keluar
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?= site_url('keluar/create'); ?>" method="post">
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
                              <i class="fas fa-user text-info mr-1"></i>User
                          </label>
                          <?php 
                              $uid_sess   = (int)$this->session->userdata('user_id');
                              $uname_sess = $this->session->userdata('username');
                          ?>
                          <input type="text" class="form-control" value="<?= htmlspecialchars($uname_sess, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                          <input type="hidden" name="user_id" value="<?= $uid_sess; ?>">
                      </div>
                      <div class="form-group">
                          <label class="form-label font-weight-bold text-dark">
                              <i class="fas fa-store text-secondary mr-1"></i>Toko
                          </label>
                          <select name="toko_id" class="form-control">
                              <option value="">- Pilih Toko (opsional) -</option>
                              <?php if (!empty($tokos)): foreach ($tokos as $t): ?>
                                  <option value="<?= (int)$t->toko_id; ?>"><?= htmlspecialchars($t->nama_toko, ENT_QUOTES, 'UTF-8'); ?></option>
                              <?php endforeach; endif; ?>
                          </select>
                      </div>
                      <div class="form-group">
                          <label class="form-label font-weight-bold text-dark">
                              <i class="fas fa-sort-numeric-down text-success mr-1"></i>Jumlah
                          </label>
                          <div class="input-group">
                              <input type="number" name="jumlah_keluar" class="form-control" min="1" placeholder="Masukkan jumlah" required>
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
                          <input type="datetime-local" name="tanggal_keluar" class="form-control">
                          <small class="text-muted">
                              <i class="fas fa-info-circle mr-1"></i>
                              Biarkan kosong untuk menggunakan waktu saat ini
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
              <div class="alert alert-info">
                  <i class="fas fa-lightbulb mr-2"></i>
                  <strong>Tips:</strong> Pastikan stok barang mencukupi sebelum menambahkan data keluar.
              </div>
          </div>
          <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                <i class="fas fa-times mr-1"></i>Batal
            </button>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i>Simpan Data
            </button>
          </div>
      </form>
    </div>
  </div>
</div>

<style>
/* Custom CSS for Professional Barang Keluar View */
.icon-circle {
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
}

.hover-shadow:hover {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
    transform: translateY(-1px);
    transition: all 0.15s ease-in-out;
}

.empty-state {
    padding: 2rem;
}

.info-item label {
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.75rem;
}

.user-info .icon-circle {
    width: 1.5rem;
    height: 1.5rem;
    font-size: 0.75rem;
    margin: 0 auto;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.bg-gradient-primary {
    background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
}

.bg-gradient-info {
    background: linear-gradient(180deg, #36b9cc 10%, #258391 100%);
}

.bg-gradient-warning {
    background: linear-gradient(180deg, #f6c23e 10%, #dda20a 100%);
}

.bg-gradient-danger {
    background: linear-gradient(180deg, #e74a3b 10%, #be2617 100%);
}

.table .thead-dark th {
    background-color: #5a5c69;
    border-color: #5a5c69;
    color: #fff;
}

.btn-outline-info:hover,
.btn-outline-warning:hover,
.btn-outline-danger:hover {
    transform: translateY(-1px);
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.modal-content {
    border-radius: 0.5rem;
}

.modal-header {
    border-top-left-radius: 0.5rem;
    border-top-right-radius: 0.5rem;
}

.alert {
    border-radius: 0.5rem;
}

.form-control:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}

.badge-pill {
    font-size: 0.875rem;
}

.pagination .page-item.active .page-link {
    background-color: #4e73df;
    border-color: #4e73df;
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
    
    .modal-dialog {
        margin: 0.5rem;
    }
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
    allRows = Array.from(document.querySelectorAll('.keluar-row'));
    filteredRows = [...allRows];
    
    // Setup event listeners
    const searchInput = document.getElementById('searchKeluar');
    const entriesSelect = document.getElementById('entriesPerPage');
    
    if (searchInput) searchInput.addEventListener('input', handleSearch);
    if (entriesSelect) entriesSelect.addEventListener('change', handleEntriesChange);
    
    document.getElementById('btnExportCsv').addEventListener('click', exportKeluarExcel);
    document.getElementById('btnExportPdf').addEventListener('click', exportKeluarPdf);
    
    // Initial render
    renderTable();
});

function handleSearch(e) {
    const searchTerm = e.target.value.toLowerCase();
    filteredRows = allRows.filter(row => {
        const barang = row.dataset.barang.toLowerCase();
        const toko = row.dataset.toko.toLowerCase();
        const keterangan = row.dataset.keterangan.toLowerCase();
        return barang.includes(searchTerm) || toko.includes(searchTerm) || keterangan.includes(searchTerm);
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
    const tbody = document.getElementById('keluarTableBody');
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
    document.querySelectorAll('#totalKeluar').forEach(el => el.textContent = filteredRows.length);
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

// Export table to CSV (Excel-friendly)
function tableToCSV(tableId) {
  const table = document.getElementById(tableId);
  if (!table) return '';
  const rows = Array.from(table.querySelectorAll('tr'));
  const csv = [];
  rows.forEach(tr => {
    const cells = Array.from(tr.querySelectorAll('th,td'))
      .map(td => {
        // Remove inner HTML, keep text
        let text = (td.innerText || '').trim();
        // Escape quotes by doubling
        text = '"' + text.replace(/"/g, '""') + '"';
        return text;
      });
    if (cells.length) csv.push(cells.join(','));
  });
  return csv.join('\n');
}

function exportKeluarExcel() {
    const table = document.getElementById('tableKeluar');
    const rows = Array.from(table.querySelectorAll('tr')).filter(tr => tr.style.display !== 'none');
    const csv = rows.map(tr => {
        return Array.from(tr.querySelectorAll('th,td'))
            .filter((td, idx) => idx < 7) // Exclude action column
            .map(td => '"' + (td.innerText || '').trim().replace(/"/g, '""') + '"')
            .join(',');
    }).join('\n');
    
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    const now = new Date();
    a.download = `barang_keluar_${now.getFullYear()}-${(now.getMonth()+1).toString().padStart(2,'0')}-${now.getDate().toString().padStart(2,'0')}.csv`;
    a.click();
    URL.revokeObjectURL(url);
}

function exportKeluarPdf() {
    const table = document.getElementById('tableKeluar');
    const w = window.open('', '_blank');
    const styles = document.querySelectorAll('link[rel="stylesheet"], style');
    let head = '<meta charset="utf-8"><title>Export Barang Keluar</title>';
    styles.forEach(s => { head += s.outerHTML; });
    
    w.document.write(`<!doctype html><html><head>${head}<style>body{padding:20px} table{width:100%!important} .btn-group{display:none!important}</style></head><body>`);
    w.document.write(`<h2 style="text-align:center">Data Barang Keluar</h2>`);
    w.document.write(`<p style="text-align:center">Tanggal: ${new Date().toLocaleDateString('id-ID')}</p>`);
    
    const tableClone = table.cloneNode(true);
    tableClone.querySelectorAll('tr').forEach(tr => {
        if (tr.style.display === 'none') tr.remove();
        const cells = tr.querySelectorAll('th, td');
        if (cells.length > 7) cells[7].remove(); // Remove action column
    });
    
    w.document.write(tableClone.outerHTML);
    w.document.write('</body></html>');
    w.document.close();
    setTimeout(() => { w.print(); w.close(); }, 500);
}
</script>

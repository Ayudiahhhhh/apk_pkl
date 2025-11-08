<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-circle text-primary mr-2"></i> Profil Saya
        </h1>
    </div>

    <!-- Alerts -->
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

    <div class="row">
        <!-- Profile Photo Card -->
        <div class="col-lg-4">
            <div class="card shadow mb-4 border-left-info">
                <div class="card-header py-3 bg-gradient-info">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-camera mr-2"></i>Foto Profil
                    </h6>
                </div>
                <div class="card-body text-center">
                    <?php 
                    $foto_url = base_url('assets/img/undraw_profile.svg'); // default
                    if (!empty($user->foto) && file_exists(FCPATH . $user->foto)) {
                        $foto_url = base_url($user->foto);
                    }
                    ?>
                    <div class="mb-3">
                        <img id="profilePreview" src="<?= $foto_url; ?>" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;" alt="Profile Photo">
                    </div>
                    <p class="text-muted small">
                        <i class="fas fa-info-circle mr-1"></i>
                        Format: JPG, JPEG, PNG, GIF<br>
                        Maksimal: 2MB
                    </p>
                </div>
            </div>
        </div>

        <!-- Profile Form Card -->
        <div class="col-lg-8">
            <div class="card shadow mb-4 border-left-primary">
                <div class="card-header py-3 bg-gradient-primary">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-edit mr-2"></i>Ubah Data Profil
                    </h6>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('profile/update'); ?>" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fas fa-user mr-1 text-primary"></i>Username
                                    </label>
                                    <input type="text" name="username" class="form-control form-control-lg" value="<?= htmlspecialchars($user->username ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fas fa-id-card mr-1 text-success"></i>Nama Lengkap
                                    </label>
                                    <input type="text" name="nama_lengkap" class="form-control form-control-lg" value="<?= htmlspecialchars($user->nama_lengkap ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fas fa-lock mr-1 text-warning"></i>Password Baru (opsional)
                                    </label>
                                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Kosongkan jika tidak diubah">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle mr-1"></i>Biarkan kosong jika tidak ingin mengubah password.
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fas fa-shield-alt mr-1 text-info"></i>Level
                                    </label>
                                    <input type="text" class="form-control form-control-lg" value="<?= htmlspecialchars(ucfirst(str_replace('_', ' ', $user->level ?? '')), ENT_QUOTES, 'UTF-8'); ?>" disabled>
                                    <small class="text-muted">
                                        <i class="fas fa-lock mr-1"></i>Level tidak dapat diubah dari halaman ini.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fas fa-camera mr-1 text-info"></i>Foto Profil
                            </label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/*" onchange="previewImage(this)">
                                <label class="custom-file-label" for="foto">Pilih foto...</label>
                            </div>
                        </div>

                        <hr class="my-4">
                        
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="fas fa-save mr-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profilePreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
        
        // Update label
        var fileName = input.files[0].name;
        var label = input.nextElementSibling;
        label.innerHTML = fileName;
    }
}
</script>

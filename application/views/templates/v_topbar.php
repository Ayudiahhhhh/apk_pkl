

        
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form> -->

                    <!-- Date and Time Info -->
                    <div class="d-none d-sm-inline-block mr-3">
                        <div class="text-center">
                            
                            <span class="text-gray-800 font-weight-bold" style="font-size: 0.85rem;" id="currentDate">
                                <?php 
                                setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian');
                                $hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
                                $bulan = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
                                $tanggal = date('j');
                                $bulan_idx = date('n');
                                $tahun = date('Y');
                                $hari_idx = date('w');
                                echo $hari[$hari_idx] . ', ' . $tanggal . ' ' . $bulan[$bulan_idx] . ' ' . $tahun;
                                ?>
                            </span>
                        </div>
                    </div>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <?php 
                        $username = $this->session->userdata('username'); 
                        $level = $this->session->userdata('level');
                        $user_id = $this->session->userdata('user_id');
                        
                        // Get user photo
                        $foto_url = base_url('assets/img/undraw_profile.svg'); // default
                        if ($user_id) {
                            $user = $this->db->where('user_id', (int)$user_id)->get('users')->row();
                            if ($user && !empty($user->foto) && file_exists(FCPATH . $user->foto)) {
                                $foto_url = base_url($user->foto);
                            }
                        }
                        ?>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?= htmlspecialchars($username ?: 'Guest', ENT_QUOTES, 'UTF-8'); ?>
                                    <?php if ($level): ?>
                                        <small class="text-muted">(<?= htmlspecialchars($level, ENT_QUOTES, 'UTF-8'); ?>)</small>
                                    <?php endif; ?>
                                </span>
                                <img class="img-profile rounded-circle" style="width: 40px; height: 40px; object-fit: cover;"
                                    src="<?= $foto_url; ?>">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="<?= site_url('profile'); ?>">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->
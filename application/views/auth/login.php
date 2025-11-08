    <!-- Begin Page Content -->
<div class="video-bg">
    <video id="bgVideo" class="video-bg__content" autoplay muted loop playsinline preload="auto">
        <source src="<?= base_url('assets/videos/login-bg.mp4'); ?>" type="video/mp4">
    </video>
    <div class="video-bg__overlay"></div>
    <button type="button" id="unmuteBtn" class="unmute-btn" aria-label="Aktifkan/Nonaktifkan suara">
        <i class="fas fa-volume-mute"></i>
    </button>
</div>

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row justify-content-center w-100">
        <div class="col-sm-10 col-md-6 col-lg-5">
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i><?= $this->session->flashdata('error'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
                <div class="card-content">
                <div class="card-header bg-gradient-primary text-white text-center py-4">
                    <h4 class="mb-0 font-weight-bold">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login Sistem
                    </h4>
                    <p class="mb-0 mt-2 text-light">Selamat datang! Silakan masuk ke akun Anda</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('login'); ?>" method="post">
                        <div class="form-group mb-4">
                            <label for="username" class="form-label font-weight-bold text-dark">
                                <i class="fas fa-user text-primary mr-2"></i>Username
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0">
                                        <i class="fas fa-user text-muted"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control border-left-0 pl-0" id="username" name="username" placeholder="Masukkan username" required autofocus>
                            </div>
                        </div>
                        <div class="form-group mb-4">
                            <label for="password" class="form-label font-weight-bold text-dark">
                                <i class="fas fa-lock text-primary mr-2"></i>Password
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                </div>
                                <input type="password" class="form-control border-left-0 pl-0" id="password" name="password" placeholder="Masukkan password" required>
                            </div>
                        </div>
                        <div class="form-group mb-4">
                            <label for="captcha" class="form-label font-weight-bold text-dark">
                                <i class="fas fa-shield-alt text-primary mr-2"></i>Captcha
                            </label>
                            <div class="d-flex align-items-center mb-2">
                                <canvas id="captchaCanvas" width="180" height="50" class="border rounded" style="background: #f8f9fa; cursor: pointer;"></canvas>
                                <button type="button" id="refreshCaptcha" class="btn btn-sm btn-outline-primary ml-2" title="Refresh Captcha">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0">
                                        <i class="fas fa-shield-alt text-muted"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control border-left-0 pl-0" id="captcha" name="captcha" placeholder="Masukkan kode captcha" required autocomplete="off">
                            </div>
                            <small id="captchaError" class="text-danger" style="display: none;"></small>
                        </div>
                        <div id="loginBtnWrapper" style="position: relative; width: 100%;">
                            <button type="submit" id="loginBtn" class="btn btn-primary btn-lg font-weight-bold py-2 shadow" style="width: 100%;">
                                <i class="fas fa-sign-in-alt mr-2"></i>Masuk Sekarang
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-gradient-light text-center py-3">
                    <small class="text-muted d-inline-flex align-items-center">
                        <img src="<?= base_url('assets/img/logo-pt.png'); ?>" alt="Logo PT" class="brand-logo mr-2">
                        Sistem Manajemen Barang 
                    </small>
                </div>
                </div>
            </div>
        </div>
</div>

<style>
/* Custom styles for login page */
.brand-logo {
    height: 35px; /* kecil seperti icon */
    width: auto;
    display: inline-block;
    object-fit: contain;
}
.unmute-btn {
    position: fixed;
    right: 16px;
    bottom: 16px;
    z-index: 10;
    border: 0;
    border-radius: 999px;
    padding: 10px 12px;
    background: rgba(0,0,0,0.55);
    color: #fff;
    line-height: 1;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0,0,0,0.25);
}
.unmute-btn:hover { background: rgba(0,0,0,0.7); }
.unmute-btn i { font-size: 16px; }
.video-bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: -2;
}

.video-bg__content {
    position: absolute;
    top: 50%;
    left: 50%;
    min-width: 100%;
    min-height: 100%;
    width: auto;
    height: auto;
    transform: translate(-50%, -50%);
    object-fit: cover;
    filter: brightness(0.6);
}

.video-bg__overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, rgba(0,0,0,0.35) 0%, rgba(0,0,0,0.35) 100%);
    z-index: -1;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-light {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

.card {
    /* Kembali ke bentuk kotak */
    transform: scale(0.96);
    transition: transform 0.6s ease-in-out;
    transform-origin: var(--spin-origin, 50% 90%); /* default poros putar: dekat footer (bawah-tengah) */
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    overflow: visible; /* Changed from hidden to visible agar tombol bisa keluar */
    will-change: transform;
}

.card:hover {
    transform: translateY(-3px) scale(0.98);
}

/* Konten diskalakan agar seluruh form muat di dalam lingkaran */
.card-content {
    transition: transform 0.4s ease-in-out;
    transform-origin: center center;
    transform: scale(1);
    overflow: visible; /* Pastikan konten juga tidak di-clip */
}

.card-body {
    overflow: visible !important; /* Override Bootstrap overflow */
}

/* Spin sekali saat fokus input (lebih lambat & halus) */
@keyframes card-rotate-once {
  0%   { transform: scale(0.96) rotate(0deg); }
  50%  { transform: scale(1.02) rotate(180deg); }
  100% { transform: scale(0.96) rotate(360deg); }
}
.card.spin-once {
  animation: card-rotate-once 1.3s ease-in-out both;
}

/* Kurangi gerak untuk pengguna prefers-reduced-motion */
@media (prefers-reduced-motion: reduce) {
  .card { transition: none; }
  .card.spin-once { animation: none; }
}

/* Pada layar kecil, percepat sedikit agar terasa responsif */
@media (max-width: 576px) {
  .card.spin-once { animation-duration: 1s; }
}

.input-group-text {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

/* Captcha styles */
#captchaCanvas {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: transform 0.2s ease;
}

#captchaCanvas:hover {
    transform: scale(1.05);
}

#refreshCaptcha {
    transition: transform 0.3s ease;
}

#refreshCaptcha:hover {
    transform: rotate(180deg);
}

/* Login button escape animation */
#loginBtn.escaping, #escapedLoginBtn {
    position: fixed !important;
    transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    z-index: 999999 !important;
    width: auto !important;
    min-width: 200px;
    box-shadow: 0 8px 32px rgba(102, 126, 234, 0.8), 0 0 0 3px rgba(255, 255, 255, 0.9) !important;
    animation: pulse-glow 1.5s ease-in-out infinite;
    transform: scale(1.05);
    cursor: not-allowed !important;
}

#loginBtn.escaping:hover, #escapedLoginBtn:hover {
    transform: scale(1.05) !important;
    cursor: not-allowed !important;
}

/* Form inputs escape animation */
.form-group.escaping {
    position: fixed !important;
    transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    z-index: 999998 !important;
    width: auto !important;
    min-width: 300px;
    box-shadow: 0 6px 24px rgba(118, 75, 162, 0.7), 0 0 0 2px rgba(255, 255, 255, 0.8) !important;
    animation: pulse-glow-form 1.5s ease-in-out infinite;
    transform: scale(1.02);
    background: rgba(255, 255, 255, 0.95);
    border-radius: 8px;
    padding: 15px;
}

@keyframes pulse-glow-form {
    0%, 100% {
        box-shadow: 0 6px 24px rgba(118, 75, 162, 0.7), 0 0 0 2px rgba(255, 255, 255, 0.8), 0 0 15px rgba(118, 75, 162, 0.5);
    }
    50% {
        box-shadow: 0 6px 24px rgba(118, 75, 162, 0.9), 0 0 0 2px rgba(255, 255, 255, 1), 0 0 30px rgba(118, 75, 162, 0.8);
    }
}

@keyframes pulse-glow {
    0%, 100% {
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.8), 0 0 0 3px rgba(255, 255, 255, 0.9), 0 0 20px rgba(102, 126, 234, 0.6);
    }
    50% {
        box-shadow: 0 8px 32px rgba(102, 126, 234, 1), 0 0 0 3px rgba(255, 255, 255, 1), 0 0 40px rgba(102, 126, 234, 0.9);
    }
}

#loginBtnWrapper {
    overflow: visible !important;
}

</style>

<script>
// Toggle suara video background sesuai kebijakan autoplay browser (mulai muted, aktifkan via klik)
(function(){
  var v = document.getElementById('bgVideo');
  var btn = document.getElementById('unmuteBtn');
  if (!v || !btn) return;

  function updateIcon() {
    if (v.muted || v.volume === 0) {
      btn.innerHTML = '<i class="fas fa-volume-mute"></i>';
      btn.setAttribute('aria-label', 'Aktifkan suara');
    } else {
      btn.innerHTML = '<i class="fas fa-volume-up"></i>';
      btn.setAttribute('aria-label', 'Nonaktifkan suara');
    }
  }

  updateIcon();

  // Pastikan autoplay bekerja: set muted & playsinline lalu coba play saat halaman siap
  function ensureAutoplay() {
    try {
      v.muted = true; // wajib untuk autoplay
      v.defaultMuted = true;
      v.playsInline = true;
      v.setAttribute('playsinline', '');
      v.loop = true; // pastikan berputar terus
      v.playbackRate = 0.7; // perlambat video
      var p = v.play();
      if (p && typeof p.then === 'function') {
        p.catch(function(){ /* autoplay tetap bisa gagal, tidak apa */ });
      }
    } catch(e) { /* ignore */ }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', ensureAutoplay);
  } else {
    ensureAutoplay();
  }

  btn.addEventListener('click', function(){
    // Toggle mute
    if (v.muted || v.volume === 0) {
      v.muted = false;
      try { v.volume = 0.6; } catch(e) {}
      var p = v.play();
      if (p && typeof p.then === 'function') {
        p.then(updateIcon).catch(function(){ /* ignore */ });
      } else {
        updateIcon();
      }
    } else {
      v.muted = true;
      updateIcon();
    }
  });


  // Error handling sederhana: jika sumber video gagal dimuat, sembunyikan tombol suara
  v.addEventListener('error', function(){
    try { btn.style.display = 'none'; } catch(e) {}
  });

  // Auto-unmute pada interaksi pertama user (klik/sentuh/keyboard)
  var interacted = false;
  function firstInteractHandler(){
    if (interacted) return;
    interacted = true;
    try {
      v.muted = false;
      v.removeAttribute('muted');
      try { v.volume = 0.7; } catch(e) {}
      var p = v.play();
      if (p && typeof p.then === 'function') {
        p.then(updateIcon).catch(function(){
          // Jika tetap gagal, aktifkan controls sementara agar user bisa play manual
          try { v.controls = true; } catch(e) {}
          updateIcon();
        });
      } else {
        updateIcon();
      }
    } catch(e) { /* ignore */ }
    // Lepas listener setelah percobaan pertama
    ['click','touchstart','keydown'].forEach(function(ev){
      document.removeEventListener(ev, firstInteractHandler, { passive: true });
    });
  }
  ['click','touchstart','keydown'].forEach(function(ev){
    document.addEventListener(ev, firstInteractHandler, { passive: true });
  });

  // Jika tab kembali aktif, pastikan video tetap berjalan dan kecepatan tetap lambat
  document.addEventListener('visibilitychange', function(){
    if (!document.hidden) {
      try { v.playbackRate = 0.6; } catch(e) {}
      var p = v.play();
      if (p && typeof p.then === 'function') { p.catch(function(){}); }
    }
  });

  // Efek: saat fokus/click username, card berputar sekali (spin-once). Password tidak memicu spin.
  try {
    var username = document.getElementById('username');
    var cardEl = null;
    if (username) { cardEl = username.closest('.card'); }
    function triggerSpin() {
      if (!cardEl) return;
      // Tetapkan poros putar di posisi logo footer (brand-logo)
      try {
        var logo = cardEl.querySelector('.brand-logo');
        if (logo) {
          var cardBox = cardEl.getBoundingClientRect();
          var logoBox = logo.getBoundingClientRect();
          var originX = ((logoBox.left + logoBox.width / 2) - cardBox.left) / cardBox.width * 100;
          var originY = ((logoBox.top + logoBox.height / 2) - cardBox.top) / cardBox.height * 100;
          cardEl.style.setProperty('--spin-origin', originX.toFixed(2) + '% ' + originY.toFixed(2) + '%');
        } else {
          // fallback: bawah-tengah
          cardEl.style.setProperty('--spin-origin', '50% 90%');
        }
      } catch(e) { /* ignore */ }
      cardEl.classList.add('spin-once');
      // Hapus kelas setelah animasi selesai agar siap dipakai lagi
      cardEl.addEventListener('animationend', function onEnd(){
        cardEl.classList.remove('spin-once');
        cardEl.removeEventListener('animationend', onEnd);
      });
    }
    if (username) {
      username.addEventListener('focus', triggerSpin);
      username.addEventListener('click', triggerSpin);
    }
  } catch(e) { /* ignore */ }

  // ====== CAPTCHA FUNCTIONALITY ======
  var captchaCode = '';
  var canvas = document.getElementById('captchaCanvas');
  var ctx = canvas ? canvas.getContext('2d') : null;
  var captchaInput = document.getElementById('captcha');
  var loginBtn = document.getElementById('loginBtn');
  var loginForm = loginBtn ? loginBtn.closest('form') : null;
  var captchaError = document.getElementById('captchaError');
  var usernameField = document.getElementById('username');
  var passwordField = document.getElementById('password');
  var usernameGroup = usernameField ? usernameField.closest('.form-group') : null;
  var passwordGroup = passwordField ? passwordField.closest('.form-group') : null;

  // Generate random captcha code (6 letters)
  function generateCaptcha() {
    var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
    captchaCode = '';
    for (var i = 0; i < 6; i++) {
      captchaCode += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    drawCaptcha();
  }

  // Draw captcha on canvas
  function drawCaptcha() {
    if (!ctx || !canvas) return;
    
    // Clear canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Background
    ctx.fillStyle = '#f8f9fa';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    
    // Add random lines for security
    for (var i = 0; i < 5; i++) {
      ctx.strokeStyle = 'rgba(102, 126, 234, 0.3)';
      ctx.lineWidth = 1;
      ctx.beginPath();
      ctx.moveTo(Math.random() * canvas.width, Math.random() * canvas.height);
      ctx.lineTo(Math.random() * canvas.width, Math.random() * canvas.height);
      ctx.stroke();
    }
    
    // Add random dots
    for (var i = 0; i < 30; i++) {
      ctx.fillStyle = 'rgba(118, 75, 162, 0.4)';
      ctx.beginPath();
      ctx.arc(Math.random() * canvas.width, Math.random() * canvas.height, 1, 0, 2 * Math.PI);
      ctx.fill();
    }
    
    // Draw captcha text
    ctx.font = 'bold 28px Arial';
    ctx.textBaseline = 'middle';
    
    var startX = 15;
    for (var i = 0; i < captchaCode.length; i++) {
      ctx.save();
      
      // Random rotation and position
      var angle = (Math.random() - 0.5) * 0.4;
      var x = startX + (i * 25);
      var y = 25 + (Math.random() - 0.5) * 5;
      
      ctx.translate(x, y);
      ctx.rotate(angle);
      
      // Random color
      var colors = ['#667eea', '#764ba2', '#5a6fd8', '#6a4190'];
      ctx.fillStyle = colors[Math.floor(Math.random() * colors.length)];
      
      ctx.fillText(captchaCode[i], 0, 0);
      ctx.restore();
    }
  }

  // Refresh captcha button
  var refreshBtn = document.getElementById('refreshCaptcha');
  if (refreshBtn) {
    refreshBtn.addEventListener('click', function() {
      generateCaptcha();
      if (captchaInput) captchaInput.value = '';
      if (captchaError) captchaError.style.display = 'none';
    });
  }

  // Canvas click to refresh
  if (canvas) {
    canvas.addEventListener('click', function() {
      generateCaptcha();
      if (captchaInput) captchaInput.value = '';
      if (captchaError) captchaError.style.display = 'none';
    });
  }

  // Function to escape form inputs
  function escapeFormInputs() {
    var formGroups = [usernameGroup, passwordGroup];
    
    formGroups.forEach(function(group, index) {
      if (!group) return;
      
      // Clone the form group
      var escapedGroup = group.cloneNode(true);
      escapedGroup.id = 'escapedGroup' + index;
      
      // Get viewport dimensions
      var viewportWidth = window.innerWidth;
      var viewportHeight = window.innerHeight;
      var groupWidth = 350;
      var groupHeight = 80;
      
      // Random position
      var margin = 30;
      var newX = margin + Math.random() * (viewportWidth - groupWidth - margin * 2);
      var newY = margin + Math.random() * (viewportHeight - groupHeight - margin * 2);
      
      // Setup escaped group
      escapedGroup.classList.add('escaping');
      escapedGroup.style.position = 'fixed';
      escapedGroup.style.left = newX + 'px';
      escapedGroup.style.top = newY + 'px';
      escapedGroup.style.zIndex = '999998';
      escapedGroup.style.width = groupWidth + 'px';
      
      // Hide original group
      group.style.opacity = '0';
      group.style.pointerEvents = 'none';
      
      // Add to body
      document.body.appendChild(escapedGroup);
      
      // Add hover escape behavior
      function escapeGroupAgain() {
        if (!captchaInput) return;
        var inputVal = captchaInput.value.trim();
        
        if (inputVal.toLowerCase() !== captchaCode.toLowerCase()) {
          // Calculate new position
          var newRandomX = margin + Math.random() * (viewportWidth - groupWidth - margin * 2);
          var newRandomY = margin + Math.random() * (viewportHeight - groupHeight - margin * 2);
          
          // Move to new position
          escapedGroup.style.left = newRandomX + 'px';
          escapedGroup.style.top = newRandomY + 'px';
          
          // Disable pointer events during animation
          escapedGroup.style.pointerEvents = 'none';
          setTimeout(function() {
            escapedGroup.style.pointerEvents = 'auto';
          }, 400);
        }
      }
      
      // Add event listeners
      escapedGroup.addEventListener('mouseenter', escapeGroupAgain);
      escapedGroup.addEventListener('mouseover', escapeGroupAgain);
      escapedGroup.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        escapeGroupAgain();
        return false;
      });
    });
  }

  // Check captcha on input change
  if (captchaInput) {
    captchaInput.addEventListener('input', function() {
      if (captchaError) captchaError.style.display = 'none';
      
      // Remove escaped button from body
      var escapedBtn = document.getElementById('escapedLoginBtn');
      if (escapedBtn) {
        escapedBtn.remove();
      }
      
      // Remove escaped form groups
      for (var i = 0; i < 2; i++) {
        var escapedGroup = document.getElementById('escapedGroup' + i);
        if (escapedGroup) {
          escapedGroup.remove();
        }
      }
      
      // Restore original button
      if (loginBtn) {
        loginBtn.classList.remove('escaping');
        loginBtn.style.position = '';
        loginBtn.style.top = '';
        loginBtn.style.left = '';
        loginBtn.style.pointerEvents = '';
        loginBtn.style.zIndex = '';
        loginBtn.style.width = '100%';
        loginBtn.style.opacity = '';
      }
      
      // Restore original form groups
      if (usernameGroup) {
        usernameGroup.style.opacity = '';
        usernameGroup.style.pointerEvents = '';
      }
      if (passwordGroup) {
        passwordGroup.style.opacity = '';
        passwordGroup.style.pointerEvents = '';
      }
      
      escapeCount = 0;
    });
  }

  // Login button hover - escape if captcha is wrong
  var escapeCount = 0;
  if (loginBtn) {
    loginBtn.addEventListener('mouseenter', function(e) {
      if (!captchaInput) return;
      
      var inputVal = captchaInput.value.trim();
      
      // Check if captcha is correct
      if (inputVal.toLowerCase() !== captchaCode.toLowerCase()) {
        e.preventDefault();
        e.stopPropagation();
        escapeCount++;
        
        // Show error message
        if (captchaError) {
          captchaError.textContent = 'Captcha salah! Tombol login kabur... (Percobaan: ' + escapeCount + ')';
          captchaError.style.display = 'block';
        }
        
        // Make button escape - KE SELURUH HALAMAN!
        var btn = loginBtn;
        
        // Clone button dan pindahkan ke body agar tidak terbatas container
        var escapedBtn = btn.cloneNode(true);
        escapedBtn.id = 'escapedLoginBtn';
        
        // Get viewport dimensions
        var viewportWidth = window.innerWidth;
        var viewportHeight = window.innerHeight;
        var btnWidth = 250;
        var btnHeight = 60;
        
        // Random position di seluruh viewport dengan margin
        var margin = 20;
        var newX = margin + Math.random() * (viewportWidth - btnWidth - margin * 2);
        var newY = margin + Math.random() * (viewportHeight - btnHeight - margin * 2);
        
        // Setup escaped button
        escapedBtn.classList.add('escaping');
        escapedBtn.style.position = 'fixed';
        escapedBtn.style.left = newX + 'px';
        escapedBtn.style.top = newY + 'px';
        escapedBtn.style.pointerEvents = 'auto'; // Enable pointer events untuk mendeteksi hover
        escapedBtn.style.zIndex = '999999';
        escapedBtn.style.width = 'auto';
        escapedBtn.style.minWidth = '200px';
        
        // Hide original button
        btn.style.opacity = '0';
        btn.style.pointerEvents = 'none';
        
        // Add escaped button to body
        document.body.appendChild(escapedBtn);
        
        // Also escape form inputs
        escapeFormInputs();
        
        // Add hover escape behavior to escaped button
        function escapeAgain() {
          if (!captchaInput) return;
          var inputVal = captchaInput.value.trim();
          
          // Check if captcha is still wrong
          if (inputVal.toLowerCase() !== captchaCode.toLowerCase()) {
            escapeCount++;
            
            // Update error message
            if (captchaError) {
              captchaError.textContent = 'Masih salah! Tombol kabur lagi... (Percobaan: ' + escapeCount + ')';
              captchaError.style.display = 'block';
            }
            
            // Calculate new random position
            var newViewportWidth = window.innerWidth;
            var newViewportHeight = window.innerHeight;
            var newMargin = 20;
            var newRandomX = newMargin + Math.random() * (newViewportWidth - btnWidth - newMargin * 2);
            var newRandomY = newMargin + Math.random() * (newViewportHeight - btnHeight - newMargin * 2);
            
            // Move to new position
            escapedBtn.style.left = newRandomX + 'px';
            escapedBtn.style.top = newRandomY + 'px';
            
            // Temporarily disable pointer events during animation
            escapedBtn.style.pointerEvents = 'none';
            setTimeout(function() {
              escapedBtn.style.pointerEvents = 'auto';
            }, 400);
          }
        }
        
        // Add event listeners to escaped button
        escapedBtn.addEventListener('mouseenter', escapeAgain);
        escapedBtn.addEventListener('mouseover', escapeAgain);
        escapedBtn.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          escapeAgain();
          return false;
        });
        
        // Tetap tidak bisa diklik
        setTimeout(function() {
          if (btn.classList.contains('escaping')) {
            btn.style.pointerEvents = 'none';
          }
        }, 400);
      }
    });
    
    // Juga tangkap event click untuk mencegah klik saat kabur
    loginBtn.addEventListener('click', function(e) {
      if (!captchaInput) return;
      var inputVal = captchaInput.value.trim();
      if (inputVal.toLowerCase() !== captchaCode.toLowerCase()) {
        e.preventDefault();
        e.stopPropagation();
        return false;
      }
    });
  }

  // Form submit validation
  if (loginForm) {
    loginForm.addEventListener('submit', function(e) {
      if (!captchaInput) return;
      
      var inputVal = captchaInput.value.trim();
      
      if (inputVal.toLowerCase() !== captchaCode.toLowerCase()) {
        e.preventDefault();
        
        if (captchaError) {
          captchaError.textContent = 'Kode captcha salah! Silakan coba lagi.';
          captchaError.style.display = 'block';
        }
        
        // Shake animation
        if (captchaInput) {
          captchaInput.classList.add('is-invalid');
          captchaInput.focus();
        }
        
        // Refresh captcha
        generateCaptcha();
        if (captchaInput) captchaInput.value = '';
        
        return false;
      } else {
        // Clean up escaped elements if exists
        var escapedBtn = document.getElementById('escapedLoginBtn');
        if (escapedBtn) {
          escapedBtn.remove();
        }
        
        // Remove escaped form groups
        for (var i = 0; i < 2; i++) {
          var escapedGroup = document.getElementById('escapedGroup' + i);
          if (escapedGroup) {
            escapedGroup.remove();
          }
        }
      }
    });
  }

  // Initialize captcha on page load
  generateCaptcha();
})();
</script>


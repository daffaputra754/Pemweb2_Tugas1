<?php
// pages/login.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php?page=home");
    exit;
}
?>
<div class="mb-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow">
                <div class="card-header text-center py-4 border-0" 
                     style="background: linear-gradient(135deg, #0f3460, #533483);">
                    <i class="bi bi-person-lock fs-1 text-white d-block mb-2"></i>
                    <h4 class="text-white fw-bold mb-0">Login</h4>
                    <small class="text-white opacity-75">Masuk untuk mengakses fitur lengkap</small>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2 border-0" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>Username atau password salah!</div>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="index.php?action=login">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-person-fill me-1" style="color:#0f3460;"></i>Username
                            </label>
                            <input type="text" name="username" class="form-control border-2" 
                                   placeholder="Masukkan username" required
                                   style="border-color:#dee2e6;" 
                                   onfocus="this.style.borderColor='#0f3460'" 
                                   onblur="this.style.borderColor='#dee2e6'">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-lock-fill me-1" style="color:#0f3460;"></i>Password
                            </label>
                            <div class="input-group">
                                <input type="password" name="password" class="form-control border-2" 
                                       id="passwordField" placeholder="Masukkan password" required
                                       style="border-color:#dee2e6;"
                                       onfocus="this.style.borderColor='#0f3460'" 
                                       onblur="this.style.borderColor='#dee2e6'">
                                <button class="btn btn-outline-secondary" type="button" 
                                        onclick="togglePass()">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn text-white w-100 py-2 fw-bold"
                                style="background: linear-gradient(135deg, #0f3460, #533483);">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </button>
                    </form>

                    <hr class="my-3">
                    <div class="alert alert-info border-0 py-2 mb-0" style="background:rgba(13,202,240,0.1); font-size:0.82rem;">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Demo Login:</strong> username: <code>admin</code> / password: <code>admin123</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePass() {
    const field = document.getElementById('passwordField');
    const icon = document.getElementById('eyeIcon');
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>

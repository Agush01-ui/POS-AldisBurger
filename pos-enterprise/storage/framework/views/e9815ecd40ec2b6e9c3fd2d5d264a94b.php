<?php $__env->startSection('content'); ?>
<style>
    :root {
        --primary: #F59E0B;
        --primary-light: #FBBF24;
        --primary-lighter: #FCD34D;
        --primary-lightest: #FEF3C7;
        --primary-dark: #D97706;
        --success: #10B981;
        --danger: #EF4444;
        --bg-main: #FEFCF8;
        --text-primary: #1F2937;
        --text-secondary: #6B7280;
        --text-muted: #9CA3AF;
        --white: #FFFFFF;
        --shadow-sm: 0 2px 8px rgba(245, 158, 11, 0.08);
        --shadow-md: 0 4px 20px rgba(245, 158, 11, 0.12);
        --shadow-lg: 0 8px 40px rgba(245, 158, 11, 0.18);
        --radius-sm: 10px;
        --radius-md: 16px;
        --radius-lg: 24px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .profile-page {
        padding: 100px 0 60px;
        background: var(--bg-main);
        min-height: 100vh;
    }

    /* ===== HEADER ===== */
    .profile-header {
        display: flex;
        align-items: center;
        gap: 24px;
        margin-bottom: 32px;
        padding-bottom: 24px;
        border-bottom: 2px solid #FEF3C7;
        flex-wrap: wrap;
    }
    .profile-header .avatar-wrapper {
        position: relative;
        width: 120px;
        height: 120px;
        flex-shrink: 0;
    }
    .profile-header .avatar-wrapper .avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid var(--primary);
        box-shadow: 0 4px 20px rgba(245, 158, 11, 0.2);
        transition: var(--transition);
    }
    .profile-header .avatar-wrapper .avatar:hover {
        transform: scale(1.02);
    }
    .profile-header .avatar-wrapper .avatar-upload {
        position: absolute;
        bottom: 0;
        right: 0;
        background: var(--primary);
        color: var(--dark);
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
        border: 3px solid white;
        box-shadow: 0 2px 12px rgba(245, 158, 11, 0.3);
    }
    .profile-header .avatar-wrapper .avatar-upload:hover {
        background: var(--primary-dark);
        color: white;
        transform: scale(1.1);
    }
    .profile-header .avatar-wrapper .avatar-upload input[type="file"] {
        display: none;
    }
    .profile-header .profile-title h1 {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .profile-header .profile-title p {
        color: var(--text-secondary);
        font-size: 0.95rem;
    }
    .profile-header .profile-title .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 4px;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        background: #D1FAE5;
        color: #065F46;
    }
    .profile-header .profile-title .status .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--success);
        display: inline-block;
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    /* ===== FORM CARD ===== */
    .form-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 32px;
        box-shadow: var(--shadow-sm);
        border: 1px solid #FEF3C7;
        transition: var(--transition);
        margin-bottom: 24px;
    }
    .form-card:hover {
        box-shadow: var(--shadow-md);
    }
    .form-card .card-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 16px;
        border-bottom: 2px solid #FEF3C7;
    }
    .form-card .card-title .badge {
        background: var(--primary-lightest);
        color: var(--primary-dark);
        font-size: 0.65rem;
        padding: 2px 12px;
        border-radius: 20px;
        font-weight: 600;
    }

    /* ===== FORM ===== */
    .form-group {
        margin-bottom: 16px;
    }
    .form-group label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 4px;
    }
    .form-group label .required {
        color: var(--danger);
    }
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #FEF3C7;
        border-radius: var(--radius-sm);
        font-size: 0.95rem;
        transition: var(--transition);
        background: #FFFBEB;
        color: var(--text-primary);
        outline: none;
        font-family: inherit;
    }
    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        background: white;
    }
    .form-control:disabled {
        background: #F3F4F6;
        cursor: not-allowed;
        color: var(--text-muted);
    }
    .form-control::placeholder {
        color: var(--text-muted);
    }
    .form-hint {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 4px;
    }

    /* ===== BUTTONS ===== */
    .btn-save {
        padding: 12px 36px;
        background: var(--primary);
        color: var(--dark);
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-save:hover {
        background: var(--primary-dark);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(245, 158, 11, 0.3);
    }
    .btn-save:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }
    .btn-logout {
        padding: 12px 36px;
        background: var(--danger);
        color: white;
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-logout:hover {
        background: #DC2626;
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(239, 68, 68, 0.3);
    }

    /* ===== TOAST ===== */
    .toast-custom {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #1F2937;
        color: white;
        padding: 12px 24px;
        border-radius: var(--radius-sm);
        font-weight: 500;
        font-size: 0.9rem;
        box-shadow: 0 8px 40px rgba(0,0,0,0.3);
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.4s ease;
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 10px;
        max-width: 400px;
    }
    .toast-custom.show {
        transform: translateY(0);
        opacity: 1;
    }
    .toast-custom .emoji { font-size: 1.2rem; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .profile-page { padding: 80px 0 30px; }
        .profile-header { gap: 16px; }
        .profile-header .avatar-wrapper { width: 90px; height: 90px; }
        .profile-header .avatar-wrapper .avatar { width: 90px; height: 90px; }
        .profile-header .avatar-wrapper .avatar-upload { width: 30px; height: 30px; font-size: 0.8rem; }
        .profile-header .profile-title h1 { font-size: 1.6rem; }
        .form-card { padding: 20px; }
        .form-card .card-title { font-size: 1rem; }
        .btn-save, .btn-logout { width: 100%; justify-content: center; }
    }
    @media (max-width: 480px) {
        .profile-header .avatar-wrapper { width: 70px; height: 70px; }
        .profile-header .avatar-wrapper .avatar { width: 70px; height: 70px; }
        .profile-header .profile-title h1 { font-size: 1.2rem; }
        .form-card { padding: 16px; }
        .form-control { padding: 10px 14px; font-size: 0.85rem; }
    }
</style>

<div class="profile-page">
    <div class="max-w-4xl mx-auto px-4">

        <!-- ===== HEADER ===== -->
        <div class="profile-header">
            <div class="avatar-wrapper">
                <img
                    id="avatarPreview"
                    src="<?php echo e(Auth::user()->avatar
                        ? asset('storage/'.Auth::user()->avatar)
                        : 'https://ui-avatars.com/api/?background=F59E0B&color=fff&size=200&name='.urlencode(Auth::user()->name)); ?>"
                    alt="Avatar"
                    class="avatar">
                <label for="avatarInput" class="avatar-upload" title="Upload foto profil">
                    <i class="fa-solid fa-camera"></i>
                    <input type="file" id="avatarInput" accept="image/*">
                </label>
            </div>
            <div class="profile-title">
                <h1><?php echo e(Auth::user()->name); ?></h1>
                <p><?php echo e(Auth::user()->email); ?></p>
                <div class="status">
                    <span class="dot"></span>
                    Akun Aktif
                </div>
            </div>
        </div>

        <!-- ===== FORM ===== -->
        <form id="profileForm" action="<?php echo e(route('profile.update')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <!-- Informasi Profil -->
            <div class="form-card">
                <div class="card-title">
                    👤 Informasi Profil
                    <span class="badge">Wajib diisi</span>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label>Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?php echo e(old('name', Auth::user()->name)); ?>" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="form-hint" style="color:var(--danger);"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-control" value="<?php echo e(old('email', Auth::user()->email)); ?>" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="form-hint" style="color:var(--danger);"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone', Auth::user()->phone)); ?>" placeholder="Masukkan nomor HP">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="form-hint" style="color:var(--danger);"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <input type="text" class="form-control" value="<?php echo e(ucfirst(Auth::user()->role ?? 'Member')); ?>" disabled>
                    </div>
                </div>
            </div>

            <!-- Ubah Password -->
            <div class="form-card">
                <div class="card-title">
                    🔒 Ubah Password
                    <span class="badge">Opsional</span>
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                        <div class="form-hint">Minimal 8 karakter</div>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="form-hint" style="color:var(--danger);"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap gap-4 mt-6">
                <button type="submit" class="btn-save" id="submitBtn">
                    <i class="fa-regular fa-floppy-disk"></i> Simpan Perubahan
                </button>
                <button type="button" class="btn-logout" id="logoutBtn">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </div>

        </form>

    </div>
</div>

<!-- ===== LOGOUT MODAL ===== -->
<div id="logoutModal" class="modal-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); backdrop-filter:blur(4px); z-index:9999; align-items:center; justify-content:center; padding:20px;">
    <div class="modal-box" style="background:white; border-radius:var(--radius-lg); padding:32px; max-width:420px; width:100%;">
        <div style="text-align:center; margin-bottom:16px;">
            <span style="font-size:3rem;">🚪</span>
        </div>
        <h2 style="font-size:1.3rem; font-weight:700; color:var(--text-primary); text-align:center; margin-bottom:6px;">Konfirmasi Logout</h2>
        <p style="color:var(--text-secondary); text-align:center; font-size:0.9rem; margin-bottom:20px; line-height:1.6;">
            Apakah Anda yakin ingin keluar dari akun ini?
        </p>
        <div style="display:flex; gap:10px;">
            <button id="cancelLogout" style="flex:1; padding:12px; border-radius:var(--radius-sm); background:transparent; color:var(--text-secondary); border:2px solid #FEF3C7; font-weight:600; cursor:pointer; transition:var(--transition);">Batal</button>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="flex:1;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="width:100%; padding:12px; border-radius:var(--radius-sm); background:var(--danger); color:white; border:none; font-weight:600; cursor:pointer; transition:var(--transition);">Ya, Logout</button>
            </form>
        </div>
    </div>
</div>

<!-- ===== TOAST ===== -->
<div class="toast-custom" id="toast">
    <span class="emoji">✅</span>
    <span id="toastMessage">Berhasil!</span>
</div>

<!-- ===== SCRIPT ===== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ===== TOAST =====
    let toastTimer = null;

    function showToast(message, emoji = '✅') {
        const toast = document.getElementById('toast');
        document.getElementById('toastMessage').textContent = message;
        toast.querySelector('.emoji').textContent = emoji;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
    }

    // ===== AVATAR PREVIEW =====
    const avatarInput = document.getElementById('avatarInput');
    const avatarPreview = document.getElementById('avatarPreview');

    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', function(e) {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    avatarPreview.src = event.target.result;
                    showToast('Foto profil berhasil diubah!', '📸');
                };
                reader.readAsDataURL(file);
                
                // Auto submit form untuk upload avatar
                const form = document.getElementById('profileForm');
                form.submit();
            }
        });
    }

    // ===== LOGOUT MODAL =====
    const logoutBtn = document.getElementById('logoutBtn');
    const logoutModal = document.getElementById('logoutModal');
    const cancelLogout = document.getElementById('cancelLogout');

    if (logoutBtn && logoutModal) {
        logoutBtn.addEventListener('click', function() {
            logoutModal.style.display = 'flex';
        });
    }

    if (cancelLogout && logoutModal) {
        cancelLogout.addEventListener('click', function() {
            logoutModal.style.display = 'none';
        });

        logoutModal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });
    }

    // ===== FORM SUBMIT =====
    const profileForm = document.getElementById('profileForm');
    const submitBtn = document.getElementById('submitBtn');

    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            const password = this.querySelector('input[name="password"]');
            const passwordConfirmation = this.querySelector('input[name="password_confirmation"]');
            
            if (password && password.value && !passwordConfirmation.value) {
                e.preventDefault();
                showToast('Harap konfirmasi password baru!', '⚠️');
                passwordConfirmation.focus();
                return;
            }
            
            if (password && passwordConfirmation && password.value !== passwordConfirmation.value) {
                e.preventDefault();
                showToast('Password tidak cocok!', '⚠️');
                passwordConfirmation.focus();
                return;
            }

            // Show loading
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
                submitBtn.disabled = true;
            }
        });
    }

    // ===== SUCCESS TOAST =====
    <?php if(session('success')): ?>
        showToast('<?php echo e(session('success')); ?>', '✅');
    <?php endif; ?>

    <?php if(session('error')): ?>
        showToast('<?php echo e(session('error')); ?>', '❌');
    <?php endif; ?>

    console.log('👤 Profile page loaded!');
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user-app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/profile/edit.blade.php ENDPATH**/ ?>
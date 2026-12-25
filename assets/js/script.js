// === INTERAKSI UI GLOBAL (NAVBAR MOBILE, MODAL LOGIN, VALIDASI REGISTER) ===
document.addEventListener('DOMContentLoaded', () => {
    // === TOGGLE NAVBAR MOBILE ===
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    }

    // === MODAL LOGIN ===
    const loginModal = document.getElementById('loginModal');
    const openLoginModal = document.getElementById('openLoginModal');
    const closeLoginModal = document.getElementById('closeLoginModal');

    if (loginModal && openLoginModal) {
        openLoginModal.addEventListener('click', () => {
            loginModal.classList.add('open');
            loginModal.setAttribute('aria-hidden', 'false');
        });
    }

    if (loginModal && closeLoginModal) {
        closeLoginModal.addEventListener('click', () => {
            loginModal.classList.remove('open');
            loginModal.setAttribute('aria-hidden', 'true');
        });

        loginModal.addEventListener('click', (e) => {
            if (e.target === loginModal) {
                loginModal.classList.remove('open');
            }
        });
    }

    // === REFRESH CAPTCHA ===
    const refreshCaptcha = document.getElementById('refreshCaptcha');
    const captchaImage = document.getElementById('captchaImage');
    if (refreshCaptcha && captchaImage) {
        refreshCaptcha.addEventListener('click', () => {
            const baseSrc = captchaImage.getAttribute('data-src') || captchaImage.src.split('?')[0];
            captchaImage.src = `${baseSrc}?t=${Date.now()}`;
        });
    }

    // === VALIDASI CLIENT-SIDE FORM REGISTER ===
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            const pass1 = document.getElementById('reg_pass1')?.value || '';
            const pass2 = document.getElementById('reg_pass2')?.value || '';
            const telp = document.getElementById('reg_telp')?.value.trim() || '';
            const email = document.getElementById('reg_email')?.value.trim() || '';
            const foto = document.getElementById('reg_foto')?.files?.[0];

            if (!/^[0-9]{10,15}$/.test(telp)) {
                e.preventDefault();
                alert('Nomor telepon harus berupa angka 10-15 digit.');
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                e.preventDefault();
                alert('Format email harus valid (contoh: nama@domain.com).');
                return;
            }

            if (pass1.length < 6 || pass1 !== pass2) {
                e.preventDefault();
                alert('Password minimal 6 karakter dan Konfirmasi Password harus sama.');
                return;
            }

            if (foto && foto.size > 2 * 1024 * 1024) {
                e.preventDefault();
                alert('Ukuran foto maksimal 2 MB.');
            }
        });
    }
});

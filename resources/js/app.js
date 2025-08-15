import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const loginButton = document.getElementById('login-button');
    const loginModal = document.getElementById('login-modal');
    const closeModalButton = document.getElementById('close-modal');
    const loginForm = document.getElementById('login-form');

    // Tampilkan modal login
    loginButton.addEventListener('click', (event) => {
        event.preventDefault(); // Mencegah navigasi
        loginModal.classList.remove('hidden');
    });

    // Tutup modal login
    closeModalButton.addEventListener('click', () => {
        loginModal.classList.add('hidden');
    });

    // Tangani submit form login
    loginForm.addEventListener('submit', async (event) => {
        event.preventDefault(); // Mencegah form submit default
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
            const response = await fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ email, password })
            });

            const result = await response.json();

            if (result.success) {
                // Login berhasil
                alert('Login berhasil!');
                loginModal.classList.add('hidden');
                // Reset form
                loginForm.reset();
            } else {
                // Login gagal
                alert(result.message || 'Login gagal. Silakan coba lagi.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan. Silakan coba lagi.');
        }
    });

    // Tambahkan event listener untuk tombol Mulai Sekarang
    const mulaiSekarangButton = document.querySelector('button.bg-blue-900');
    if (mulaiSekarangButton) {
        mulaiSekarangButton.addEventListener('click', () => {
            window.location.href = '/rekomendasi';
        });
    }
});

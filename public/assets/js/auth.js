
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // TOGGLE PASSWORD
    // =====================================

    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    if (passwordInput && togglePassword) {

        const eyeIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function () {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            eyeIcon.classList.toggle('fa-eye', !isPassword);
            eyeIcon.classList.toggle('fa-eye-slash', isPassword);

            togglePassword.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    }


    // =====================================
    // SUCCESS ALERT AUTO DISMISS
    // =====================================

    const successAlert = document.getElementById('successAlert');
    const closeAlert = document.getElementById('closeAlert');

    if (successAlert) {

        // Hilang otomatis setelah 5 detik
        const alertTimer = setTimeout(function () {
            successAlert.classList.add('hide');

            setTimeout(function () {
                successAlert.remove();
            }, 400);

        }, 5000);


        // Hilang jika tombol close diklik
        if (closeAlert) {
            closeAlert.addEventListener('click', function () {

                clearTimeout(alertTimer);

                successAlert.classList.add('hide');

                setTimeout(function () {
                    successAlert.remove();
                }, 400);

            });
        }
    }

});

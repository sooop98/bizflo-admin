document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('floatingPasswordInput');
    const toggleBtn = document.getElementById('togglePassword');

    // 세션 error 메시지 alert
    const loginWrapper = document.querySelector('.login-wrapper');
    if (loginWrapper) {
        const errorMessage = loginWrapper.dataset.error;
        const authErrorMessage = loginWrapper.dataset.authError;

        if (authErrorMessage) {
            alert(authErrorMessage); // 필터 차단 메시지
        } else if (errorMessage) {
            alertMsgError(); // 🔑 로그인 실패 메시지
        }
    }

    if (passwordInput && toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            const icon = toggleBtn.querySelector('i');
            if (icon.classList.contains('fa-eye-slash')) {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    }
});
$(function () {
    const token = localStorage.getItem('token');
    const email = localStorage.getItem('email');

    if (token && email) {
        window.location.href = 'profile.html';
        return;
    }

    $('#loginForm').on('submit', function (e) {
        e.preventDefault();

        const loginEmail = $('#email').val().trim();
        const password = $('#password').val();

        if (!loginEmail || !password) {
            showMessage('Email and password are required.', 'danger');
            return;
        }

        if (!/^\S+@\S+\.\S+$/.test(loginEmail)) {
            showMessage('Please enter a valid email address.', 'danger');
            return;
        }

        $('#loginBtn').prop('disabled', true).text('Logging in...');

        $.ajax({
            url: 'php/login.php',
            type: 'POST',
            dataType: 'json',
            data: {
                email: loginEmail,
                password: password
            },
            success: function (response) {
                if (response.success) {
                    localStorage.setItem('token', response.token);
                    localStorage.setItem('email', response.email);
                    localStorage.setItem('username', response.username || '');
                    window.location.href = 'profile.html';
                } else {
                    showMessage(response.message || 'Invalid credentials.', 'danger');
                }
            },
            error: function (xhr) {
                const fallback = 'Server error while logging in.';
                showMessage((xhr.responseJSON && xhr.responseJSON.message) || fallback, 'danger');
            },
            complete: function () {
                $('#loginBtn').prop('disabled', false).text('Login');
            }
        });
    });

    function showMessage(message, type) {
        $('#loginMsg')
            .removeClass('d-none alert-success alert-danger')
            .addClass('alert-' + type)
            .text(message);
    }
});
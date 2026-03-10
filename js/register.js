$(function () {
    if (localStorage.getItem('token') && localStorage.getItem('email')) {
        window.location.href = 'profile.html';
        return;
    }

    $('#registerForm').on('submit', function (e) {
        e.preventDefault();

        const username = $('#username').val().trim();
        const email = $('#email').val().trim();
        const password = $('#password').val();

        if (!username || !email || !password) {
            showMessage('All fields are required.', 'danger');
            return;
        }

        if (username.length < 3 || username.length > 50) {
            showMessage('Username must be between 3 and 50 characters.', 'danger');
            return;
        }

        if (!/^\S+@\S+\.\S+$/.test(email)) {
            showMessage('Please enter a valid email address.', 'danger');
            return;
        }

        if (password.length < 6) {
            showMessage('Password must be at least 6 characters.', 'danger');
            return;
        }

        $('#registerBtn').prop('disabled', true).text('Registering...');

        $.ajax({
            url: 'php/register.php',
            type: 'POST',
            dataType: 'json',
            data: {
                username: username,
                email: email,
                password: password
            },
            success: function (response) {
                if (response.success) {
                    showMessage(response.message || 'Registration successful.', 'success');
                    setTimeout(function () {
                        window.location.href = 'login.html';
                    }, 900);
                } else {
                    showMessage(response.message || 'Registration failed.', 'danger');
                }
            },
            error: function (xhr) {
                const fallback = 'Server error while registering.';
                showMessage((xhr.responseJSON && xhr.responseJSON.message) || fallback, 'danger');
            },
            complete: function () {
                $('#registerBtn').prop('disabled', false).text('Register');
            }
        });
    });

    function showMessage(message, type) {
        $('#registerMsg')
            .removeClass('d-none alert-success alert-danger')
            .addClass('alert-' + type)
            .text(message);
    }
});
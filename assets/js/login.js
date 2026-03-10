$(document).ready(function() {
    const token = localStorage.getItem('token') || localStorage.getItem('sessionToken');
    const email = localStorage.getItem('email') || localStorage.getItem('userEmail');

    if (token && email) {
        localStorage.setItem('token', token);
        localStorage.setItem('email', email);
        localStorage.removeItem('sessionToken');
        localStorage.removeItem('userEmail');
        window.location.href = 'profile.html';
        return;
    }

    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        const userEmail = $('#email').val().trim();
        const password = $('#password').val();

        $.ajax({
            url: 'php/login.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                email: userEmail,
                password: password
            }),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    localStorage.setItem('token', response.token);
                    localStorage.setItem('email', response.email);
                    localStorage.setItem('username', response.username);
                    localStorage.removeItem('sessionToken');
                    localStorage.removeItem('userEmail');
                    window.location.href = 'profile.html';
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Login failed. Please try again.');
            }
        });
    });
});

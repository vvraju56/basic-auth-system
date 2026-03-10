$(document).ready(function() {
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();

        var username = $('#username').val();
        var email = $('#email').val();
        var password = $('#password').val();

        $.ajax({
            url: 'php/register.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                username: username,
                email: email,
                password: password
            }),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    window.location.href = 'login.html';
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Registration failed. Please try again.');
            }
        });
    });
});

$(document).ready(function() {
    const token = localStorage.getItem('token') || localStorage.getItem('sessionToken');
    const email = localStorage.getItem('email') || localStorage.getItem('userEmail');
    const username = localStorage.getItem('username');

    if (!token || !email) {
        window.location.href = 'login.html';
        return;
    }

    localStorage.setItem('token', token);
    localStorage.setItem('email', email);
    localStorage.removeItem('sessionToken');
    localStorage.removeItem('userEmail');

    $('#username').val(username || '');
    $('#email').val(email);

    loadProfile();

    function loadProfile() {
        $.ajax({
            url: 'php/profile.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                token: token,
                email: email
            }),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    if (res.profile) {
                        $('#age').val(res.profile.age || '');
                        $('#dob').val(res.profile.dob || '');
                        $('#contact').val(res.profile.contact || '');
                    }
                } else {
                    alert(res.message);
                    if (res.message === 'Invalid session') {
                        logout();
                    }
                }
            },
            error: function() {
                alert('Failed to load profile');
            }
        });
    }

    $('#logoutBtn').click(function() {
        logout();
    });

    $('#updateProfile').click(function() {
        const age = $('#age').val();
        const dob = $('#dob').val();
        const contact = $('#contact').val();

        $.ajax({
            url: 'php/update_profile.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                token: token,
                email: email,
                age: age,
                dob: dob,
                contact: contact
            }),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert('Profile Updated Successfully!');
                } else {
                    alert(res.message);
                    if (res.message === 'Invalid session') {
                        setTimeout(logout, 1500);
                    }
                }
            },
            error: function() {
                alert('Failed to update profile');
            }
        });
    });

    function logout() {
        $.ajax({
            url: 'php/logout.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                token: token,
                email: email
            }),
            complete: function() {
                localStorage.removeItem('token');
                localStorage.removeItem('email');
                localStorage.removeItem('username');
                localStorage.removeItem('sessionToken');
                localStorage.removeItem('userEmail');
                window.location.href = 'login.html';
            }
        });
    }
});

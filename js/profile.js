$(function () {
    const token = localStorage.getItem('token');
    const email = localStorage.getItem('email');

    if (!token || !email) {
        clearSessionAndRedirect();
        return;
    }

    $('#email').val(email);
    $('#username').val(localStorage.getItem('username') || '');

    loadProfile();

    $('#profileForm').on('submit', function (e) {
        e.preventDefault();

        const age = $('#age').val().trim();
        const dob = $('#dob').val().trim();
        const contact = $('#contact').val().trim();

        $('#updateBtn').prop('disabled', true).text('Updating...');

        $.ajax({
            url: 'php/update_profile.php',
            type: 'POST',
            dataType: 'json',
            data: {
                email: email,
                token: token,
                age: age,
                dob: dob,
                contact: contact
            },
            success: function (response) {
                if (response.success) {
                    showMessage(response.message || 'Profile updated successfully.', 'success');
                } else if (response.message === 'Invalid session') {
                    clearSessionAndRedirect();
                } else {
                    showMessage(response.message || 'Failed to update profile.', 'danger');
                }
            },
            error: function (xhr) {
                const fallback = 'Server error while updating profile.';
                showMessage((xhr.responseJSON && xhr.responseJSON.message) || fallback, 'danger');
            },
            complete: function () {
                $('#updateBtn').prop('disabled', false).text('Update Profile');
            }
        });
    });

    $('#logoutBtn').on('click', function () {
        performLogout();
    });

    function loadProfile() {
        $.ajax({
            url: 'php/profile.php',
            type: 'POST',
            dataType: 'json',
            data: {
                email: email,
                token: token
            },
            success: function (response) {
                if (!response.success) {
                    if (response.message === 'Invalid session') {
                        clearSessionAndRedirect();
                        return;
                    }
                    showMessage(response.message || 'Unable to fetch profile.', 'danger');
                    return;
                }

                if (response.username) {
                    $('#username').val(response.username);
                    localStorage.setItem('username', response.username);
                }

                const profile = response.profile || {};
                $('#age').val(profile.age || '');
                $('#dob').val(profile.dob || '');
                $('#contact').val(profile.contact || '');
            },
            error: function (xhr) {
                const fallback = 'Server error while loading profile.';
                showMessage((xhr.responseJSON && xhr.responseJSON.message) || fallback, 'danger');
            }
        });
    }

    function performLogout() {
        $('#logoutBtn').prop('disabled', true).text('Logging out...');

        $.ajax({
            url: 'php/logout.php',
            type: 'POST',
            dataType: 'json',
            data: {
                email: email,
                token: token
            },
            complete: function () {
                clearSessionAndRedirect();
            }
        });
    }

    function showMessage(message, type) {
        $('#profileMsg')
            .removeClass('d-none alert-success alert-danger')
            .addClass('alert-' + type)
            .text(message);
    }

    function clearSessionAndRedirect() {
        localStorage.removeItem('token');
        localStorage.removeItem('email');
        localStorage.removeItem('username');
        window.location.href = 'login.html';
    }
});
// Login page behavior only. Never persist passwords in browser storage.
(function () {
    // Remove credentials left by the previous remember-me implementation.
    try {
        localStorage.removeItem('username');
        localStorage.removeItem('password');
        localStorage.removeItem('remember');
    } catch (error) {
        // Storage can be unavailable in restricted browser contexts.
    }

    var password = document.getElementById('exampleInputPassword');
    var eye = document.getElementById('olho');

    if (!password || !eye) {
        return;
    }

    eye.addEventListener('mousedown', function () {
        password.type = 'text';
    });

    ['mouseup', 'mouseleave', 'blur'].forEach(function (eventName) {
        eye.addEventListener(eventName, function () {
            password.type = 'password';
        });
    });
})();

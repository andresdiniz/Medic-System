// Login page behavior only. Never persist passwords in browser storage.
(function () {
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

// A chave do Portal da Transparencia fica exclusivamente no servidor.
function in100() {
    var campo = document.getElementById('cpf-margem') || document.getElementById('CPFCliente');
    if (!campo) {
        window.alert('Informe o CPF para consultar a margem.');
        return;
    }

    var cpf = String(campo.value || '').replace(/\D/g, '');
    if (cpf.length !== 11) {
        window.alert('Informe um CPF valido.');
        return;
    }

    fetch('api/margem_disponivel.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
        body: new URLSearchParams({ cpf: cpf })
    })
    .then(function (response) {
        if (!response.ok) {
            throw new Error('Nao foi possivel consultar a margem.');
        }
        return response.json();
    })
    .then(function (data) {
        console.log(data);
    })
    .catch(function (error) {
        console.error(error);
        window.alert(error.message);
    });
}

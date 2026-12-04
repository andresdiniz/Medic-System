<?php
require_once __DIR__ . '/conexao.php';

$token = trim((string) ($_GET['token'] ?? ''));
$erro = '';

if ($token === '' || strlen($token) > 128) {
    http_response_code(400);
    exit('Link de recuperacao invalido.');
}

try {
    $mysqli = conectadb();
    $stmt = $mysqli->prepare('SELECT email, dataexpiracao FROM recuvery WHERE token = ? LIMIT 1');
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $recuperacao = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // O token so pode ser usado enquanto a data de expiracao estiver no futuro.
    $timezone = new DateTimeZone('America/Sao_Paulo');
    $agora = new DateTimeImmutable('now', $timezone);
    $expiracao = $recuperacao
        ? new DateTimeImmutable((string) $recuperacao['dataexpiracao'], $timezone)
        : null;
    $valido = $expiracao !== null && $expiracao > $agora;

    if (!$valido) {
        http_response_code(400);
        exit('Link de recuperacao invalido ou expirado.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['envia'])) {
        $senha1 = (string) ($_POST['passwd1'] ?? '');
        $senha2 = (string) ($_POST['passwd2'] ?? '');

        if (strlen($senha1) < 12 || strlen($senha1) > 4096) {
            $erro = 'A senha deve ter pelo menos 12 caracteres.';
        } elseif (!hash_equals($senha1, $senha2)) {
            $erro = 'As senhas nao conferem.';
        } else {
            $hash = password_hash($senha1, PASSWORD_DEFAULT);
            $mysqli->begin_transaction();

            $update = $mysqli->prepare('UPDATE user SET senha = ? WHERE email = ?');
            $update->bind_param('ss', $hash, $recuperacao['email']);
            $update->execute();

            if ($update->affected_rows < 1) {
                $mysqli->rollback();
                $erro = 'Nao foi possivel atualizar a senha.';
            } else {
                // Tokens de recuperacao sao descartados apos uso bem-sucedido.
                $delete = $mysqli->prepare('DELETE FROM recuvery WHERE token = ?');
                $delete->bind_param('s', $token);
                $delete->execute();
                $mysqli->commit();
                header('Location: login.html?senha=alterada');
                exit;
            }
            $update->close();
        }
    }
    $mysqli->close();
} catch (Throwable $exception) {
    error_log('Medic-System password reset failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Nao foi possivel processar a recuperacao neste momento.');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Login Sistema">
    <meta name="Author" content="ANDRE SOARES DINIZ">

    <title>SB Admin 2 - Login</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Redefinição de senha</h1>
                                    </div>
                                    <form action="" method="post" class="user">
                                        <?php if ($erro !== ""): ?><p class="text-danger" role="alert"><?php echo htmlspecialchars($erro, ENT_QUOTES, "UTF-8"); ?></p><?php endif; ?>
                                        <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="password" class="form-control form-control-user"
                                            id="exampleInputPassword1" name="passwd1" placeholder="Password" minlength="12" maxlength="4096" required autocomplete="new-password">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control form-control-user"
                                            id="exampleInputPassword2" name="passwd2" placeholder="Repeat Password" minlength="12" maxlength="4096" required autocomplete="new-password" onchange="checkigual()">
                                    </div>
                                        <div class="custom-control custom-checkbox small">
                                            <input type="checkbox" class="custom-control-input" id="showSenha" autocomplete="new-password" onchange="exibirOcultarSenha()">
                                            <label class="custom-control-label" for="showSenha">Mostrar a senha</label>
                                        </div><hr><br>
                                        <button type="submit" id="btn" name="envia" class="btn btn-primary btn-user btn-block">login</button> 
                                        <div class="row form-group" id="check"></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>


<script language='javascript' type='text/javascript'>

function exibirOcultarSenha() {
  var senha = document.getElementById("exampleInputPassword1");
  var senha2 = document.getElementById("exampleInputPassword2");
  if (senha.type === "password") {
    senha.type = "text";
  } else {
    senha.type = "password";
  }
  if (senha2.type === "password") {
    senha2.type = "text";
  } else {
    senha2.type = "password";
  }
}

function checkigual() {
  var senha = document.getElementById("exampleInputPassword1").value;
  var senha2 = document.getElementById("exampleInputPassword2").value;
  var check = document.getElementById('check');
  if(senha==senha2){
    check.innerHTML = '';
    document.getElementById("btn").disabled = false;
    $estado=true;
  }else{
    check.innerHTML = "As senhas não conferem";
    //document.getElementById("btn").style.backgroundColor = "gray";
    document.getElementById("btn").disabled = true;

  }
}

if (window.history.replaceState) {
        window.history.replaceState( null, null, window.location.href );
        }
</script>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
    
</body>
</html>


</html>

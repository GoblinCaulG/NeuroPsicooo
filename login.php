<?php
require_once 'includes/funcoes.php';
require_once 'config/conexao.php';

$u = usuarioLogado();
if ($u) {
    ir($u['tipo'] === 'admin' ? 'admin/index.php' : 'area-pais/index.php');
}

$erro = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ? AND ativo = 1');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id'   => $usuario['id'],
            'nome' => $usuario['nome'],
            'tipo' => $usuario['tipo'],
        ];

        ir($usuario['tipo'] === 'admin' ? 'admin/index.php' : 'area-pais/index.php');
    } else {
        $erro = 'E-mail ou senha incorretos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="img/logo.jpeg">
    <link rel="stylesheet" href="css/estilos.css?v=<?= filemtime(__DIR__ . '/css/estilos.css') ?>">
    <title>Entrar | Brenda Ferreira - Neuropsicopedagoga</title>
</head>

<body>
    <section class="pagina-login">
        <form class="caixa-login" method="post" action="login.php">
            <a href="index.php"><img src="img/logo.jpeg" alt="Logo" width="130"></a>
            <h1>Entrar</h1>
            <p class="login-sub">Área dos Pais e Painel da Neuropsicopedagoga</p>

            <?php mostrarFlash(); ?>
            <?php if ($erro): ?><div class="alerta alerta-erro"><?= e($erro) ?></div><?php endif; ?>

            <?= campoCsrf() ?>
            <label>E-mail
                <input type="email" name="email" value="<?= e($email) ?>" required autofocus>
            </label>
            <label>Senha
                <input type="password" name="senha" required>
            </label>
            <button type="submit" class="btn-conheca">Entrar →</button>

            <div class="login-teste">
                <p><b>Logins de teste</b></p>
                <p>👩‍⚕️ brenda@neuropsico.com / admin123</p>
                <p>👨‍👩‍👧 maria@email.com / 123456</p>
            </div>
            <p><a href="index.php">← Voltar para o site</a></p>
        </form>
    </section>
</body>

</html>

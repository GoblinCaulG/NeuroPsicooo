<?php
$mensagem = '';
$sucesso = false;

try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $existe = $pdo->query("SHOW DATABASES LIKE 'neuropsico'")->fetch();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' || !$existe) {
        $sql = file_get_contents(__DIR__ . '/banco/neuropsico.sql');
        $pdo->exec($sql);
        $sucesso = true;
        $mensagem = 'Banco instalado com sucesso! Tabelas e dados de exemplo criados.';
    }
} catch (PDOException $erro) {
    $mensagem = 'Erro: ' . $erro->getMessage() . ' — confira se o MySQL está ligado no XAMPP.';
    $existe = false;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estilos.css?v=<?= filemtime(__DIR__ . '/css/estilos.css') ?>">
    <title>Instalar banco | NeuroPsico</title>
</head>

<body>
    <section class="pagina-login">
        <div class="caixa-login">
            <img src="img/logo.jpeg" alt="Logo" width="120">
            <h1>Instalação do banco</h1>

            <?php if ($sucesso): ?>
                <div class="alerta alerta-sucesso"><?= htmlspecialchars($mensagem) ?></div>
                <p><b>Logins de teste:</b></p>
                <p>Neuropsicopedagoga: <code>brenda@neuropsico.com</code> / <code>admin123</code></p>
                <p>Responsável: <code>maria@email.com</code> / <code>123456</code></p>
                <a class="btn-conheca" href="index.php">Abrir o site →</a>

            <?php elseif ($mensagem): ?>
                <div class="alerta alerta-erro"><?= htmlspecialchars($mensagem) ?></div>

            <?php else: ?>
                <p>O banco <b>neuropsico</b> já está instalado.</p>
                <p>Reinstalar <b>apaga todos os dados</b> e volta para os dados de exemplo.</p>
                <form method="post">
                    <button class="btn-conheca" type="submit">Reinstalar mesmo assim</button>
                </form>
                <p><a href="index.php">← Voltar para o site</a></p>
            <?php endif; ?>
        </div>
    </section>
</body>

</html>

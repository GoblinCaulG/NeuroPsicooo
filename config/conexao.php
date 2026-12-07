<?php
$host   = 'localhost';
$banco  = 'neuropsico';
$usuario = 'root';
$senha  = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $erro) {
    $raizErro = isset($raiz) ? $raiz : '';
    echo '<div style="font-family:Segoe UI,Arial;max-width:600px;margin:60px auto;padding:30px;
                 background:#f8e8ec;border-radius:16px;color:#2d3436">';
    echo '<h2 style="color:#3d5a40">Não foi possível conectar ao banco de dados</h2>';
    if ($erro->getCode() == 1049) {
        echo '<p>O banco <b>neuropsico</b> ainda não foi criado.</p>';
        echo '<p><a href="' . $raizErro . 'instalar.php" style="color:#3d5a40;font-weight:bold">
              Clique aqui para instalar o banco automaticamente</a></p>';
    } else {
        echo '<p>Verifique se o <b>MySQL</b> está ligado no painel do XAMPP (botão Start).</p>';
        echo '<p style="font-size:13px;color:#636e72">Detalhe: ' . htmlspecialchars($erro->getMessage()) . '</p>';
    }
    echo '</div>';
    exit;
}

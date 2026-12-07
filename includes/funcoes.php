<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Sao_Paulo');

function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function flash($tipo, $mensagem)
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function mostrarFlash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alerta alerta-' . e($f['tipo']) . '">' . e($f['mensagem']) . '</div>';
    }
}

function ir($pagina)
{
    header('Location: ' . $pagina);
    exit;
}

function usuarioLogado()
{
    return isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
}

function exigirLogin($tipo, $raiz = '../')
{
    $u = usuarioLogado();
    if (!$u) {
        flash('erro', 'Faça login para acessar essa área.');
        ir($raiz . 'login.php');
    }
    if ($u['tipo'] !== $tipo) {
        flash('erro', 'Você não tem permissão para acessar essa área.');
        ir($raiz . ($u['tipo'] === 'admin' ? 'admin/index.php' : 'area-pais/index.php'));
    }
    return $u;
}

function tokenCsrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function campoCsrf()
{
    return '<input type="hidden" name="csrf" value="' . tokenCsrf() . '">';
}

function validarCsrf()
{
    if (empty($_POST['csrf']) || !hash_equals(tokenCsrf(), $_POST['csrf'])) {
        die('Formulário inválido. Volte e tente de novo.');
    }
}

function dataBR($data)
{
    if (!$data) return '';
    return date('d/m/Y', strtotime($data));
}

function dataHoraBR($data)
{
    if (!$data) return '';
    return date('d/m/Y \à\s H:i', strtotime($data));
}

function idade($nascimento)
{
    $n = new DateTime($nascimento);
    return $n->diff(new DateTime('today'))->y;
}

function configuracoes($pdo)
{
    $lista = [];
    foreach ($pdo->query('SELECT chave, valor FROM configuracoes') as $linha) {
        $lista[$linha['chave']] = $linha['valor'];
    }
    return $lista;
}

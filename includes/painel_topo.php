<?php
if ($usuario['tipo'] === 'admin') {
    $menuPainel = [
        'index.php'         => ['📊', 'Visão geral'],
        'agendamentos.php'  => ['📅', 'Agendamentos'],
        'mensagens.php'     => ['✉️', 'Mensagens'],
        'criancas.php'      => ['🧒', 'Crianças'],
        'responsaveis.php'  => ['👨‍👩‍👧', 'Responsáveis'],
        'servicos.php'      => ['🧩', 'Serviços'],
        'dicas.php'         => ['💡', 'Dicas'],
        'curiosidades.php'  => ['❓', 'Curiosidades'],
        'configuracoes.php' => ['⚙️', 'Configurações'],
    ];
    $nomeArea = 'Painel da Neuropsicopedagoga';
} else {
    $menuPainel = [
        'index.php'  => ['🏠', 'Meus filhos'],
        'perfil.php' => ['👤', 'Meus dados'],
    ];
    $nomeArea = 'Área dos Pais';
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../img/logo.jpeg">
    <link rel="stylesheet" href="../css/estilos.css?v=<?= filemtime(__DIR__ . '/../css/estilos.css') ?>">
    <link rel="stylesheet" href="../css/painel.css?v=<?= filemtime(__DIR__ . '/../css/painel.css') ?>">
    <title><?= e($tituloPainel) ?> | <?= $nomeArea ?></title>
</head>

<body class="painel">

    <aside class="lateral" id="menu">
        <a href="../index.php" class="lateral-logo">
            <img src="../img/logo.jpeg" alt="Logo" width="110">
        </a>
        <p class="lateral-area"><?= $nomeArea ?></p>
        <nav>
            <?php foreach ($menuPainel as $arquivo => $item): ?>
                <a href="<?= $arquivo ?>" class="<?= $paginaPainel === $arquivo ? 'ativo' : '' ?>">
                    <span><?= $item[0] ?></span> <?= $item[1] ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="lateral-rodape">
            <a href="../index.php">🌐 Ver o site</a>
            <a href="../logout.php">🚪 Sair</a>
        </div>
    </aside>

    <div class="conteudo">
        <header class="barra-topo">
            <button class="menu-celular" id="btnMenu" aria-label="Abrir menu">☰</button>
            <h1><?= e($tituloPainel) ?></h1>
            <div class="usuario-logado">
                <span class="avatar"><?= e(mb_substr($usuario['nome'], 0, 1)) ?></span>
                <div>
                    <b><?= e($usuario['nome']) ?></b>
                    <small><?= $usuario['tipo'] === 'admin' ? 'Neuropsicopedagoga' : 'Responsável' ?></small>
                </div>
            </div>
        </header>

        <main class="painel-main">
            <?php mostrarFlash(); ?>

<?php
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/../config/conexao.php';

$config = configuracoes($pdo);
$logado = usuarioLogado();

$menu = [
    'index.php'        => 'Início',
    'sobre.php'        => 'Sobre mim',
    'servicos.php'     => 'Serviços',
    'pais.php'         => 'Para os pais',
    'dicas.php'        => 'Dicas e recursos',
    'curiosidades.php' => 'Curiosidades',
    'contato.php'      => 'Onde me encontrar',
];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Carlos Sales">
    <meta name="keywords" content="neuropsicopedagoga, aprendizagem, desenvolvimento, inclusão, criança">
    <meta name="description" content="Brenda Ferreira - Neuropsicopedagoga. Desenvolvimento, aprendizagem e inclusão.">
    <link rel="icon" href="img/logo.jpeg">
    <link rel="stylesheet" href="css/estilos.css?v=<?= filemtime(__DIR__ . '/../css/estilos.css') ?>">
    <title><?= e($titulo) ?> | Brenda Ferreira - Neuropsicopedagoga</title>
</head>

<body>

    <header class="topo">
        <div class="topo-conteudo">
            <div class="logo">
                <a href="index.php"><img src="img/logo.jpeg" alt="Logo Brenda Ferreira" width="130"></a>
            </div>

            <button class="menu-celular" id="btnMenu" aria-label="Abrir menu">☰</button>

            <nav class="menu" id="menu">
                <ul>
                    <?php foreach ($menu as $arquivo => $texto): ?>
                        <li>
                            <a href="<?= $arquivo ?>" class="<?= $paginaAtual === $arquivo ? 'ativo' : '' ?>">
                                <?= $texto ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="topo-botoes">
                <?php if ($logado): ?>
                    <a class="link-entrar"
                       href="<?= $logado['tipo'] === 'admin' ? 'admin/index.php' : 'area-pais/index.php' ?>">
                        👤 <?= e(explode(' ', $logado['nome'])[0]) ?>
                    </a>
                <?php else: ?>
                    <a class="link-entrar" href="login.php">Entrar</a>
                <?php endif; ?>

                <div class="btn-agendar">
                    <a href="agendar.php">
                        <img src="icons/AgendeUmContato.png" alt="Agendar" width="18">
                        &nbsp;Agende um contato
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>

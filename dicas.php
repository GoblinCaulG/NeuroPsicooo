<?php
$titulo = 'Dicas e recursos';
$paginaAtual = 'dicas.php';
require 'includes/cabecalho.php';

$dicas = $pdo->query('SELECT * FROM dicas WHERE publicado = 1 ORDER BY criado_em DESC, id DESC')->fetchAll();

$categorias = array_unique(array_column($dicas, 'categoria'));
sort($categorias);
?>

<section class="banner">
    <img src="icons/DicasERecursos.png" alt="" width="44">
    <h1>Dicas e recursos</h1>
    <p>Ideias práticas para continuar o aprendizado em casa.</p>
</section>

<section class="secao">
    <div class="filtros">
        <button class="filtro ativo" data-filtro="todos">Todas</button>
        <?php foreach ($categorias as $c): ?>
            <button class="filtro" data-filtro="<?= e($c) ?>"><?= e($c) ?></button>
        <?php endforeach; ?>
    </div>

    <div class="grade grade-3">
        <?php foreach ($dicas as $d): ?>
            <article class="caixa caixa-dica" data-categoria="<?= e($d['categoria']) ?>">
                <span class="etiqueta"><?= e($d['categoria']) ?></span>
                <h3><?= e($d['titulo']) ?></h3>
                <p><?= e($d['resumo']) ?></p>
                <details>
                    <summary>Ler a dica completa</summary>
                    <p><?= nl2br(e($d['conteudo'])) ?></p>
                </details>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (!$dicas): ?>
        <p class="centro">Nenhuma dica publicada ainda.</p>
    <?php endif; ?>
</section>

<section class="chamada">
    <h2>Quer orientações específicas para o seu filho?</h2>
    <a class="btn-conheca btn-claro" href="agendar.php?servico=3">Agendar orientação aos pais →</a>
</section>

<?php require 'includes/rodape.php'; ?>

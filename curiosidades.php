<?php
$titulo = 'Curiosidades';
$paginaAtual = 'curiosidades.php';
require 'includes/cabecalho.php';

$itens = $pdo->query('SELECT * FROM curiosidades WHERE publicado = 1 ORDER BY id')->fetchAll();
?>

<section class="banner">
    <img src="icons/Curiosidades.png" alt="" width="44">
    <h1>Curiosidades</h1>
    <p>Conteúdos, informações e mitos e verdades.</p>
</section>

<section class="secao">
    <p class="secao-subtitulo">TESTE SEUS CONHECIMENTOS</p>
    <h2 class="secao-titulo">Mito ou verdade? Clique no cartão para descobrir</h2>

    <div class="filtros">
        <button class="filtro ativo" data-filtro="todos">Todos</button>
        <button class="filtro" data-filtro="Mito">Mitos</button>
        <button class="filtro" data-filtro="Verdade">Verdades</button>
        <button class="filtro" data-filtro="Curiosidade">Curiosidades</button>
    </div>

    <div class="grade grade-3">
        <?php foreach ($itens as $c): ?>
            <div class="flip" data-categoria="<?= e($c['tipo']) ?>">
                <div class="flip-dentro">
                    <div class="flip-frente">
                        <span class="flip-pergunta"><?= $c['tipo'] === 'Curiosidade' ? 'Você sabia?' : 'Mito ou verdade?' ?></span>
                        <p><?= e($c['afirmacao']) ?></p>
                        <span class="flip-dica">👆 clique para virar</span>
                    </div>
                    <div class="flip-verso tipo-<?= strtolower(e($c['tipo'])) ?>">
                        <span class="flip-resposta"><?= e(strtoupper($c['tipo'])) ?></span>
                        <p><?= e($c['explicacao']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="secao secao-clara">
    <p class="secao-subtitulo">GLOSSÁRIO</p>
    <h2 class="secao-titulo">Palavras que você vai ouvir por aqui</h2>
    <div class="grade grade-2">
        <div class="caixa"><h3>Neuroplasticidade</h3><p>Capacidade do cérebro de se modificar e criar novas conexões com as experiências.</p></div>
        <div class="caixa"><h3>Funções executivas</h3><p>Habilidades de planejar, organizar, controlar impulsos e lembrar informações para usar na hora.</p></div>
        <div class="caixa"><h3>Consciência fonológica</h3><p>Perceber os sons das palavras (rimas, sílabas, letras) — base para aprender a ler.</p></div>
        <div class="caixa"><h3>Anamnese</h3><p>Entrevista inicial com os pais sobre a história de vida e de desenvolvimento da criança.</p></div>
    </div>
</section>

<?php require 'includes/rodape.php'; ?>

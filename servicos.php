<?php
$titulo = 'Serviços';
$paginaAtual = 'servicos.php';
require 'includes/cabecalho.php';

$servicos = $pdo->query('SELECT * FROM servicos WHERE ativo = 1 ORDER BY ordem')->fetchAll();
?>

<section class="banner">
    <img src="icons/ServicosPrestados.png" alt="" width="44">
    <h1>Serviços prestados</h1>
    <p>Conheça as avaliações e intervenções.</p>
</section>

<section class="secao">
    <div class="lista-servicos">
        <?php foreach ($servicos as $i => $s): ?>
            <article class="servico" id="servico-<?= $s['id'] ?>">
                <span class="servico-numero"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                <div>
                    <h2><?= e($s['titulo']) ?></h2>
                    <p class="servico-resumo"><?= e($s['resumo']) ?></p>
                    <p><?= nl2br(e($s['descricao'])) ?></p>
                    <ul class="servico-info">
                        <?php if ($s['duracao']): ?><li>⏱ <?= e($s['duracao']) ?></li><?php endif; ?>
                        <?php if ($s['para_quem']): ?><li>👥 <?= e($s['para_quem']) ?></li><?php endif; ?>
                    </ul>
                    <a class="link-mais" href="agendar.php?servico=<?= $s['id'] ?>">Quero agendar este serviço →</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="secao secao-clara">
    <p class="secao-subtitulo">QUANDO PROCURAR?</p>
    <h2 class="secao-titulo">Sinais de que vale a pena uma avaliação</h2>
    <div class="grade grade-3">
        <div class="caixa"><p>📚 Dificuldade persistente para ler, escrever ou fazer contas</p></div>
        <div class="caixa"><p>🎯 Muita distração, esquecimentos ou não conseguir terminar tarefas</p></div>
        <div class="caixa"><p>🗣️ Atraso na fala ou dificuldade para se expressar</p></div>
        <div class="caixa"><p>😟 Ansiedade, recusa ou choro na hora de estudar</p></div>
        <div class="caixa"><p>🏫 A escola relata que a criança não acompanha a turma</p></div>
        <div class="caixa"><p>🧩 Criança com diagnóstico (TEA, TDAH, dislexia) que precisa de apoio</p></div>
    </div>
    <p class="nota">A neuropsicopedagogia não faz diagnóstico médico. Quando necessário, a família é encaminhada
        para neuropediatra, psicólogo, fonoaudiólogo ou outros profissionais.</p>
</section>

<?php require 'includes/rodape.php'; ?>

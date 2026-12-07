<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('responsavel');

$stmt = $pdo->prepare('SELECT * FROM criancas WHERE id = ? AND responsavel_id = ?');
$stmt->execute([(int) ($_GET['id'] ?? 0), $usuario['id']]);
$crianca = $stmt->fetch();
if (!$crianca) {
    flash('erro', 'Criança não encontrada.');
    ir('index.php');
}

$s = $pdo->prepare('SELECT * FROM evolucoes WHERE crianca_id = ? ORDER BY data_sessao DESC, id DESC');
$s->execute([$crianca['id']]);
$evolucoes = $s->fetchAll();

$s = $pdo->prepare('SELECT area, ROUND(AVG(progresso), 1) AS media, COUNT(*) AS total
                    FROM evolucoes WHERE crianca_id = ? GROUP BY area ORDER BY media DESC');
$s->execute([$crianca['id']]);
$porArea = $s->fetchAll();

$tituloPainel = 'Evolução de ' . $crianca['nome'];
$paginaPainel = 'index.php';
require '../includes/painel_topo.php';
?>

<a class="voltar" href="index.php">← Voltar</a>

<section class="bloco ficha">
    <div class="ficha-avatar"><?= e(mb_substr($crianca['nome'], 0, 1)) ?></div>
    <div class="ficha-dados">
        <h2><?= e($crianca['nome']) ?></h2>
        <p><?= idade($crianca['data_nascimento']) ?> anos · <?= e($crianca['ano_escolar']) ?> · <?= e($crianca['escola']) ?></p>
        <p><?php if ($evolucoes): ?>Em acompanhamento desde <?= dataBR(end($evolucoes)['data_sessao']) ?> · <?php endif; ?><?= count($evolucoes) ?> sessões registradas</p>
    </div>
</section>

<div class="duas-colunas">
    <section class="bloco">
        <h2>📊 Progresso por área</h2>
        <p class="ajuda">Média das sessões (de 1 a 5 estrelas).</p>
        <?php foreach ($porArea as $p): ?>
            <div class="grafico-linha">
                <span><?= e($p['area']) ?></span>
                <div class="barra"><i style="width: <?= $p['media'] / 5 * 100 ?>%"></i></div>
                <b><?= $p['media'] ?></b>
            </div>
        <?php endforeach; ?>
        <?php if (!$porArea): ?><p class="vazio">Ainda sem sessões registradas.</p><?php endif; ?>
    </section>

    <section class="bloco">
        <h2>🏠 Para fazer em casa</h2>
        <?php $temOrientacao = false; ?>
        <?php foreach ($evolucoes as $ev): if (!$ev['orientacao_casa']) continue; $temOrientacao = true; ?>
            <div class="orientacao">
                <small><?= dataBR($ev['data_sessao']) ?> · <?= e($ev['area']) ?></small><br>
                <?= e($ev['orientacao_casa']) ?>
            </div>
        <?php endforeach; ?>
        <?php if (!$temOrientacao): ?><p class="vazio">Nenhuma orientação ainda.</p><?php endif; ?>
    </section>
</div>

<section class="bloco">
    <h2>🗓️ Histórico das sessões</h2>
    <div class="timeline">
        <?php foreach ($evolucoes as $ev): ?>
            <div class="timeline-item">
                <div class="timeline-topo">
                    <b><?= dataBR($ev['data_sessao']) ?></b>
                    <span class="etiqueta"><?= e($ev['area']) ?></span>
                    <span class="estrelas" title="Progresso <?= $ev['progresso'] ?> de 5"><?= str_repeat('★', $ev['progresso']) . str_repeat('☆', 5 - $ev['progresso']) ?></span>
                </div>
                <h3><?= e($ev['titulo']) ?></h3>
                <p><?= nl2br(e($ev['descricao'])) ?></p>
            </div>
        <?php endforeach; ?>
        <?php if (!$evolucoes): ?><p class="vazio">Nenhuma sessão registrada ainda.</p><?php endif; ?>
    </div>
</section>

<?php require '../includes/painel_rodape.php'; ?>

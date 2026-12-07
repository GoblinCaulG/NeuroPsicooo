<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('responsavel');

$stmt = $pdo->prepare('SELECT c.*,
                              (SELECT COUNT(*) FROM evolucoes e WHERE e.crianca_id = c.id) AS sessoes,
                              (SELECT MAX(data_sessao) FROM evolucoes e WHERE e.crianca_id = c.id) AS ultima,
                              (SELECT ROUND(AVG(progresso), 1) FROM evolucoes e WHERE e.crianca_id = c.id) AS media
                       FROM criancas c
                       WHERE c.responsavel_id = ?
                       ORDER BY c.nome');
$stmt->execute([$usuario['id']]);
$filhos = $stmt->fetchAll();

$orient = $pdo->prepare("SELECT e.orientacao_casa, e.data_sessao, c.nome
                         FROM evolucoes e JOIN criancas c ON c.id = e.crianca_id
                         WHERE c.responsavel_id = ? AND e.orientacao_casa <> ''
                         ORDER BY e.data_sessao DESC LIMIT 3");
$orient->execute([$usuario['id']]);
$orientacoes = $orient->fetchAll();

$tituloPainel = 'Olá, ' . explode(' ', $usuario['nome'])[0] . '! 💚';
$paginaPainel = 'index.php';
require '../includes/painel_topo.php';
?>

<p class="intro-pais">Aqui você acompanha cada sessão, o progresso e as orientações para fazer em casa.</p>

<?php if (!$filhos): ?>
    <p class="vazio bloco">Ainda não há crianças vinculadas à sua conta. Fale com a Brenda.</p>
<?php endif; ?>

<div class="cartoes">
    <?php foreach ($filhos as $f): ?>
        <a class="cartao cartao-filho" href="crianca.php?id=<?= $f['id'] ?>">
            <div class="ficha-avatar"><?= e(mb_substr($f['nome'], 0, 1)) ?></div>
            <h3><?= e($f['nome']) ?></h3>
            <p><?= idade($f['data_nascimento']) ?> anos · <?= e($f['ano_escolar']) ?></p>
            <div class="numeros-filho">
                <div><b><?= $f['sessoes'] ?></b><small>sessões</small></div>
                <div><b><?= $f['media'] ?: '—' ?></b><small>média ★</small></div>
                <div><b><?= $f['ultima'] ? date('d/m', strtotime($f['ultima'])) : '—' ?></b><small>última</small></div>
            </div>
            <span class="link-mais">Ver evolução completa →</span>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($orientacoes): ?>
    <section class="bloco">
        <h2>🏠 Orientações recentes para casa</h2>
        <?php foreach ($orientacoes as $o): ?>
            <div class="orientacao">
                <b><?= e($o['nome']) ?></b> <small>(<?= dataBR($o['data_sessao']) ?>)</small><br>
                <?= e($o['orientacao_casa']) ?>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<section class="bloco ajuda-pais">
    <h2>Precisa falar com a Brenda?</h2>
    <p>Use o WhatsApp ou a página <a href="../contato.php">Onde me encontrar</a>. Para remarcar, faça um novo
        <a href="../agendar.php">pedido de agendamento</a>.</p>
</section>

<?php require '../includes/painel_rodape.php'; ?>

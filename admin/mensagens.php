<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $id = (int) $_POST['id'];
    if ($_POST['acao'] === 'lida') {
        $pdo->prepare('UPDATE mensagens SET lida = 1 - lida WHERE id = ?')->execute([$id]);
    }
    if ($_POST['acao'] === 'excluir') {
        $pdo->prepare('DELETE FROM mensagens WHERE id = ?')->execute([$id]);
        flash('sucesso', 'Mensagem excluída.');
    }
    ir('mensagens.php');
}

$mensagens = $pdo->query('SELECT * FROM mensagens ORDER BY lida, criado_em DESC')->fetchAll();

$tituloPainel = 'Mensagens';
$paginaPainel = 'mensagens.php';
require '../includes/painel_topo.php';
?>

<?php if (!$mensagens): ?>
    <p class="vazio bloco">Nenhuma mensagem recebida.</p>
<?php endif; ?>

<?php foreach ($mensagens as $m): ?>
    <article class="bloco mensagem <?= $m['lida'] ? 'lida' : 'nao-lida' ?>">
        <div class="bloco-topo">
            <div>
                <h2><?= $m['lida'] ? '' : '🔵 ' ?><?= e($m['assunto']) ?></h2>
                <small><?= e($m['nome']) ?> · <a href="mailto:<?= e($m['email']) ?>?subject=Re: <?= rawurlencode($m['assunto']) ?>"><?= e($m['email']) ?></a> · <?= dataHoraBR($m['criado_em']) ?></small>
            </div>
            <div class="acoes-linha">
                <form method="post">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="acao" value="lida">
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <button class="btn-pequeno"><?= $m['lida'] ? 'Marcar como não lida' : 'Marcar como lida' ?></button>
                </form>
                <form method="post" class="confirmar">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <button class="btn-pequeno btn-perigo">Excluir</button>
                </form>
            </div>
        </div>
        <p><?= nl2br(e($m['mensagem'])) ?></p>
    </article>
<?php endforeach; ?>

<?php require '../includes/painel_rodape.php'; ?>

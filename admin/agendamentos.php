<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

$statusValidos = ['Pendente', 'Confirmado', 'Concluído', 'Cancelado'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $id = (int) $_POST['id'];

    if ($_POST['acao'] === 'status' && in_array($_POST['status'], $statusValidos)) {
        $pdo->prepare('UPDATE agendamentos SET status = ? WHERE id = ?')->execute([$_POST['status'], $id]);
        flash('sucesso', 'Status do agendamento #' . $id . ' alterado para ' . $_POST['status'] . '.');
    }
    if ($_POST['acao'] === 'excluir') {
        $pdo->prepare('DELETE FROM agendamentos WHERE id = ?')->execute([$id]);
        flash('sucesso', 'Agendamento excluído.');
    }
    ir('agendamentos.php' . (!empty($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
}

$filtro = $_GET['status'] ?? '';
$sql = 'SELECT a.*, s.titulo AS servico
        FROM agendamentos a
        LEFT JOIN servicos s ON s.id = a.servico_id';
$params = [];
if (in_array($filtro, $statusValidos)) {
    $sql .= ' WHERE a.status = ?';
    $params[] = $filtro;
}
$sql .= " ORDER BY FIELD(a.status,'Pendente','Confirmado','Concluído','Cancelado'), a.data_preferida";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$agendamentos = $stmt->fetchAll();

$tituloPainel = 'Agendamentos';
$paginaPainel = 'agendamentos.php';
require '../includes/painel_topo.php';
?>

<div class="filtros filtros-esquerda">
    <a class="filtro <?= $filtro === '' ? 'ativo' : '' ?>" href="agendamentos.php">Todos</a>
    <?php foreach ($statusValidos as $st): ?>
        <a class="filtro <?= $filtro === $st ? 'ativo' : '' ?>" href="?status=<?= urlencode($st) ?>"><?= $st ?></a>
    <?php endforeach; ?>
</div>

<?php if (!$agendamentos): ?>
    <p class="vazio bloco">Nenhum agendamento encontrado.</p>
<?php endif; ?>

<div class="cartoes">
    <?php foreach ($agendamentos as $a): ?>
        <article class="cartao">
            <div class="cartao-topo">
                <span class="protocolo">#<?= str_pad($a['id'], 4, '0', STR_PAD_LEFT) ?></span>
                <span class="status status-<?= strtolower(e($a['status'])) ?>"><?= e($a['status']) ?></span>
            </div>
            <h3><?= e($a['nome_crianca']) ?> <small>(<?= $a['idade_crianca'] ?> anos)</small></h3>
            <p class="cartao-servico"><?= e($a['servico'] ?: 'Ainda não sabe / orientação') ?></p>
            <ul class="cartao-dados">
                <li>📅 <?= dataBR($a['data_preferida']) ?> · <?= e($a['periodo']) ?></li>
                <li>👤 <?= e($a['nome_responsavel']) ?></li>
                <li>📞 <a href="https://wa.me/55<?= preg_replace('/\D/', '', $a['telefone']) ?>" target="_blank"><?= e($a['telefone']) ?></a></li>
                <li>✉️ <a href="mailto:<?= e($a['email']) ?>"><?= e($a['email']) ?></a></li>
            </ul>
            <?php if ($a['mensagem']): ?>
                <p class="cartao-msg">"<?= e($a['mensagem']) ?>"</p>
            <?php endif; ?>
            <small class="cartao-quando">Pedido feito em <?= dataHoraBR($a['criado_em']) ?></small>

            <div class="cartao-acoes">
                <form method="post">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="acao" value="status">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <select name="status" onchange="this.form.submit()">
                        <?php foreach ($statusValidos as $st): ?>
                            <option <?= $a['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <form method="post" class="confirmar">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <button class="btn-pequeno btn-perigo">Excluir</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php require '../includes/painel_rodape.php'; ?>

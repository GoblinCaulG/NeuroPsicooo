<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['acao'] === 'excluir') {
    validarCsrf();
    $pdo->prepare('DELETE FROM criancas WHERE id = ?')->execute([(int) $_POST['id']]);
    flash('sucesso', 'Cadastro da criança excluído (as evoluções também foram apagadas).');
    ir('criancas.php');
}

$busca = trim($_GET['busca'] ?? '');
$stmt = $pdo->prepare('SELECT c.*, u.nome AS responsavel, u.telefone,
                              (SELECT COUNT(*) FROM evolucoes e WHERE e.crianca_id = c.id) AS sessoes,
                              (SELECT MAX(data_sessao) FROM evolucoes e WHERE e.crianca_id = c.id) AS ultima
                       FROM criancas c
                       JOIN usuarios u ON u.id = c.responsavel_id
                       WHERE c.nome LIKE ? OR u.nome LIKE ?
                       ORDER BY c.ativo DESC, c.nome');
$stmt->execute(["%$busca%", "%$busca%"]);
$criancas = $stmt->fetchAll();

$tituloPainel = 'Crianças';
$paginaPainel = 'criancas.php';
require '../includes/painel_topo.php';
?>

<div class="barra-acoes">
    <form class="busca" method="get">
        <input type="search" name="busca" value="<?= e($busca) ?>" placeholder="Buscar por criança ou responsável...">
        <button class="btn-pequeno">Buscar</button>
    </form>
    <a class="btn-conheca" href="crianca_form.php">+ Cadastrar criança</a>
</div>

<div class="tabela-rolagem bloco">
    <table class="tabela">
        <thead>
            <tr>
                <th>Criança</th>
                <th>Idade</th>
                <th>Escola / ano</th>
                <th>Responsável</th>
                <th>Sessões</th>
                <th>Situação</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($criancas as $c): ?>
                <tr>
                    <td><b><?= e($c['nome']) ?></b></td>
                    <td><?= idade($c['data_nascimento']) ?> anos</td>
                    <td><?= e($c['escola']) ?><br><small><?= e($c['ano_escolar']) ?></small></td>
                    <td><?= e($c['responsavel']) ?><br><small><?= e($c['telefone']) ?></small></td>
                    <td><?= $c['sessoes'] ?><br><small><?= $c['ultima'] ? 'última: ' . dataBR($c['ultima']) : '' ?></small></td>
                    <td><span class="status <?= $c['ativo'] ? 'status-confirmado' : 'status-cancelado' ?>"><?= $c['ativo'] ? 'Ativa' : 'Inativa' ?></span></td>
                    <td class="acoes">
                        <a class="btn-pequeno btn-verde" href="evolucoes.php?crianca=<?= $c['id'] ?>">📈 Evolução</a>
                        <a class="btn-pequeno" href="crianca_form.php?id=<?= $c['id'] ?>">Editar</a>
                        <form method="post" class="confirmar">
                            <?= campoCsrf() ?>
                            <input type="hidden" name="acao" value="excluir">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button class="btn-pequeno btn-perigo">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$criancas): ?>
                <tr><td colspan="7" class="vazio">Nenhuma criança encontrada.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require '../includes/painel_rodape.php'; ?>

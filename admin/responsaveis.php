<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

$editId = (int) ($_GET['editar'] ?? 0);
$form = ['nome' => '', 'email' => '', 'telefone' => ''];
if ($editId) {
    $s = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? AND tipo = 'responsavel'");
    $s->execute([$editId]);
    $form = $s->fetch() ?: $form;
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();

    if ($_POST['acao'] === 'excluir') {
        $pdo->prepare("DELETE FROM usuarios WHERE id = ? AND tipo = 'responsavel'")->execute([(int) $_POST['id']]);
        flash('sucesso', 'Responsável excluído (e as crianças ligadas a ele).');
        ir('responsaveis.php');
    }

    if ($_POST['acao'] === 'salvar') {
        $form['nome']     = trim($_POST['nome']);
        $form['email']    = trim($_POST['email']);
        $form['telefone'] = trim($_POST['telefone']);
        $senha            = $_POST['senha'];

        if (strlen($form['nome']) < 3)                          $erros[] = 'Informe o nome.';
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
        if (!$editId && strlen($senha) < 6)                     $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';
        if ($editId && $senha !== '' && strlen($senha) < 6)     $erros[] = 'A nova senha precisa ter pelo menos 6 caracteres.';

        $s = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? AND id <> ?');
        $s->execute([$form['email'], $editId]);
        if ($s->fetch()) $erros[] = 'Já existe um usuário com esse e-mail.';

        if (!$erros) {
            if ($editId) {
                $pdo->prepare('UPDATE usuarios SET nome = ?, email = ?, telefone = ? WHERE id = ?')
                    ->execute([$form['nome'], $form['email'], $form['telefone'], $editId]);
                if ($senha !== '') {
                    $pdo->prepare('UPDATE usuarios SET senha = ? WHERE id = ?')
                        ->execute([password_hash($senha, PASSWORD_DEFAULT), $editId]);
                }
                flash('sucesso', 'Dados de ' . $form['nome'] . ' atualizados.');
            } else {
                $pdo->prepare("INSERT INTO usuarios (nome, email, telefone, senha, tipo) VALUES (?, ?, ?, ?, 'responsavel')")
                    ->execute([$form['nome'], $form['email'], $form['telefone'], password_hash($senha, PASSWORD_DEFAULT)]);
                flash('sucesso', $form['nome'] . ' cadastrado! Envie o login: ' . $form['email']);
            }
            ir('responsaveis.php');
        }
    }
}

$responsaveis = $pdo->query("SELECT u.*, (SELECT GROUP_CONCAT(c.nome SEPARATOR ', ') FROM criancas c WHERE c.responsavel_id = u.id) AS filhos
                             FROM usuarios u WHERE u.tipo = 'responsavel' ORDER BY u.nome")->fetchAll();

$tituloPainel = 'Responsáveis';
$paginaPainel = 'responsaveis.php';
require '../includes/painel_topo.php';
?>

<div class="duas-colunas colunas-form">
    <form class="bloco formulario-painel" method="post" action="responsaveis.php<?= $editId ? '?editar=' . $editId : '' ?>">
        <h2><?= $editId ? '✏️ Editar responsável' : '➕ Novo responsável' ?></h2>
        <p class="ajuda">O responsável usa esse e-mail e senha para entrar na Área dos Pais.</p>
        <?php if ($erros): ?>
            <div class="alerta alerta-erro"><?= implode('<br>', array_map('e', $erros)) ?></div>
        <?php endif; ?>
        <?= campoCsrf() ?>
        <input type="hidden" name="acao" value="salvar">
        <label>Nome completo <input type="text" name="nome" value="<?= e($form['nome']) ?>" required></label>
        <label>E-mail (login) <input type="email" name="email" value="<?= e($form['email']) ?>" required></label>
        <label>Telefone <input type="tel" name="telefone" value="<?= e($form['telefone']) ?>"></label>
        <label><?= $editId ? 'Nova senha (deixe em branco para manter)' : 'Senha (mínimo 6 caracteres)' ?>
            <input type="password" name="senha" <?= $editId ? '' : 'required' ?> minlength="6">
        </label>
        <button class="btn-conheca"><?= $editId ? 'Salvar alterações' : 'Cadastrar responsável' ?></button>
        <?php if ($editId): ?><a class="cancelar" href="responsaveis.php">Cancelar</a><?php endif; ?>
    </form>

    <section class="bloco">
        <h2>Responsáveis cadastrados (<?= count($responsaveis) ?>)</h2>
        <div class="tabela-rolagem">
            <table class="tabela">
                <thead><tr><th>Nome</th><th>Contato</th><th>Crianças</th><th>Ações</th></tr></thead>
                <tbody>
                    <?php foreach ($responsaveis as $r): ?>
                        <tr>
                            <td><b><?= e($r['nome']) ?></b></td>
                            <td><?= e($r['email']) ?><br><small><?= e($r['telefone']) ?></small></td>
                            <td><?= e($r['filhos'] ?: '—') ?></td>
                            <td class="acoes">
                                <a class="btn-pequeno" href="?editar=<?= $r['id'] ?>">Editar</a>
                                <form method="post" class="confirmar">
                                    <?= campoCsrf() ?>
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                    <button class="btn-pequeno btn-perigo">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php require '../includes/painel_rodape.php'; ?>

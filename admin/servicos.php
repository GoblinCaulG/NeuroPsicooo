<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

$editId = (int) ($_GET['editar'] ?? 0);
$form = ['titulo' => '', 'resumo' => '', 'descricao' => '', 'duracao' => '', 'para_quem' => '', 'ordem' => 0, 'ativo' => 1];
if ($editId) {
    $s = $pdo->prepare('SELECT * FROM servicos WHERE id = ?');
    $s->execute([$editId]);
    $form = $s->fetch() ?: $form;
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $id = (int) ($_POST['id'] ?? 0);

    if ($_POST['acao'] === 'excluir') {
        $pdo->prepare('DELETE FROM servicos WHERE id = ?')->execute([$id]);
        flash('sucesso', 'Serviço excluído.');
        ir('servicos.php');
    }
    if ($_POST['acao'] === 'alternar') {
        $pdo->prepare('UPDATE servicos SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
        flash('sucesso', 'Visibilidade do serviço alterada.');
        ir('servicos.php');
    }
    if ($_POST['acao'] === 'salvar') {
        foreach (['titulo', 'resumo', 'descricao', 'duracao', 'para_quem'] as $c) $form[$c] = trim($_POST[$c]);
        $form['ordem'] = (int) $_POST['ordem'];
        $form['ativo'] = isset($_POST['ativo']) ? 1 : 0;

        if (strlen($form['titulo']) < 3)     $erros[] = 'Informe o título.';
        if (strlen($form['resumo']) < 5)     $erros[] = 'Informe um resumo.';
        if (strlen($form['descricao']) < 10) $erros[] = 'Informe a descrição.';

        if (!$erros) {
            $v = [$form['titulo'], $form['resumo'], $form['descricao'], $form['duracao'], $form['para_quem'], $form['ordem'], $form['ativo']];
            if ($editId) {
                $v[] = $editId;
                $pdo->prepare('UPDATE servicos SET titulo=?, resumo=?, descricao=?, duracao=?, para_quem=?, ordem=?, ativo=? WHERE id=?')->execute($v);
                flash('sucesso', 'Serviço atualizado!');
            } else {
                $pdo->prepare('INSERT INTO servicos (titulo, resumo, descricao, duracao, para_quem, ordem, ativo) VALUES (?,?,?,?,?,?,?)')->execute($v);
                flash('sucesso', 'Serviço cadastrado! Já aparece no site.');
            }
            ir('servicos.php');
        }
    }
}

$servicos = $pdo->query('SELECT * FROM servicos ORDER BY ordem, id')->fetchAll();

$tituloPainel = 'Serviços';
$paginaPainel = 'servicos.php';
require '../includes/painel_topo.php';
?>

<div class="duas-colunas colunas-form">
    <form class="bloco formulario-painel" method="post" action="servicos.php<?= $editId ? '?editar=' . $editId : '' ?>">
        <h2><?= $editId ? '✏️ Editar serviço' : '➕ Novo serviço' ?></h2>
        <?php if ($erros): ?><div class="alerta alerta-erro"><?= implode('<br>', array_map('e', $erros)) ?></div><?php endif; ?>
        <?= campoCsrf() ?>
        <input type="hidden" name="acao" value="salvar">
        <label>Título <input type="text" name="titulo" value="<?= e($form['titulo']) ?>" required></label>
        <label>Resumo (aparece no card) <input type="text" name="resumo" maxlength="200" value="<?= e($form['resumo']) ?>" required></label>
        <label>Descrição completa <textarea name="descricao" rows="5" required><?= e($form['descricao']) ?></textarea></label>
        <div class="linha-form">
            <label>Duração <input type="text" name="duracao" value="<?= e($form['duracao']) ?>"></label>
            <label>Ordem <input type="number" name="ordem" value="<?= e($form['ordem']) ?>"></label>
        </div>
        <label>Para quem <input type="text" name="para_quem" value="<?= e($form['para_quem']) ?>"></label>
        <label class="check"><input type="checkbox" name="ativo" <?= $form['ativo'] ? 'checked' : '' ?>> Mostrar no site</label>
        <button class="btn-conheca"><?= $editId ? 'Salvar alterações' : 'Cadastrar serviço' ?></button>
        <?php if ($editId): ?><a class="cancelar" href="servicos.php">Cancelar</a><?php endif; ?>
    </form>

    <section class="bloco">
        <h2>Serviços cadastrados</h2>
        <?php foreach ($servicos as $s): ?>
            <div class="item-conteudo <?= $s['ativo'] ? '' : 'oculto' ?>">
                <div>
                    <b><?= $s['ordem'] ?>. <?= e($s['titulo']) ?></b>
                    <?php if (!$s['ativo']): ?><span class="status status-cancelado">Oculto</span><?php endif; ?>
                    <p><?= e($s['resumo']) ?></p>
                </div>
                <div class="acoes">
                    <a class="btn-pequeno" href="?editar=<?= $s['id'] ?>">Editar</a>
                    <form method="post">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="acao" value="alternar"><input type="hidden" name="id" value="<?= $s['id'] ?>">
                        <button class="btn-pequeno"><?= $s['ativo'] ? 'Ocultar' : 'Mostrar' ?></button>
                    </form>
                    <form method="post" class="confirmar">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= $s['id'] ?>">
                        <button class="btn-pequeno btn-perigo">Excluir</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>

<?php require '../includes/painel_rodape.php'; ?>

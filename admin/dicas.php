<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

$categorias = ['Rotina', 'Leitura', 'Brincadeiras', 'Atenção', 'Emoções', 'Escola'];

$editId = (int) ($_GET['editar'] ?? 0);
$form = ['titulo' => '', 'categoria' => '', 'resumo' => '', 'conteudo' => '', 'publicado' => 1];
if ($editId) {
    $s = $pdo->prepare('SELECT * FROM dicas WHERE id = ?');
    $s->execute([$editId]);
    $form = $s->fetch() ?: $form;
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $id = (int) ($_POST['id'] ?? 0);

    if ($_POST['acao'] === 'excluir') {
        $pdo->prepare('DELETE FROM dicas WHERE id = ?')->execute([$id]);
        flash('sucesso', 'Dica excluída.');
        ir('dicas.php');
    }
    if ($_POST['acao'] === 'alternar') {
        $pdo->prepare('UPDATE dicas SET publicado = 1 - publicado WHERE id = ?')->execute([$id]);
        flash('sucesso', 'Visibilidade da dica alterada.');
        ir('dicas.php');
    }
    if ($_POST['acao'] === 'salvar') {
        foreach (['titulo', 'categoria', 'resumo', 'conteudo'] as $c) $form[$c] = trim($_POST[$c]);
        $form['publicado'] = isset($_POST['publicado']) ? 1 : 0;

        if (strlen($form['titulo']) < 3)               $erros[] = 'Informe o título.';
        if (!in_array($form['categoria'], $categorias)) $erros[] = 'Escolha a categoria.';
        if (strlen($form['resumo']) < 5)               $erros[] = 'Informe o resumo.';
        if (strlen($form['conteudo']) < 10)            $erros[] = 'Escreva o conteúdo da dica.';

        if (!$erros) {
            $v = [$form['titulo'], $form['categoria'], $form['resumo'], $form['conteudo'], $form['publicado']];
            if ($editId) {
                $v[] = $editId;
                $pdo->prepare('UPDATE dicas SET titulo=?, categoria=?, resumo=?, conteudo=?, publicado=? WHERE id=?')->execute($v);
                flash('sucesso', 'Dica atualizada!');
            } else {
                $pdo->prepare('INSERT INTO dicas (titulo, categoria, resumo, conteudo, publicado) VALUES (?,?,?,?,?)')->execute($v);
                flash('sucesso', 'Dica publicada! Já aparece no site.');
            }
            ir('dicas.php');
        }
    }
}

$dicas = $pdo->query('SELECT * FROM dicas ORDER BY criado_em DESC, id DESC')->fetchAll();

$tituloPainel = 'Dicas e recursos';
$paginaPainel = 'dicas.php';
require '../includes/painel_topo.php';
?>

<div class="duas-colunas colunas-form">
    <form class="bloco formulario-painel" method="post" action="dicas.php<?= $editId ? '?editar=' . $editId : '' ?>">
        <h2><?= $editId ? '✏️ Editar dica' : '➕ Nova dica' ?></h2>
        <?php if ($erros): ?><div class="alerta alerta-erro"><?= implode('<br>', array_map('e', $erros)) ?></div><?php endif; ?>
        <?= campoCsrf() ?>
        <input type="hidden" name="acao" value="salvar">
        <label>Título <input type="text" name="titulo" value="<?= e($form['titulo']) ?>" required></label>
        <label>Categoria
            <select name="categoria" required>
                <option value="">Selecione...</option>
                <?php foreach ($categorias as $c): ?>
                    <option <?= $form['categoria'] === $c ? 'selected' : '' ?>><?= $c ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Resumo <input type="text" name="resumo" maxlength="220" value="<?= e($form['resumo']) ?>" required></label>
        <label>Conteúdo completo <textarea name="conteudo" rows="6" required><?= e($form['conteudo']) ?></textarea></label>
        <label class="check"><input type="checkbox" name="publicado" <?= $form['publicado'] ? 'checked' : '' ?>> Publicar no site</label>
        <button class="btn-conheca"><?= $editId ? 'Salvar alterações' : 'Publicar dica' ?></button>
        <?php if ($editId): ?><a class="cancelar" href="dicas.php">Cancelar</a><?php endif; ?>
    </form>

    <section class="bloco">
        <h2>Dicas cadastradas (<?= count($dicas) ?>)</h2>
        <?php foreach ($dicas as $d): ?>
            <div class="item-conteudo <?= $d['publicado'] ? '' : 'oculto' ?>">
                <div>
                    <span class="etiqueta"><?= e($d['categoria']) ?></span>
                    <?php if (!$d['publicado']): ?><span class="status status-cancelado">Rascunho</span><?php endif; ?>
                    <b class="bloco-texto"><?= e($d['titulo']) ?></b>
                    <p><?= e($d['resumo']) ?></p>
                </div>
                <div class="acoes">
                    <a class="btn-pequeno" href="?editar=<?= $d['id'] ?>">Editar</a>
                    <form method="post">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="acao" value="alternar"><input type="hidden" name="id" value="<?= $d['id'] ?>">
                        <button class="btn-pequeno"><?= $d['publicado'] ? 'Ocultar' : 'Publicar' ?></button>
                    </form>
                    <form method="post" class="confirmar">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= $d['id'] ?>">
                        <button class="btn-pequeno btn-perigo">Excluir</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>

<?php require '../includes/painel_rodape.php'; ?>

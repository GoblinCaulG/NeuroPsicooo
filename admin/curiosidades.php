<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

$tipos = ['Mito', 'Verdade', 'Curiosidade'];

$editId = (int) ($_GET['editar'] ?? 0);
$form = ['tipo' => '', 'afirmacao' => '', 'explicacao' => '', 'publicado' => 1];
if ($editId) {
    $s = $pdo->prepare('SELECT * FROM curiosidades WHERE id = ?');
    $s->execute([$editId]);
    $form = $s->fetch() ?: $form;
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $id = (int) ($_POST['id'] ?? 0);

    if ($_POST['acao'] === 'excluir') {
        $pdo->prepare('DELETE FROM curiosidades WHERE id = ?')->execute([$id]);
        flash('sucesso', 'Curiosidade excluída.');
        ir('curiosidades.php');
    }
    if ($_POST['acao'] === 'alternar') {
        $pdo->prepare('UPDATE curiosidades SET publicado = 1 - publicado WHERE id = ?')->execute([$id]);
        flash('sucesso', 'Visibilidade alterada.');
        ir('curiosidades.php');
    }
    if ($_POST['acao'] === 'salvar') {
        $form['tipo']       = $_POST['tipo'];
        $form['afirmacao']  = trim($_POST['afirmacao']);
        $form['explicacao'] = trim($_POST['explicacao']);
        $form['publicado']  = isset($_POST['publicado']) ? 1 : 0;

        if (!in_array($form['tipo'], $tipos))  $erros[] = 'Escolha o tipo.';
        if (strlen($form['afirmacao']) < 5)    $erros[] = 'Escreva a afirmação.';
        if (strlen($form['explicacao']) < 10)  $erros[] = 'Escreva a explicação.';

        if (!$erros) {
            $v = [$form['tipo'], $form['afirmacao'], $form['explicacao'], $form['publicado']];
            if ($editId) {
                $v[] = $editId;
                $pdo->prepare('UPDATE curiosidades SET tipo=?, afirmacao=?, explicacao=?, publicado=? WHERE id=?')->execute($v);
                flash('sucesso', 'Curiosidade atualizada!');
            } else {
                $pdo->prepare('INSERT INTO curiosidades (tipo, afirmacao, explicacao, publicado) VALUES (?,?,?,?)')->execute($v);
                flash('sucesso', 'Curiosidade cadastrada!');
            }
            ir('curiosidades.php');
        }
    }
}

$itens = $pdo->query('SELECT * FROM curiosidades ORDER BY id DESC')->fetchAll();

$tituloPainel = 'Curiosidades (mitos e verdades)';
$paginaPainel = 'curiosidades.php';
require '../includes/painel_topo.php';
?>

<div class="duas-colunas colunas-form">
    <form class="bloco formulario-painel" method="post" action="curiosidades.php<?= $editId ? '?editar=' . $editId : '' ?>">
        <h2><?= $editId ? '✏️ Editar' : '➕ Nova curiosidade' ?></h2>
        <?php if ($erros): ?><div class="alerta alerta-erro"><?= implode('<br>', array_map('e', $erros)) ?></div><?php endif; ?>
        <?= campoCsrf() ?>
        <input type="hidden" name="acao" value="salvar">
        <label>Tipo
            <select name="tipo" required>
                <option value="">Selecione...</option>
                <?php foreach ($tipos as $t): ?>
                    <option <?= $form['tipo'] === $t ? 'selected' : '' ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Afirmação (frente do cartão) <input type="text" name="afirmacao" maxlength="200" value="<?= e($form['afirmacao']) ?>" required></label>
        <label>Explicação (verso do cartão) <textarea name="explicacao" rows="4" required><?= e($form['explicacao']) ?></textarea></label>
        <label class="check"><input type="checkbox" name="publicado" <?= $form['publicado'] ? 'checked' : '' ?>> Publicar no site</label>
        <button class="btn-conheca"><?= $editId ? 'Salvar alterações' : 'Cadastrar' ?></button>
        <?php if ($editId): ?><a class="cancelar" href="curiosidades.php">Cancelar</a><?php endif; ?>
    </form>

    <section class="bloco">
        <h2>Cadastradas (<?= count($itens) ?>)</h2>
        <?php foreach ($itens as $c): ?>
            <div class="item-conteudo <?= $c['publicado'] ? '' : 'oculto' ?>">
                <div>
                    <span class="status status-<?= $c['tipo'] === 'Mito' ? 'cancelado' : ($c['tipo'] === 'Verdade' ? 'confirmado' : 'pendente') ?>"><?= e($c['tipo']) ?></span>
                    <b class="bloco-texto"><?= e($c['afirmacao']) ?></b>
                    <p><?= e($c['explicacao']) ?></p>
                </div>
                <div class="acoes">
                    <a class="btn-pequeno" href="?editar=<?= $c['id'] ?>">Editar</a>
                    <form method="post">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="acao" value="alternar"><input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button class="btn-pequeno"><?= $c['publicado'] ? 'Ocultar' : 'Publicar' ?></button>
                    </form>
                    <form method="post" class="confirmar">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button class="btn-pequeno btn-perigo">Excluir</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>

<?php require '../includes/painel_rodape.php'; ?>

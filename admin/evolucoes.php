<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

$areas = ['Atenção', 'Memória', 'Linguagem', 'Leitura e escrita', 'Raciocínio lógico',
          'Coordenação motora', 'Comportamento', 'Socioemocional'];

$criancaId = (int) ($_GET['crianca'] ?? 0);
$stmt = $pdo->prepare('SELECT c.*, u.nome AS responsavel, u.email, u.telefone
                       FROM criancas c JOIN usuarios u ON u.id = c.responsavel_id
                       WHERE c.id = ?');
$stmt->execute([$criancaId]);
$crianca = $stmt->fetch();
if (!$crianca) {
    flash('erro', 'Escolha uma criança na lista.');
    ir('criancas.php');
}

$editId = (int) ($_GET['editar'] ?? 0);
$form = ['data_sessao' => date('Y-m-d'), 'area' => '', 'titulo' => '', 'descricao' => '', 'progresso' => 3, 'orientacao_casa' => ''];
if ($editId) {
    $s = $pdo->prepare('SELECT * FROM evolucoes WHERE id = ? AND crianca_id = ?');
    $s->execute([$editId, $criancaId]);
    $form = $s->fetch() ?: $form;
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $acao = $_POST['acao'];

    if ($acao === 'excluir') {
        $pdo->prepare('DELETE FROM evolucoes WHERE id = ? AND crianca_id = ?')->execute([(int) $_POST['id'], $criancaId]);
        flash('sucesso', 'Registro de sessão excluído.');
        ir('evolucoes.php?crianca=' . $criancaId);
    }

    if ($acao === 'salvar') {
        foreach (array_keys($form) as $campo) {
            if (isset($_POST[$campo])) $form[$campo] = trim($_POST[$campo]);
        }
        $form['progresso'] = max(1, min(5, (int) $form['progresso']));

        if (!in_array($form['area'], $areas))  $erros[] = 'Escolha a área trabalhada.';
        if (strlen($form['titulo']) < 3)       $erros[] = 'Informe o título da sessão.';
        if (strlen($form['descricao']) < 10)   $erros[] = 'Descreva o que foi feito na sessão.';
        if (!$form['data_sessao'])             $erros[] = 'Informe a data.';

        if (!$erros) {
            $valores = [$form['data_sessao'], $form['area'], $form['titulo'], $form['descricao'], $form['progresso'], $form['orientacao_casa']];
            if ($editId) {
                $valores[] = $editId;
                $valores[] = $criancaId;
                $pdo->prepare('UPDATE evolucoes SET data_sessao=?, area=?, titulo=?, descricao=?, progresso=?, orientacao_casa=?
                               WHERE id=? AND crianca_id=?')->execute($valores);
                flash('sucesso', 'Sessão atualizada!');
            } else {
                $valores[] = $criancaId;
                $pdo->prepare('INSERT INTO evolucoes (data_sessao, area, titulo, descricao, progresso, orientacao_casa, crianca_id)
                               VALUES (?, ?, ?, ?, ?, ?, ?)')->execute($valores);
                flash('sucesso', 'Sessão registrada! A família já pode ver na Área dos Pais.');
            }
            ir('evolucoes.php?crianca=' . $criancaId);
        }
    }
}

$s = $pdo->prepare('SELECT * FROM evolucoes WHERE crianca_id = ? ORDER BY data_sessao DESC, id DESC');
$s->execute([$criancaId]);
$evolucoes = $s->fetchAll();

$tituloPainel = 'Evolução de ' . $crianca['nome'];
$paginaPainel = 'criancas.php';
require '../includes/painel_topo.php';
?>

<a class="voltar" href="criancas.php">← Voltar para a lista de crianças</a>

<section class="bloco ficha">
    <div class="ficha-avatar"><?= e(mb_substr($crianca['nome'], 0, 1)) ?></div>
    <div class="ficha-dados">
        <h2><?= e($crianca['nome']) ?></h2>
        <p><?= idade($crianca['data_nascimento']) ?> anos · nasceu em <?= dataBR($crianca['data_nascimento']) ?>
            · <?= e($crianca['ano_escolar']) ?> · <?= e($crianca['escola']) ?></p>
        <p>Responsável: <b><?= e($crianca['responsavel']) ?></b> · <?= e($crianca['telefone']) ?> · <?= e($crianca['email']) ?></p>
        <?php if ($crianca['queixa']): ?><p><b>Queixa:</b> <?= e($crianca['queixa']) ?></p><?php endif; ?>
        <?php if ($crianca['observacoes']): ?><p><b>Observações:</b> <?= e($crianca['observacoes']) ?></p><?php endif; ?>
    </div>
    <a class="btn-pequeno" href="crianca_form.php?id=<?= $crianca['id'] ?>">Editar ficha</a>
</section>

<div class="duas-colunas">
    <form class="bloco formulario-painel" method="post" id="form-sessao">
        <h2><?= $editId ? '✏️ Editar sessão' : '➕ Registrar nova sessão' ?></h2>
        <?php if ($erros): ?>
            <div class="alerta alerta-erro"><?= implode('<br>', array_map('e', $erros)) ?></div>
        <?php endif; ?>
        <?= campoCsrf() ?>
        <input type="hidden" name="acao" value="salvar">

        <div class="linha-form">
            <label>Data
                <input type="date" name="data_sessao" value="<?= e($form['data_sessao']) ?>" required>
            </label>
            <label>Área trabalhada
                <select name="area" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($areas as $a): ?>
                        <option <?= $form['area'] === $a ? 'selected' : '' ?>><?= $a ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <label>Título da sessão
            <input type="text" name="titulo" value="<?= e($form['titulo']) ?>" placeholder="Ex: Jogo da memória com tempo" required>
        </label>
        <label>O que foi trabalhado / como a criança respondeu
            <textarea name="descricao" rows="4" required><?= e($form['descricao']) ?></textarea>
        </label>
        <div class="campo">Progresso nesta sessão
            <div class="nota-estrelas">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" name="progresso" id="p<?= $i ?>" value="<?= $i ?>" <?= (int) $form['progresso'] === $i ? 'checked' : '' ?>>
                    <label for="p<?= $i ?>" title="<?= $i ?> de 5">★</label>
                <?php endfor; ?>
            </div>
        </div>
        <label>Orientação para fazer em casa (aparece para os pais)
            <textarea name="orientacao_casa" rows="2"><?= e($form['orientacao_casa']) ?></textarea>
        </label>
        <button class="btn-conheca"><?= $editId ? 'Salvar alterações' : 'Registrar sessão' ?></button>
        <?php if ($editId): ?><a class="cancelar" href="evolucoes.php?crianca=<?= $criancaId ?>">Cancelar</a><?php endif; ?>
    </form>

    <section class="bloco">
        <h2>📈 Histórico (<?= count($evolucoes) ?> sessões)</h2>
        <?php if (!$evolucoes): ?><p class="vazio">Nenhuma sessão registrada ainda.</p><?php endif; ?>
        <div class="timeline">
            <?php foreach ($evolucoes as $ev): ?>
                <div class="timeline-item">
                    <div class="timeline-topo">
                        <b><?= dataBR($ev['data_sessao']) ?></b>
                        <span class="etiqueta"><?= e($ev['area']) ?></span>
                        <span class="estrelas"><?= str_repeat('★', $ev['progresso']) . str_repeat('☆', 5 - $ev['progresso']) ?></span>
                    </div>
                    <h3><?= e($ev['titulo']) ?></h3>
                    <p><?= nl2br(e($ev['descricao'])) ?></p>
                    <?php if ($ev['orientacao_casa']): ?>
                        <p class="orientacao">🏠 <?= e($ev['orientacao_casa']) ?></p>
                    <?php endif; ?>
                    <div class="acoes-linha">
                        <a class="btn-pequeno" href="?crianca=<?= $criancaId ?>&editar=<?= $ev['id'] ?>#form-sessao">Editar</a>
                        <form method="post" class="confirmar">
                            <?= campoCsrf() ?>
                            <input type="hidden" name="acao" value="excluir">
                            <input type="hidden" name="id" value="<?= $ev['id'] ?>">
                            <button class="btn-pequeno btn-perigo">Excluir</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php require '../includes/painel_rodape.php'; ?>

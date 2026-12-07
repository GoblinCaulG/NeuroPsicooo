<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

$id = (int) ($_GET['id'] ?? 0);
$crianca = [
    'responsavel_id' => '', 'nome' => '', 'data_nascimento' => '', 'escola' => '',
    'ano_escolar' => '', 'queixa' => '', 'observacoes' => '', 'ativo' => 1,
];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM criancas WHERE id = ?');
    $stmt->execute([$id]);
    $crianca = $stmt->fetch();
    if (!$crianca) {
        flash('erro', 'Criança não encontrada.');
        ir('criancas.php');
    }
}

$responsaveis = $pdo->query("SELECT id, nome FROM usuarios WHERE tipo = 'responsavel' ORDER BY nome")->fetchAll();
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    foreach (array_keys($crianca) as $campo) {
        if ($campo !== 'id' && $campo !== 'criado_em') {
            $crianca[$campo] = trim($_POST[$campo] ?? '');
        }
    }
    $crianca['ativo'] = isset($_POST['ativo']) ? 1 : 0;

    if (strlen($crianca['nome']) < 2)       $erros[] = 'Informe o nome da criança.';
    if (!$crianca['responsavel_id'])        $erros[] = 'Escolha o responsável.';
    if (!$crianca['data_nascimento'] || $crianca['data_nascimento'] > date('Y-m-d'))
        $erros[] = 'Informe uma data de nascimento válida.';

    if (!$erros) {
        $valores = [
            $crianca['responsavel_id'], $crianca['nome'], $crianca['data_nascimento'], $crianca['escola'],
            $crianca['ano_escolar'], $crianca['queixa'], $crianca['observacoes'], $crianca['ativo'],
        ];
        if ($id) {
            $sql = 'UPDATE criancas SET responsavel_id=?, nome=?, data_nascimento=?, escola=?, ano_escolar=?,
                    queixa=?, observacoes=?, ativo=? WHERE id=?';
            $valores[] = $id;
            $pdo->prepare($sql)->execute($valores);
            flash('sucesso', 'Dados de ' . $crianca['nome'] . ' atualizados!');
        } else {
            $sql = 'INSERT INTO criancas (responsavel_id, nome, data_nascimento, escola, ano_escolar, queixa, observacoes, ativo)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
            $pdo->prepare($sql)->execute($valores);
            flash('sucesso', $crianca['nome'] . ' foi cadastrado(a) com sucesso!');
        }
        ir('criancas.php');
    }
}

$tituloPainel = $id ? 'Editar criança' : 'Cadastrar criança';
$paginaPainel = 'criancas.php';
require '../includes/painel_topo.php';
?>

<a class="voltar" href="criancas.php">← Voltar para a lista</a>

<form class="formulario formulario-painel" method="post">
    <?php if ($erros): ?>
        <div class="alerta alerta-erro"><?= implode('<br>', array_map('e', $erros)) ?></div>
    <?php endif; ?>
    <?= campoCsrf() ?>

    <h3 class="form-titulo">🧒 Dados da criança</h3>
    <div class="linha-form">
        <label>Nome completo
            <input type="text" name="nome" value="<?= e($crianca['nome']) ?>" required>
        </label>
        <label>Data de nascimento
            <input type="date" name="data_nascimento" max="<?= date('Y-m-d') ?>" value="<?= e($crianca['data_nascimento']) ?>" required>
        </label>
    </div>
    <div class="linha-form">
        <label>Escola
            <input type="text" name="escola" value="<?= e($crianca['escola']) ?>">
        </label>
        <label>Ano escolar
            <input type="text" name="ano_escolar" value="<?= e($crianca['ano_escolar']) ?>" placeholder="Ex: 2º ano do Ensino Fundamental">
        </label>
    </div>

    <label>Responsável
        <select name="responsavel_id" required>
            <option value="">Selecione...</option>
            <?php foreach ($responsaveis as $r): ?>
                <option value="<?= $r['id'] ?>" <?= $crianca['responsavel_id'] == $r['id'] ? 'selected' : '' ?>><?= e($r['nome']) ?></option>
            <?php endforeach; ?>
        </select>
        <small class="ajuda">Não está na lista? <a href="responsaveis.php">Cadastre o responsável primeiro</a>.</small>
    </label>

    <h3 class="form-titulo">📋 Informações clínicas</h3>
    <label>Queixa principal (motivo da procura)
        <textarea name="queixa" rows="3"><?= e($crianca['queixa']) ?></textarea>
    </label>
    <label>Observações (interesses, comportamento, o que funciona bem...)
        <textarea name="observacoes" rows="3"><?= e($crianca['observacoes']) ?></textarea>
    </label>
    <label class="check">
        <input type="checkbox" name="ativo" <?= $crianca['ativo'] ? 'checked' : '' ?>> Em atendimento (ativa)
    </label>

    <button class="btn-conheca" type="submit"><?= $id ? 'Salvar alterações' : 'Cadastrar criança' ?></button>
</form>

<?php require '../includes/painel_rodape.php'; ?>

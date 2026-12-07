<?php
require_once 'includes/funcoes.php';
require_once 'config/conexao.php';

$servicos = $pdo->query('SELECT id, titulo FROM servicos WHERE ativo = 1 ORDER BY ordem')->fetchAll();

$erros = [];
$protocolo = null;
$dados = [
    'nome_responsavel' => '', 'email' => '', 'telefone' => '', 'nome_crianca' => '',
    'idade_crianca' => '', 'servico_id' => $_GET['servico'] ?? '', 'data_preferida' => '',
    'periodo' => 'Manhã', 'mensagem' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    foreach ($dados as $campo => $v) {
        $dados[$campo] = trim($_POST[$campo] ?? '');
    }

    if (strlen($dados['nome_responsavel']) < 3)                 $erros[] = 'Informe o nome do responsável.';
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL))     $erros[] = 'Informe um e-mail válido.';
    if (strlen(preg_replace('/\D/', '', $dados['telefone'])) < 10) $erros[] = 'Informe um telefone com DDD.';
    if (strlen($dados['nome_crianca']) < 2)                     $erros[] = 'Informe o nome da criança.';
    $idade = (int) $dados['idade_crianca'];
    if ($idade < 1 || $idade > 17)                               $erros[] = 'A idade da criança deve ser entre 1 e 17 anos.';
    if (!in_array($dados['periodo'], ['Manhã', 'Tarde']))        $erros[] = 'Escolha o período.';

    $data = DateTime::createFromFormat('Y-m-d', $dados['data_preferida']);
    if (!$data || $data <= new DateTime('today')) {
        $erros[] = 'Escolha uma data a partir de amanhã.';
    } elseif ($data->format('N') >= 6) {
        $erros[] = 'Atendimento apenas de segunda a sexta.';
    }

    $servicoId = $dados['servico_id'] !== '' ? (int) $dados['servico_id'] : null;

    if (!$erros) {
        $sql = 'INSERT INTO agendamentos
                (nome_responsavel, email, telefone, nome_crianca, idade_crianca, servico_id, data_preferida, periodo, mensagem)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $pdo->prepare($sql)->execute([
            $dados['nome_responsavel'], $dados['email'], $dados['telefone'], $dados['nome_crianca'],
            $idade, $servicoId, $dados['data_preferida'], $dados['periodo'], $dados['mensagem'],
        ]);

        $protocolo = $pdo->lastInsertId();
    }
}

$titulo = 'Agende um contato';
$paginaAtual = '';
require 'includes/cabecalho.php';
?>

<section class="banner">
    <img src="icons/AgendeUmContato.png" alt="" width="44">
    <h1>Agende um contato</h1>
    <p>Preencha o formulário e eu retorno para confirmar o melhor horário.</p>
</section>

<section class="secao">
    <?php if ($protocolo): ?>
        <div class="sucesso-agendamento">
            <p class="sucesso-icone">💚</p>
            <h2>Pedido enviado com sucesso!</h2>
            <p>Número do seu pedido: <b>#<?= str_pad($protocolo, 4, '0', STR_PAD_LEFT) ?></b></p>
            <p>Entrarei em contato pelo telefone <b><?= e($dados['telefone']) ?></b> para confirmar
                o atendimento de <b><?= e($dados['nome_crianca']) ?></b>
                no dia <b><?= dataBR($dados['data_preferida']) ?></b> (<?= e($dados['periodo']) ?>).</p>
            <a class="btn-conheca" href="index.php">Voltar para o início</a>
        </div>
    <?php else: ?>

        <form class="formulario" method="post" action="agendar.php">
            <?php if ($erros): ?>
                <div class="alerta alerta-erro"><b>Confira os campos:</b><br><?= implode('<br>', array_map('e', $erros)) ?></div>
            <?php endif; ?>
            <?= campoCsrf() ?>

            <h3 class="form-titulo">👤 Dados do responsável</h3>
            <label>Nome completo
                <input type="text" name="nome_responsavel" value="<?= e($dados['nome_responsavel']) ?>" required>
            </label>
            <div class="linha-form">
                <label>E-mail
                    <input type="email" name="email" value="<?= e($dados['email']) ?>" required>
                </label>
                <label>Telefone / WhatsApp
                    <input type="tel" name="telefone" value="<?= e($dados['telefone']) ?>" placeholder="(34) 99999-0000" required>
                </label>
            </div>

            <h3 class="form-titulo">🧒 Dados da criança</h3>
            <div class="linha-form">
                <label>Nome da criança
                    <input type="text" name="nome_crianca" value="<?= e($dados['nome_crianca']) ?>" required>
                </label>
                <label>Idade
                    <input type="number" name="idade_crianca" min="1" max="17" value="<?= e($dados['idade_crianca']) ?>" required>
                </label>
            </div>

            <h3 class="form-titulo">📅 Atendimento</h3>
            <label>Serviço de interesse
                <select name="servico_id">
                    <option value="">Ainda não sei / quero orientação</option>
                    <?php foreach ($servicos as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= $dados['servico_id'] == $s['id'] ? 'selected' : '' ?>>
                            <?= e($s['titulo']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="linha-form">
                <label>Data de preferência (seg. a sex.)
                    <input type="date" name="data_preferida" min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                           value="<?= e($dados['data_preferida']) ?>" required>
                </label>
                <label>Período
                    <select name="periodo">
                        <option <?= $dados['periodo'] === 'Manhã' ? 'selected' : '' ?>>Manhã</option>
                        <option <?= $dados['periodo'] === 'Tarde' ? 'selected' : '' ?>>Tarde</option>
                    </select>
                </label>
            </div>
            <label>Conte um pouco sobre o que está acontecendo (opcional)
                <textarea name="mensagem" rows="4"><?= e($dados['mensagem']) ?></textarea>
            </label>

            <button type="submit" class="btn-conheca">Enviar pedido de agendamento →</button>
        </form>
    <?php endif; ?>
</section>

<?php require 'includes/rodape.php'; ?>

<?php
require_once 'includes/funcoes.php';
require_once 'config/conexao.php';

$erros = [];
$dados = ['nome' => '', 'email' => '', 'assunto' => '', 'mensagem' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    foreach ($dados as $campo => $v) {
        $dados[$campo] = trim($_POST[$campo] ?? '');
    }

    if (strlen($dados['nome']) < 3)                          $erros[] = 'Informe seu nome.';
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) $erros[] = 'Informe um e-mail válido.';
    if ($dados['assunto'] === '')                            $erros[] = 'Informe o assunto.';
    if (strlen($dados['mensagem']) < 10)                     $erros[] = 'Escreva uma mensagem (mínimo 10 caracteres).';

    if (!$erros) {
        $sql = 'INSERT INTO mensagens (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)';
        $pdo->prepare($sql)->execute([$dados['nome'], $dados['email'], $dados['assunto'], $dados['mensagem']]);

        flash('sucesso', 'Mensagem enviada! Responderei em breve. 💚');
        ir('contato.php');
    }
}

$titulo = 'Onde me encontrar';
$paginaAtual = 'contato.php';
require 'includes/cabecalho.php';

$enderecoCompleto = $config['endereco'] . ', ' . $config['cidade'];
?>

<section class="banner">
    <img src="icons/OndeMeEncontrar.png" alt="" width="44">
    <h1>Onde me encontrar</h1>
    <p>Endereço, contato e como chegar.</p>
</section>

<section class="secao contato">
    <div class="contato-info">
        <div class="info-item">
            <span>📍</span>
            <div><h3>Endereço</h3><p><?= e($config['endereco']) ?><br><?= e($config['cidade']) ?></p></div>
        </div>
        <div class="info-item">
            <span>📞</span>
            <div><h3>Telefone / WhatsApp</h3>
                <p><a href="https://wa.me/<?= e($config['whatsapp']) ?>" target="_blank"><?= e($config['telefone']) ?></a></p>
            </div>
        </div>
        <div class="info-item">
            <span>✉️</span>
            <div><h3>E-mail</h3><p><a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a></p></div>
        </div>
        <div class="info-item">
            <span>📷</span>
            <div><h3>Instagram</h3><p><?= e($config['instagram']) ?></p></div>
        </div>
        <div class="info-item">
            <span>🕘</span>
            <div><h3>Horário de atendimento</h3><p><?= e($config['horario']) ?></p></div>
        </div>
    </div>

    <div class="mapa">
        <div class="mapa-caixa">
            <span>Carregando o mapa...</span>
            <iframe src="https://maps.google.com/maps?q=<?= urlencode($enderecoCompleto) ?>&z=15&output=embed"
                    title="Mapa"></iframe>
        </div>
        <a class="link-mais" target="_blank"
           href="https://www.google.com/maps/dir/?api=1&destination=<?= urlencode($enderecoCompleto) ?>">Como chegar →</a>
    </div>
</section>

<section class="secao secao-clara">
    <p class="secao-subtitulo">FALE COMIGO</p>
    <h2 class="secao-titulo">Envie uma mensagem</h2>

    <form class="formulario" method="post" action="contato.php">
        <?php mostrarFlash(); ?>
        <?php if ($erros): ?>
            <div class="alerta alerta-erro"><?= implode('<br>', array_map('e', $erros)) ?></div>
        <?php endif; ?>

        <?= campoCsrf() ?>
        <div class="linha-form">
            <label>Nome
                <input type="text" name="nome" value="<?= e($dados['nome']) ?>" required>
            </label>
            <label>E-mail
                <input type="email" name="email" value="<?= e($dados['email']) ?>" required>
            </label>
        </div>
        <label>Assunto
            <input type="text" name="assunto" value="<?= e($dados['assunto']) ?>" required>
        </label>
        <label>Mensagem
            <textarea name="mensagem" rows="5" required><?= e($dados['mensagem']) ?></textarea>
        </label>
        <button type="submit" class="btn-conheca">Enviar mensagem →</button>
    </form>
</section>

<?php require 'includes/rodape.php'; ?>

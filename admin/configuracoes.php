<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

$campos = [
    'endereco'  => 'Endereço',
    'cidade'    => 'Cidade',
    'telefone'  => 'Telefone',
    'whatsapp'  => 'WhatsApp (só números, com 55 e DDD)',
    'email'     => 'E-mail',
    'instagram' => 'Instagram',
    'horario'   => 'Horário de atendimento',
];

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();

    if ($_POST['acao'] === 'site') {
        $stmt = $pdo->prepare('UPDATE configuracoes SET valor = ? WHERE chave = ?');
        foreach ($campos as $chave => $rotulo) {
            $stmt->execute([trim($_POST[$chave] ?? ''), $chave]);
        }
        flash('sucesso', 'Informações do site atualizadas! Confira em "Onde me encontrar".');
        ir('configuracoes.php');
    }

    if ($_POST['acao'] === 'senha') {
        $s = $pdo->prepare('SELECT senha FROM usuarios WHERE id = ?');
        $s->execute([$usuario['id']]);
        $hash = $s->fetchColumn();

        if (!password_verify($_POST['atual'], $hash)) $erros[] = 'A senha atual está errada.';
        if (strlen($_POST['nova']) < 6)               $erros[] = 'A nova senha precisa ter pelo menos 6 caracteres.';
        if ($_POST['nova'] !== $_POST['confirmar'])   $erros[] = 'A confirmação não confere.';

        if (!$erros) {
            $pdo->prepare('UPDATE usuarios SET senha = ? WHERE id = ?')
                ->execute([password_hash($_POST['nova'], PASSWORD_DEFAULT), $usuario['id']]);
            flash('sucesso', 'Senha alterada com sucesso!');
            ir('configuracoes.php');
        }
    }
}

$config = configuracoes($pdo);

$tituloPainel = 'Configurações';
$paginaPainel = 'configuracoes.php';
require '../includes/painel_topo.php';
?>

<div class="duas-colunas">
    <form class="bloco formulario-painel" method="post">
        <h2>🌐 Informações do site</h2>
        <p class="ajuda">Aparecem no rodapé, na página "Onde me encontrar" e no botão do WhatsApp.</p>
        <?= campoCsrf() ?>
        <input type="hidden" name="acao" value="site">
        <?php foreach ($campos as $chave => $rotulo): ?>
            <label><?= $rotulo ?>
                <input type="text" name="<?= $chave ?>" value="<?= e($config[$chave] ?? '') ?>">
            </label>
        <?php endforeach; ?>
        <button class="btn-conheca">Salvar informações</button>
    </form>

    <form class="bloco formulario-painel" method="post">
        <h2>🔒 Trocar minha senha</h2>
        <?php if ($erros): ?><div class="alerta alerta-erro"><?= implode('<br>', array_map('e', $erros)) ?></div><?php endif; ?>
        <?= campoCsrf() ?>
        <input type="hidden" name="acao" value="senha">
        <label>Senha atual <input type="password" name="atual" required></label>
        <label>Nova senha <input type="password" name="nova" minlength="6" required></label>
        <label>Confirmar nova senha <input type="password" name="confirmar" minlength="6" required></label>
        <button class="btn-conheca">Alterar senha</button>
    </form>
</div>

<?php require '../includes/painel_rodape.php'; ?>

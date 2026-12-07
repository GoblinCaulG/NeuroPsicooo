<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('responsavel');

$s = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
$s->execute([$usuario['id']]);
$dados = $s->fetch();

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();

    if ($_POST['acao'] === 'dados') {
        $nome = trim($_POST['nome']);
        $telefone = trim($_POST['telefone']);
        if (strlen($nome) < 3) {
            $erros[] = 'Informe seu nome.';
        } else {
            $pdo->prepare('UPDATE usuarios SET nome = ?, telefone = ? WHERE id = ?')->execute([$nome, $telefone, $usuario['id']]);
            $_SESSION['usuario']['nome'] = $nome;
            flash('sucesso', 'Seus dados foram atualizados!');
            ir('perfil.php');
        }
    }

    if ($_POST['acao'] === 'senha') {
        if (!password_verify($_POST['atual'], $dados['senha'])) $erros[] = 'A senha atual está errada.';
        if (strlen($_POST['nova']) < 6)                         $erros[] = 'A nova senha precisa ter pelo menos 6 caracteres.';
        if ($_POST['nova'] !== $_POST['confirmar'])             $erros[] = 'A confirmação não confere.';
        if (!$erros) {
            $pdo->prepare('UPDATE usuarios SET senha = ? WHERE id = ?')
                ->execute([password_hash($_POST['nova'], PASSWORD_DEFAULT), $usuario['id']]);
            flash('sucesso', 'Senha alterada!');
            ir('perfil.php');
        }
    }
}

$tituloPainel = 'Meus dados';
$paginaPainel = 'perfil.php';
require '../includes/painel_topo.php';
?>

<?php if ($erros): ?><div class="alerta alerta-erro"><?= implode('<br>', array_map('e', $erros)) ?></div><?php endif; ?>

<div class="duas-colunas">
    <form class="bloco formulario-painel" method="post">
        <h2>👤 Meus dados</h2>
        <?= campoCsrf() ?>
        <input type="hidden" name="acao" value="dados">
        <label>Nome <input type="text" name="nome" value="<?= e($dados['nome']) ?>" required></label>
        <label>E-mail (login) <input type="email" value="<?= e($dados['email']) ?>" disabled></label>
        <label>Telefone <input type="tel" name="telefone" value="<?= e($dados['telefone']) ?>"></label>
        <button class="btn-conheca">Salvar</button>
    </form>

    <form class="bloco formulario-painel" method="post">
        <h2>🔒 Trocar senha</h2>
        <?= campoCsrf() ?>
        <input type="hidden" name="acao" value="senha">
        <label>Senha atual <input type="password" name="atual" required></label>
        <label>Nova senha <input type="password" name="nova" minlength="6" required></label>
        <label>Confirmar nova senha <input type="password" name="confirmar" minlength="6" required></label>
        <button class="btn-conheca">Alterar senha</button>
    </form>
</div>

<?php require '../includes/painel_rodape.php'; ?>

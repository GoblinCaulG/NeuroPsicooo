<?php
$raiz = '../';
require '../includes/funcoes.php';
require '../config/conexao.php';
$usuario = exigirLogin('admin');

$totalCriancas   = $pdo->query('SELECT COUNT(*) FROM criancas WHERE ativo = 1')->fetchColumn();
$totalPendentes  = $pdo->query("SELECT COUNT(*) FROM agendamentos WHERE status = 'Pendente'")->fetchColumn();
$totalNaoLidas   = $pdo->query('SELECT COUNT(*) FROM mensagens WHERE lida = 0')->fetchColumn();
$totalSessoesMes = $pdo->query("SELECT COUNT(*) FROM evolucoes
                                WHERE MONTH(data_sessao) = MONTH(CURDATE()) AND YEAR(data_sessao) = YEAR(CURDATE())")->fetchColumn();

$proximos = $pdo->query("SELECT a.*, s.titulo AS servico
                         FROM agendamentos a
                         LEFT JOIN servicos s ON s.id = a.servico_id
                         WHERE a.status IN ('Pendente','Confirmado')
                         ORDER BY a.data_preferida
                         LIMIT 5")->fetchAll();

$ultimasEvolucoes = $pdo->query('SELECT e.*, c.nome AS crianca
                                 FROM evolucoes e
                                 JOIN criancas c ON c.id = e.crianca_id
                                 ORDER BY e.data_sessao DESC, e.id DESC
                                 LIMIT 5')->fetchAll();

$porArea = $pdo->query('SELECT area, COUNT(*) AS total FROM evolucoes GROUP BY area ORDER BY total DESC')->fetchAll();
$maiorArea = $porArea ? max(array_column($porArea, 'total')) : 1;

$porStatus = $pdo->query('SELECT status, COUNT(*) AS total FROM agendamentos GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);

$tituloPainel = 'Olá, ' . explode(' ', $usuario['nome'])[0] . '! 👋';
$paginaPainel = 'index.php';
require '../includes/painel_topo.php';
?>

<div class="indicadores">
    <a class="indicador" href="criancas.php">
        <span class="indicador-icone">🧒</span>
        <b><?= $totalCriancas ?></b>
        <small>Crianças em atendimento</small>
    </a>
    <a class="indicador destaque" href="agendamentos.php?status=Pendente">
        <span class="indicador-icone">📅</span>
        <b><?= $totalPendentes ?></b>
        <small>Agendamentos pendentes</small>
    </a>
    <a class="indicador" href="mensagens.php">
        <span class="indicador-icone">✉️</span>
        <b><?= $totalNaoLidas ?></b>
        <small>Mensagens não lidas</small>
    </a>
    <div class="indicador">
        <span class="indicador-icone">📝</span>
        <b><?= $totalSessoesMes ?></b>
        <small>Sessões registradas no mês</small>
    </div>
</div>

<div class="duas-colunas">
    <section class="bloco">
        <div class="bloco-topo">
            <h2>Próximos agendamentos</h2>
            <a href="agendamentos.php">Ver todos →</a>
        </div>
        <?php if (!$proximos): ?>
            <p class="vazio">Nenhum agendamento pendente.</p>
        <?php endif; ?>
        <?php foreach ($proximos as $a): ?>
            <div class="item-lista">
                <div class="data-box">
                    <b><?= date('d', strtotime($a['data_preferida'])) ?></b>
                    <small><?= date('m/Y', strtotime($a['data_preferida'])) ?></small>
                </div>
                <div class="item-texto">
                    <b><?= e($a['nome_crianca']) ?> (<?= $a['idade_crianca'] ?> anos)</b>
                    <small><?= e($a['servico'] ?: 'Orientação inicial') ?> · <?= e($a['periodo']) ?> · <?= e($a['nome_responsavel']) ?></small>
                </div>
                <span class="status status-<?= strtolower(e($a['status'])) ?>"><?= e($a['status']) ?></span>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="bloco">
        <div class="bloco-topo">
            <h2>Sessões por área trabalhada</h2>
        </div>
        <?php foreach ($porArea as $p): ?>
            <div class="grafico-linha">
                <span><?= e($p['area']) ?></span>
                <div class="barra"><i style="width: <?= round($p['total'] / $maiorArea * 100) ?>%"></i></div>
                <b><?= $p['total'] ?></b>
            </div>
        <?php endforeach; ?>

        <div class="mini-status">
            <?php foreach (['Pendente', 'Confirmado', 'Concluído', 'Cancelado'] as $st): ?>
                <div>
                    <span class="status status-<?= strtolower($st) ?>"><?= $st ?></span>
                    <b><?= $porStatus[$st] ?? 0 ?></b>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<section class="bloco">
    <div class="bloco-topo">
        <h2>Últimas sessões registradas</h2>
        <a href="criancas.php">Ver crianças →</a>
    </div>
    <div class="tabela-rolagem">
        <table class="tabela">
            <thead>
                <tr><th>Data</th><th>Criança</th><th>Área</th><th>Atividade</th><th>Progresso</th></tr>
            </thead>
            <tbody>
                <?php foreach ($ultimasEvolucoes as $ev): ?>
                    <tr>
                        <td><?= dataBR($ev['data_sessao']) ?></td>
                        <td><a href="evolucoes.php?crianca=<?= $ev['crianca_id'] ?>"><?= e($ev['crianca']) ?></a></td>
                        <td><span class="etiqueta"><?= e($ev['area']) ?></span></td>
                        <td><?= e($ev['titulo']) ?></td>
                        <td class="estrelas"><?= str_repeat('★', $ev['progresso']) . str_repeat('☆', 5 - $ev['progresso']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require '../includes/painel_rodape.php'; ?>

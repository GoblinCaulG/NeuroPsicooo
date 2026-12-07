<?php
$titulo = 'Início';
$paginaAtual = 'index.php';
require 'includes/cabecalho.php';

$servicos = $pdo->query('SELECT * FROM servicos WHERE ativo = 1 ORDER BY ordem LIMIT 3')->fetchAll();
$dicas = $pdo->query('SELECT * FROM dicas WHERE publicado = 1 ORDER BY criado_em DESC, id DESC LIMIT 3')->fetchAll();
?>

<section class="hero">
    <div class="hero-texto">
        <p class="hero-subtitulo">DESENVOLVIMENTO &nbsp;·&nbsp; APRENDIZAGEM &nbsp;·&nbsp; INCLUSÃO</p>
        <h1>Cada criança tem<br>um jeito único de<br><i class="hero-destaque">aprender</i> ♥</h1>
        <p class="hero-descricao">Aqui, ciência e afeto caminham juntos para <br>transformar desafios em
            possibilidades.</p>
        <a href="sobre.php" class="btn-conheca">Conheça meu trabalho &nbsp;→</a>
    </div>
    <div class="hero-imagem">
        <img src="img/brincarTbmAprender.jpg" alt="Brincar também é aprender">
    </div>
</section>

<section class="cards-secao">
    <div class="cards">
        <a class="card" href="sobre.php">
            <img src="icons/SobreMim.png" alt="Sobre mim" width="40">
            <h2>Sobre mim</h2>
            <p>Minha trajetória, formação e propósito.</p>
            <img src="icons/setaDireita.png" alt="Ver mais" width="28" class="seta">
        </a>
        <a class="card" href="servicos.php">
            <img src="icons/ServicosPrestados.png" alt="Serviços prestados" width="40">
            <h2>Serviços prestados</h2>
            <p>Conheça as avaliações e intervenções.</p>
            <img src="icons/setaDireita.png" alt="Ver mais" width="28" class="seta">
        </a>
        <a class="card" href="pais.php">
            <img src="icons/ParaOsPais.png" alt="Para os pais" width="40">
            <h2>Para os pais</h2>
            <p>Acompanhe evoluções e orientações.</p>
            <img src="icons/setaDireita.png" alt="Ver mais" width="28" class="seta">
        </a>
        <a class="card" href="dicas.php">
            <img src="icons/DicasERecursos.png" alt="Dicas e recursos" width="40">
            <h2>Dicas e recursos</h2>
            <p>Ideias práticas para continuar o aprendizado em casa.</p>
            <img src="icons/setaDireita.png" alt="Ver mais" width="28" class="seta">
        </a>
        <a class="card" href="curiosidades.php">
            <img src="icons/Curiosidades.png" alt="Curiosidades" width="40">
            <h2>Curiosidades</h2>
            <p>Conteúdos, informações e mitos e verdades.</p>
            <img src="icons/setaDireita.png" alt="Ver mais" width="28" class="seta">
        </a>
        <a class="card" href="contato.php">
            <img src="icons/OndeMeEncontrar.png" alt="Onde me encontrar" width="40">
            <h2>Onde me encontrar</h2>
            <p>Endereço, contato e como chegar.</p>
            <img src="icons/setaDireita.png" alt="Ver mais" width="28" class="seta">
        </a>
    </div>
</section>

<section class="meio">
    <div class="meio-foto">
        <img src="img/AInfanciaDeHjConstroiOamanha.jpg" alt="A infância de hoje constrói o amanhã">
    </div>

    <div class="meio-centro">
        <div class="meio-citacao">
            <p class="aspas">❝</p>
            <p class="citacao-texto">Traduzo comportamentos, <br>escuto silêncios e acolho <br>o aprender com afeto e
                ciência.</p>
            <p class="citacao-autor"><i>Brenda Ferreira</i></p>
        </div>
        <div class="pilares">
            <div class="pilar">
                <img src="icons/BaseCientifica.png" alt="Base científica" width="30">
                <p>Base científica</p>
            </div>
            <div class="pilar">
                <img src="icons/AtendimentoHumanizadoEticaparaConduzir.png" alt="Atendimento humanizado" width="30">
                <p>Atendimento<br>humanizado</p>
            </div>
            <div class="pilar">
                <img src="icons/FocoNoPotencial.png" alt="Foco no potencial" width="30">
                <p>Foco no<br>potencial</p>
            </div>
        </div>
    </div>

    <div class="meio-porque">
        <img src="icons/PorqueAcredito.png" alt="Porque acredito" width="35">
        <h2><b>Porque<br>acredito...</b></h2>
        <p>em um desenvolvimento real, respeitoso e possível para toda criança. Com as estratégias certas, apoio e
            continuidade, pequenos passos geram grandes transformações.</p>
        <p class="coracao">♥</p>
    </div>
</section>

<section class="secao">
    <p class="secao-subtitulo">PASSO A PASSO</p>
    <h2 class="secao-titulo">Como funciona o atendimento</h2>
    <div class="passos">
        <div class="passo">
            <span class="passo-numero">1</span>
            <h3>Primeiro contato</h3>
            <p>Você agenda pelo site e eu retorno para entender o que está acontecendo.</p>
        </div>
        <div class="passo">
            <span class="passo-numero">2</span>
            <h3>Entrevista com os pais</h3>
            <p>Conversamos sobre a história, a rotina e a vida escolar da criança.</p>
        </div>
        <div class="passo">
            <span class="passo-numero">3</span>
            <h3>Avaliação</h3>
            <p>Sessões com jogos e atividades para conhecer como ela aprende.</p>
        </div>
        <div class="passo">
            <span class="passo-numero">4</span>
            <h3>Intervenção e acompanhamento</h3>
            <p>Plano individual e evolução registrada na Área dos Pais.</p>
        </div>
    </div>
</section>

<section class="secao secao-clara">
    <p class="secao-subtitulo">O QUE EU FAÇO</p>
    <h2 class="secao-titulo">Serviços em destaque</h2>
    <div class="grade grade-3">
        <?php foreach ($servicos as $s): ?>
            <article class="caixa">
                <h3><?= e($s['titulo']) ?></h3>
                <p><?= e($s['resumo']) ?></p>
                <a class="link-mais" href="servicos.php#servico-<?= $s['id'] ?>">Saiba mais →</a>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="centro"><a class="btn-conheca" href="servicos.php">Ver todos os serviços →</a></p>
</section>

<section class="secao">
    <p class="secao-subtitulo">PARA FAZER EM CASA</p>
    <h2 class="secao-titulo">Dicas recentes</h2>
    <div class="grade grade-3">
        <?php foreach ($dicas as $d): ?>
            <article class="caixa caixa-dica">
                <span class="etiqueta"><?= e($d['categoria']) ?></span>
                <h3><?= e($d['titulo']) ?></h3>
                <p><?= e($d['resumo']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="centro"><a class="link-mais" href="dicas.php">Ver todas as dicas →</a></p>
</section>

<section class="chamada">
    <h2>Vamos conversar sobre o desenvolvimento do seu filho?</h2>
    <p>O primeiro passo é um contato sem compromisso.</p>
    <a class="btn-conheca btn-claro" href="agendar.php">Agendar um contato →</a>
</section>

<?php require 'includes/rodape.php'; ?>

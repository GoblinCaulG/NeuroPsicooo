<?php
$titulo = 'Para os pais';
$paginaAtual = 'pais.php';
require 'includes/cabecalho.php';
?>

<section class="banner">
    <img src="icons/ParaOsPais.png" alt="" width="44">
    <h1>Para os pais</h1>
    <p>Acompanhe evoluções e orientações.</p>
</section>

<section class="secao area-pais-chamada">
    <div>
        <p class="secao-subtitulo">ÁREA EXCLUSIVA</p>
        <h2 class="secao-titulo esquerda">Acompanhe a evolução do seu filho pelo site</h2>
        <p>Cada família atendida recebe um login. Na <b>Área dos Pais</b> você encontra:</p>
        <ul class="lista-check">
            <li>O registro de cada sessão, com o que foi trabalhado</li>
            <li>O progresso em cada área (atenção, linguagem, leitura...)</li>
            <li>Orientações práticas para fazer em casa</li>
            <li>Os dados cadastrados da criança</li>
        </ul>
        <?php if ($logado && $logado['tipo'] === 'responsavel'): ?>
            <a class="btn-conheca" href="area-pais/index.php">Ir para a Área dos Pais →</a>
        <?php else: ?>
            <a class="btn-conheca" href="login.php">Entrar na Área dos Pais →</a>
        <?php endif; ?>
    </div>
    <div class="mock-evolucao">
        <p class="mock-titulo">📈 Exemplo de evolução</p>
        <div class="mock-linha"><span>Atenção</span><div class="barra"><i style="width:80%"></i></div></div>
        <div class="mock-linha"><span>Leitura</span><div class="barra"><i style="width:60%"></i></div></div>
        <div class="mock-linha"><span>Memória</span><div class="barra"><i style="width:70%"></i></div></div>
        <div class="mock-linha"><span>Emoções</span><div class="barra"><i style="width:90%"></i></div></div>
    </div>
</section>

<section class="secao secao-clara">
    <p class="secao-subtitulo">COMO VOCÊ PODE AJUDAR</p>
    <h2 class="secao-titulo">O papel da família</h2>
    <div class="grade grade-3">
        <article class="caixa">
            <h3>🕘 Rotina</h3>
            <p>Horários previsíveis para dormir, comer e estudar dão segurança e ajudam na atenção.</p>
        </article>
        <article class="caixa">
            <h3>💬 Escuta</h3>
            <p>Pergunte como foi o dia, valorize o esforço e acolha as frustrações sem julgamento.</p>
        </article>
        <article class="caixa">
            <h3>🎲 Brincar junto</h3>
            <p>Jogos de tabuleiro, leitura e faz de conta são estímulos poderosos e fortalecem o vínculo.</p>
        </article>
    </div>
</section>

<section class="secao">
    <p class="secao-subtitulo">DÚVIDAS</p>
    <h2 class="secao-titulo">Perguntas frequentes</h2>
    <div class="perguntas">
        <details>
            <summary>A neuropsicopedagoga dá diagnóstico?</summary>
            <p>Não. Ela faz uma avaliação da aprendizagem e emite um relatório. O diagnóstico de transtornos como
                TDAH ou TEA é feito por médico (neuropediatra ou psiquiatra), muitas vezes com apoio de outros
                profissionais. O relatório neuropsicopedagógico ajuda nesse processo.</p>
        </details>
        <details>
            <summary>Quanto tempo dura o acompanhamento?</summary>
            <p>Depende de cada criança. A avaliação costuma levar de 6 a 10 sessões. A intervenção é revista
                periodicamente, sempre conversando com a família sobre os avanços.</p>
        </details>
        <details>
            <summary>Preciso de encaminhamento médico?</summary>
            <p>Não é obrigatório. Muitas famílias procuram por indicação da escola ou por perceberem alguma
                dificuldade em casa.</p>
        </details>
        <details>
            <summary>Os pais participam das sessões?</summary>
            <p>Os pais participam da entrevista inicial, da devolutiva e de encontros de orientação. Nas sessões a
                criança costuma ficar sozinha comigo, para se sentir à vontade.</p>
        </details>
        <details>
            <summary>Como recebo o login da Área dos Pais?</summary>
            <p>Depois do primeiro atendimento, eu cadastro a família e envio o e-mail e a senha de acesso.</p>
        </details>
    </div>
</section>

<?php require 'includes/rodape.php'; ?>

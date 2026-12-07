DROP DATABASE IF EXISTS neuropsico;
CREATE DATABASE neuropsico CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE neuropsico;

CREATE TABLE usuarios (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(100) NOT NULL,
    email       VARCHAR(120) NOT NULL UNIQUE,
    senha       VARCHAR(255) NOT NULL,
    telefone    VARCHAR(20),
    tipo        ENUM('admin','responsavel') NOT NULL DEFAULT 'responsavel',
    ativo       TINYINT(1) NOT NULL DEFAULT 1,
    criado_em   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE criancas (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    responsavel_id   INT NOT NULL,
    nome             VARCHAR(100) NOT NULL,
    data_nascimento  DATE NOT NULL,
    escola           VARCHAR(120),
    ano_escolar      VARCHAR(40),
    queixa           TEXT,
    observacoes      TEXT,
    ativo            TINYINT(1) NOT NULL DEFAULT 1,
    criado_em        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_crianca_responsavel FOREIGN KEY (responsavel_id)
        REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE evolucoes (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    crianca_id       INT NOT NULL,
    data_sessao      DATE NOT NULL,
    area             ENUM('Atenção','Memória','Linguagem','Leitura e escrita','Raciocínio lógico','Coordenação motora','Comportamento','Socioemocional') NOT NULL,
    titulo           VARCHAR(120) NOT NULL,
    descricao        TEXT NOT NULL,
    progresso        TINYINT NOT NULL DEFAULT 3,
    orientacao_casa  TEXT,
    criado_em        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_evolucao_crianca FOREIGN KEY (crianca_id)
        REFERENCES criancas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE servicos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    titulo      VARCHAR(100) NOT NULL,
    resumo      VARCHAR(200) NOT NULL,
    descricao   TEXT NOT NULL,
    duracao     VARCHAR(60),
    para_quem   VARCHAR(200),
    ordem       INT NOT NULL DEFAULT 0,
    ativo       TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE agendamentos (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    nome_responsavel   VARCHAR(100) NOT NULL,
    email              VARCHAR(120) NOT NULL,
    telefone           VARCHAR(20) NOT NULL,
    nome_crianca       VARCHAR(100) NOT NULL,
    idade_crianca      INT NOT NULL,
    servico_id         INT NULL,
    data_preferida     DATE NOT NULL,
    periodo            ENUM('Manhã','Tarde') NOT NULL,
    mensagem           TEXT,
    status             ENUM('Pendente','Confirmado','Concluído','Cancelado') NOT NULL DEFAULT 'Pendente',
    criado_em          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_agendamento_servico FOREIGN KEY (servico_id)
        REFERENCES servicos(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE mensagens (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(100) NOT NULL,
    email       VARCHAR(120) NOT NULL,
    assunto     VARCHAR(120) NOT NULL,
    mensagem    TEXT NOT NULL,
    lida        TINYINT(1) NOT NULL DEFAULT 0,
    criado_em   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE dicas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    titulo      VARCHAR(120) NOT NULL,
    categoria   ENUM('Rotina','Leitura','Brincadeiras','Atenção','Emoções','Escola') NOT NULL,
    resumo      VARCHAR(220) NOT NULL,
    conteudo    TEXT NOT NULL,
    publicado   TINYINT(1) NOT NULL DEFAULT 1,
    criado_em   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE curiosidades (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    tipo        ENUM('Mito','Verdade','Curiosidade') NOT NULL,
    afirmacao   VARCHAR(200) NOT NULL,
    explicacao  TEXT NOT NULL,
    publicado   TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE configuracoes (
    chave   VARCHAR(50) PRIMARY KEY,
    valor   VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO usuarios (nome, email, senha, telefone, tipo) VALUES
('Brenda Ferreira', 'brenda@neuropsico.com', '$2y$10$s.IKB3upELwujIWvIjpj5eQVHgjBzBV2x7wajYGYgZ79QsLVXYfuG', '(34) 99999-0000', 'admin'),
('Maria Oliveira',  'maria@email.com',       '$2y$10$zefhAjdPRttezuHo03AsXuV1sQZ8N9dxqEQjxx54k6V1cl5tJFsyC', '(34) 98888-1111', 'responsavel'),
('João Santos',     'joao@email.com',        '$2y$10$zefhAjdPRttezuHo03AsXuV1sQZ8N9dxqEQjxx54k6V1cl5tJFsyC', '(34) 97777-2222', 'responsavel');

INSERT INTO criancas (responsavel_id, nome, data_nascimento, escola, ano_escolar, queixa, observacoes) VALUES
(2, 'Lucas Oliveira', '2018-04-12', 'Escola Municipal Primavera', '2º ano do Ensino Fundamental',
 'Dificuldade para manter a atenção nas atividades e trocas de letras na escrita.',
 'Gosta muito de dinossauros e de jogos de encaixe. Responde bem a reforço positivo.'),
(2, 'Sofia Oliveira', '2020-09-03', 'Escola Municipal Primavera', 'Educação Infantil (Pré II)',
 'Fala com poucas palavras para a idade, pais buscam orientação.',
 'Muito afetuosa, prefere atividades com música.'),
(3, 'Pedro Santos', '2016-11-25', 'Colégio Estadual Central', '4º ano do Ensino Fundamental',
 'Dificuldade em matemática (cálculo mental e problemas).',
 'Bom vocabulário, é ansioso em situações de avaliação.');

INSERT INTO evolucoes (crianca_id, data_sessao, area, titulo, descricao, progresso, orientacao_casa) VALUES
(1, '2026-09-08', 'Atenção', 'Sessão de acolhimento e observação',
 'Primeiro contato com o Lucas. Observação livre com jogos de encaixe. Manteve a atenção por cerca de 5 minutos em cada atividade.',
 2, 'Montar uma rotina visual simples para a hora da tarefa (com desenhos de cada etapa).'),
(1, '2026-09-22', 'Leitura e escrita', 'Consciência fonológica',
 'Atividades de rimas e de separar palavras em sílabas com palmas. Lucas identificou rimas com ajuda e ficou animado com o jogo.',
 3, 'Brincar de "palavras que rimam" no carro ou na hora do banho.'),
(1, '2026-10-06', 'Atenção', 'Jogo da memória com tempo',
 'Usou cronômetro visual de 10 minutos e completou a atividade inteira sem sair da mesa. Grande avanço!',
 4, 'Usar um timer visual (ampulheta ou app) nas tarefas de casa: 10 min de foco + pausa curta.'),
(1, '2026-10-20', 'Leitura e escrita', 'Trocas de letras (p/b, t/d)',
 'Trabalhamos a diferença entre sons surdos e sonoros com a mão na garganta. Diminuiu as trocas em palavras ditadas.',
 4, 'Ler juntos 10 minutos por dia, apontando as palavras com o dedo.'),
(2, '2026-10-01', 'Linguagem', 'Avaliação inicial da linguagem',
 'Sofia nomeou objetos do cotidiano e cantou músicas. Ampliar vocabulário com músicas e livros com figuras.',
 3, 'Narrar o que estão fazendo durante o dia ("agora vamos lavar as mãos...").'),
(3, '2026-09-15', 'Raciocínio lógico', 'Material concreto para cálculo',
 'Uso de material dourado para entender dezenas e unidades. Pedro compreendeu o "vai um" com o material.',
 3, 'Jogos com dinheiro de brinquedo: brincar de mercadinho.'),
(3, '2026-10-13', 'Socioemocional', 'Ansiedade em avaliações',
 'Conversamos sobre o que ele sente antes das provas e treinamos respiração do "cheira a flor, sopra a vela".',
 4, 'Fazer a respiração junto com ele antes de dormir, como brincadeira.'),
(1, '2026-11-03', 'Memória', 'Sequência de cartas',
 'Memorizou sequências de 4 figuras e recontou na ordem. Usou estratégia própria: inventou uma historinha ligando as figuras.',
 4, 'Brincar de "fui ao mercado e comprei..." em família.'),
(2, '2026-11-17', 'Linguagem', 'Contação de história com fantoches',
 'Sofia recontou a história usando frases de 3 a 4 palavras e imitou as vozes dos personagens.',
 4, 'Ler um livro curto antes de dormir e pedir que ela conte o final.'),
(1, '2026-12-01', 'Atenção', 'Circuito de atenção com regras',
 'Seguiu um circuito com 3 regras ao mesmo tempo, sem precisar de lembretes. Ótima autorregulação.',
 5, 'Manter o timer visual na tarefa e elogiar o esforço, não só o resultado.'),
(3, '2026-12-02', 'Raciocínio lógico', 'Problemas com situações do dia a dia',
 'Resolveu problemas de troco usando dinheiro de brinquedo. Já faz cálculo mental de dezenas exatas.',
 4, 'Deixar que ele confira o troco em compras pequenas.');

INSERT INTO servicos (titulo, resumo, descricao, duracao, para_quem, ordem) VALUES
('Avaliação neuropsicopedagógica',
 'Investigação de como a criança aprende: pontos fortes e dificuldades.',
 'Conjunto de sessões com entrevista com os pais (anamnese), observação, jogos, testes e atividades padronizadas. Analisa atenção, memória, linguagem, leitura, escrita, raciocínio lógico-matemático e aspectos emocionais ligados à aprendizagem. Ao final é feita a devolutiva com relatório e orientações.',
 'Em média 6 a 10 sessões de 50 min', 'Crianças com queixa escolar ou de aprendizagem', 1),
('Intervenção neuropsicopedagógica',
 'Acompanhamento semanal com estratégias para cada criança.',
 'Atendimentos individuais planejados a partir da avaliação. Usa jogos, materiais concretos e atividades lúdicas para estimular as funções que precisam de apoio, sempre respeitando o ritmo da criança.',
 'Sessões semanais de 50 min', 'Crianças que já passaram pela avaliação', 2),
('Orientação aos pais',
 'Encontros para ajudar a família a apoiar o desenvolvimento em casa.',
 'Conversas sobre rotina, estudo em casa, comportamento e como lidar com as dificuldades do dia a dia. A família recebe sugestões práticas e acompanha a evolução da criança pela Área dos Pais do site.',
 'Encontros mensais', 'Pais e responsáveis', 3),
('Parceria com a escola',
 'Diálogo com professores e coordenação para alinhar estratégias.',
 'Com autorização da família, há troca de informações com a escola, sugestões de adaptações de atividades e avaliações, e acompanhamento da inclusão da criança na sala de aula.',
 'Conforme a necessidade', 'Escolas e professores', 4),
('Estimulação cognitiva',
 'Atividades para fortalecer atenção, memória e funções executivas.',
 'Programa com jogos e desafios para estimular planejamento, organização, memória de trabalho, flexibilidade e controle inibitório — habilidades importantes para aprender.',
 'Sessões semanais de 50 min', 'Crianças a partir de 4 anos', 5),
('Relatório e devolutiva',
 'Documento claro com resultados e encaminhamentos.',
 'Entrega do relatório neuropsicopedagógico com linguagem acessível, explicando os resultados, as recomendações para casa e escola e, quando necessário, encaminhamentos para outros profissionais (fonoaudiólogo, psicólogo, neuropediatra).',
 '1 encontro', 'Família e escola', 6);

INSERT INTO agendamentos (nome_responsavel, email, telefone, nome_crianca, idade_crianca, servico_id, data_preferida, periodo, mensagem, status) VALUES
('Ana Paula Costa', 'ana@email.com', '(34) 99111-2233', 'Miguel', 7, 1, '2026-12-14', 'Tarde',
 'A professora disse que ele se distrai muito em sala. Gostaria de uma avaliação.', 'Pendente'),
('Ricardo Lima', 'ricardo@email.com', '(34) 99222-3344', 'Helena', 9, 2, '2026-12-10', 'Manhã',
 'Ela já tem laudo e precisamos de acompanhamento.', 'Confirmado'),
('Fernanda Souza', 'fernanda@email.com', '(34) 99333-4455', 'Davi', 5, 3, '2026-11-28', 'Tarde',
 'Queremos orientação sobre a fala dele.', 'Concluído');

INSERT INTO mensagens (nome, email, assunto, mensagem, lida) VALUES
('Juliana Prado', 'juliana@email.com', 'Atende convênio?', 'Olá! Gostaria de saber se a clínica atende algum convênio ou só particular.', 0),
('Escola Pequeno Príncipe', 'coordenacao@pequenoprincipe.com', 'Palestra para professores', 'Temos interesse em uma palestra sobre dislexia para nossos professores.', 1);

INSERT INTO dicas (titulo, categoria, resumo, conteudo) VALUES
('Rotina visual para a hora da tarefa', 'Rotina',
 'Desenhos de cada etapa ajudam a criança a saber o que vem depois.',
 'Monte um quadro com figuras: lanche → mochila → tarefa → brincar. A criança vira as figuras conforme termina cada etapa. A previsibilidade diminui a ansiedade e as birras, e ajuda a desenvolver autonomia.'),
('Leitura compartilhada todos os dias', 'Leitura',
 '10 minutos de leitura juntos fazem diferença no vocabulário.',
 'Escolha livros com figuras, leia em voz alta, faça perguntas ("o que você acha que vai acontecer?") e deixe a criança contar a história do jeito dela. Mais importante que a quantidade é o momento ser prazeroso.'),
('Jogos que treinam a memória', 'Brincadeiras',
 'Jogo da memória, "fui ao mercado" e Simon são ótimos aliados.',
 'Brincadeiras como "fui ao mercado e comprei..." (cada um repete a lista e acrescenta um item) treinam a memória de trabalho. Jogos de tabuleiro também ensinam a esperar a vez, seguir regras e lidar com a frustração de perder.'),
('Foco em blocos curtos', 'Atenção',
 'Melhor 3 blocos de 10 minutos do que 30 minutos de briga.',
 'Use um timer visual: 10 minutos de atividade e 3 a 5 minutos de pausa com movimento (pular, beber água). Retire distrações da mesa e deixe só o material daquela tarefa.'),
('Nomear as emoções', 'Emoções',
 'Ajudar a criança a dar nome ao que sente é o primeiro passo para se regular.',
 'Em vez de "pare de chorar", experimente "você está frustrado porque o desenho não ficou como queria". Cartões com carinhas de emoções ajudam crianças menores. Emoção acolhida é emoção que se organiza mais rápido.'),
('Parceria com a professora', 'Escola',
 'Família e escola falando a mesma língua ajudam a criança a avançar.',
 'Mantenha uma comunicação frequente com a escola, combine estratégias iguais em casa e na sala (como a rotina visual) e valorize os pequenos avanços com a criança.'),
('Tempo de tela com equilíbrio', 'Rotina',
 'Combinar horários e preferir conteúdos de qualidade.',
 'A Sociedade Brasileira de Pediatria recomenda evitar telas para menores de 2 anos e limitar o tempo para as crianças maiores. Prefira assistir junto, evite telas durante as refeições e na hora antes de dormir.'),
('Brincar de faz de conta', 'Brincadeiras',
 'O faz de conta desenvolve linguagem, imaginação e planejamento.',
 'Brincar de casinha, mercadinho ou médico faz a criança criar histórias, organizar sequências e se colocar no lugar do outro. Entre na brincadeira seguindo as ideias dela.');

INSERT INTO curiosidades (tipo, afirmacao, explicacao) VALUES
('Mito', 'Criança com dislexia é menos inteligente.',
 'A dislexia é um transtorno específico da aprendizagem da leitura e não tem relação com a inteligência. Com intervenção adequada, a criança aprende e se desenvolve.'),
('Verdade', 'O cérebro muda com a aprendizagem.',
 'É a neuroplasticidade: o cérebro cria e fortalece conexões a partir das experiências. Na infância essa capacidade é muito grande, por isso a intervenção precoce faz tanta diferença.'),
('Mito', 'TDAH é falta de limites ou de educação.',
 'O TDAH é um transtorno do neurodesenvolvimento, com base neurobiológica. Não é culpa dos pais nem "preguiça" da criança. Diagnóstico é feito por médico, com apoio de outros profissionais.'),
('Verdade', 'Brincar também é aprender.',
 'Durante o brincar a criança desenvolve linguagem, atenção, coordenação, regras sociais e criatividade. Por isso os jogos são ferramentas centrais nas sessões.'),
('Curiosidade', 'O sono ajuda a fixar o que foi aprendido.',
 'Durante o sono o cérebro organiza e consolida as memórias do dia. Uma rotina de sono regular ajuda na atenção e na aprendizagem.'),
('Mito', 'Se a criança é inteligente, ela não pode ter dificuldade para aprender.',
 'Uma criança pode ser muito esperta e mesmo assim ter dificuldade específica em leitura, escrita ou matemática. Inteligência e aprendizagem escolar não são a mesma coisa.'),
('Curiosidade', 'Neuropsicopedagogia une várias áreas.',
 'Ela junta conhecimentos da neurociência, da psicologia e da pedagogia para entender como o cérebro aprende e criar estratégias para cada criança.'),
('Verdade', 'O elogio ao esforço motiva mais que o elogio ao resultado.',
 'Valorizar o esforço ("você tentou de vários jeitos!") ajuda a criança a não desistir diante do erro e a ver que pode melhorar com prática.');

INSERT INTO configuracoes (chave, valor) VALUES
('endereco',  'Rua Exemplo, 123 - Centro'),
('cidade',    'Patrocínio - MG'),
('telefone',  '(34) 99999-0000'),
('whatsapp',  '5534999990000'),
('email',     'contato@brendaferreira.com.br'),
('instagram', '@brendaferreira.neuro'),
('horario',   'Segunda a sexta, das 8h às 18h');

<?php
// --- LÓGICA PHP (BACK-END) ---

require_once __DIR__ . '/includes/init.php';

// 3. Texto que será lido pelo JavaScript
// Concatenamos os diálogos para criar uma narrativa fluida
$texto_audio = "Palestras Interativas sobre Lutas e Artes Marciais. " .
    "Batman diz: Saudações. Sou Bruce Wayne, conhecido como Batman. Tenho 1,88m. Hoje quero conversar com vocês sobre o universo das lutas e artes marciais. " .
    "Mulher-Maravilha diz: Olá, sou Diana Prince. As artes marciais não são apenas combate, são equilíbrio, disciplina e superação. " .
    "Batman diz: As lutas não são apenas para defesa pessoal. Elas melhoram a coordenação motora e o foco mental. O mais importante: qualquer pessoa pode treinar. " .
    "Mulher-Maravilha diz: As artes marciais ensinam respeito, autocontrole e empatia. O importante é adaptar, não excluir. " .
    "Batman finaliza: Vamos falar de segurança. Treinar não é provar força, é controlar força.";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batman e Mulher-Maravilha</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        /* RESET BÁSICO */
        :root {
            --color-dark: #121212;
            --color-light: #f4f4f4;
            --color-card-bg: #1e1e1e;
            --color-accent-ww: #ffd700; /* Dourado */
            --font-primary: 'Roboto', sans-serif;
            --font-heading: 'Playfair Display', serif;
        }

        /* --- CSS DE ACESSIBILIDADE (Adicionado) --- */
        body.fonte-pequeno { font-size: 14px; }
        body.fonte-medio   { font-size: 18px; }
        body.fonte-grande  { font-size: 24px; }

        /* Estilos do Alto Contraste */
        body.tema-alto-contraste { 
            --color-dark: #000000;
            --color-light: #ffff00;
            --color-card-bg: #000000;
            --color-accent-ww: #ffff00;
        }
        
        body.tema-alto-contraste { 
            background-color: black !important; 
            color: yellow !important; 
        }
        body.tema-alto-contraste .text-card { 
            border: 2px solid yellow; 
            background-color: #000; 
        }
        body.tema-alto-contraste .page-header { 
            background-color: #000; 
            border-bottom: 2px solid yellow; 
        }
        body.tema-alto-contraste .speaker-name { color: yellow; border-bottom-color: yellow; }
        body.tema-alto-contraste strong { color: #00ff00; } /* Verde para destaque */
        body.tema-alto-contraste .btn-acess { 
            background: #000; color: yellow; border: 1px solid yellow; 
        }

        /* --- FIM CSS ACESSIBILIDADE --- */

        body {
            font-family: var(--font-primary);
            background-color: var(--color-dark);
            color: var(--color-light);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        /* BARRA SUPERIOR (Adicionada) */
        #barra-acessibilidade { 
            padding: 15px; 
            background: #333; /* Escuro para combinar com o tema */
            text-align: center; 
            border-bottom: 2px solid var(--color-accent-ww); 
            margin-bottom: 0;
        }
        body.tema-alto-contraste #barra-acessibilidade { background: #000; border-bottom: 1px solid yellow; }

        .btn-acess {
            text-decoration: none; padding: 8px 12px; background: #0056b3; color: white; 
            border-radius: 4px; margin: 0 5px; display: inline-block; font-weight: bold;
            cursor: pointer; border: none; font-size: 1rem; font-family: inherit;
        }

        /* CABEÇALHO */
        .page-header {
            background-color: #4a4a4a;
            padding: 30px 20px;
            text-align: center;
            border-bottom: 5px solid var(--color-accent-ww);
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-family: var(--font-heading);
            font-size: 2.5em;
            margin: 0;
            color: var(--color-accent-ww);
            text-shadow: 1px 1px 2px #000;
        }

        .page-header h2 {
            font-weight: 300;
            font-size: 1.2em;
            margin-top: 10px;
        }

        /* CONTAINER PRINCIPAL */
        .main-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px 40px 20px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* ESTILO DOS CARTÕES */
        .text-card {
            background-color: var(--color-card-bg);
            padding: 30px;
            border-radius: 10px;
            border: 1px solid #333;
            border-left: 5px solid var(--color-accent-ww);
            box-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }

        .speaker-name {
            font-family: var(--font-heading);
            font-size: 1.8em;
            color: var(--color-accent-ww);
            margin-bottom: 15px;
            display: block;
            border-bottom: 1px solid #444;
            padding-bottom: 10px;
        }

        .text-card p {
            margin-bottom: 15px;
            font-size: 1.1em;
        }

        .text-card strong {
            color: #fff;
            font-weight: 700;
        }

        /* Botão Voltar */
        .btn-voltar-container { text-align: center; margin-top: 20px; padding-bottom: 40px; }
        .btn-voltar { background: #444; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        body.tema-alto-contraste .btn-voltar { background: #000; color: yellow; border: 1px solid yellow; }

    </style>
</head>
<body class="fonte-<?php echo $tamanho_fonte; ?> tema-<?php echo $tema_atual; ?>">

    <!-- BARRA DE ACESSIBILIDADE -->
    <?php
        $audio_controls = true;
        include __DIR__ . '/includes/barra.php';
    ?>

    <header class="page-header">
        <h1>🦇 Batman e Mulher-Maravilha ⚔️</h1>
        <h2>Palestras Interativa sobre Lutas e Artes Marciais</h2>
    </header>

    <main class="main-container">

        <div class="text-card">
            <span class="speaker-name">Batman:</span>
            <p>Saudações. Sou Bruce Wayne, conhecido como <strong>Batman</strong>. Tenho 1,88m, físico definido e olhar atento, fruto de anos de treino e disciplina. Meu traje escuro reflete <strong>estratégia, foco e controle</strong>.</p>
            <p>Hoje quero conversar com vocês sobre o universo das <strong>lutas e artes marciais</strong>, mostrando como cada técnica pode ser adaptada e praticada por qualquer pessoa, independente de idade, gênero ou tipo de deficiência.</p>
        </div>

        <div class="text-card">
            <span class="speaker-name">Mulher-Maravilha:</span>
            <p>Olá, sou Diana Prince, a <strong>Mulher-Maravilha</strong>. Tenho 1,78m, porte atlético e expressão confiante, com armadura dourada e azul que representa <strong>coragem e verdade</strong>.</p>
            <p>As artes marciais não são apenas combate — são <strong>equilíbrio, disciplina e superação</strong>. Elas fortalecem o corpo, a mente e o espírito. Modalidades como <strong>boxe, jiu-jitsu, muay thai, karatê e capoeira</strong> trazem benefícios únicos.</p>
        </div>

        <div class="text-card">
            <span class="speaker-name">Batman:</span>
            <p>As lutas não são apenas para <strong>defesa pessoal</strong>. Elas melhoram a <strong>coordenação motora</strong>, aumentam a <strong>resistência cardiovascular</strong>, fortalecem músculos e tendões e aprimoram o <strong>foco mental</strong>.</p>
            <p>O mais importante: <strong>qualquer pessoa pode treinar</strong>. Pessoas com deficiência visual, cadeirantes e pessoas com limitações motoras podem adaptar os treinos com segurança.</p>
        </div>

        <div class="text-card">
            <span class="speaker-name">Mulher-Maravilha:</span>
            <p>As artes marciais ensinam <strong>respeito, autocontrole e empatia</strong>. É um caminho de <strong>autoconhecimento</strong>, não de violência. Além disso, trazem benefícios terapêuticos: ajudam no equilíbrio emocional e reduzem o estresse.</p>
            <p>O importante é <strong>adaptar, não excluir</strong>.</p>
        </div>

        <div class="text-card">
            <span class="speaker-name">Batman:</span>
            <p>Vamos falar de <strong>segurança</strong>. Antes de qualquer treino, é essencial o <strong>aquecimento</strong> e o uso de <strong>equipamentos adequados</strong>. A intensidade deve respeitar o nível físico de cada aluno.</p>
            <p>Treinar não é provar força — é <strong>controlar força</strong>. Quando isso é compreendido, o treino se torna uma ferramenta poderosa de inclusão.</p>
        </div>

        <div class="btn-voltar-container">
            <a href="index.php?tema=<?php echo $tema_atual; ?>&fonte=<?php echo $tamanho_fonte; ?>" class="btn-voltar">Voltar ao Menu Principal</a>
        </div>

    </main>

    <!-- SCRIPT JAVASCRIPT PARA ÁUDIO -->
    <script>
        // Recebe o texto do PHP
        var textoParaLer = <?php echo json_encode($texto_audio); ?>;
        
        var synthesis = window.speechSynthesis;
        var utterance = null;

        function lerTexto() {
            if (!textoParaLer) return;

            synthesis.cancel(); // Para falas anteriores

            utterance = new SpeechSynthesisUtterance(textoParaLer);
            utterance.lang = 'pt-BR';
            utterance.rate = 1.0;

            // Muda o estado dos botões
            utterance.onstart = function() {
                document.getElementById('btnOuvir').style.display = 'none';
                document.getElementById('btnParar').style.display = 'inline-block';
            };

            utterance.onend = function() {
                resetarBotoes();
            };
            
            utterance.onerror = function() {
                resetarBotoes();
            };

            synthesis.speak(utterance);
        }

        function pararTexto() {
            synthesis.cancel();
            resetarBotoes();
        }

        function resetarBotoes() {
            document.getElementById('btnOuvir').style.display = 'inline-block';
            document.getElementById('btnParar').style.display = 'none';
        }
    </script>

</body>
</html>
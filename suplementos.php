<?php
// --- LÓGICA PHP ---

// 1. Dados dos Suplementos
$suplementosData = [
    'whey' => [
        'nome' => 'Whey Protein',
        'desc' => 'Proteína do soro do leite de rápida absorção. Ideal para consumir após o treino para ajudar na recuperação e construção muscular.'
    ],
    'creatina' => [
        'nome' => 'Creatina',
        'desc' => 'Composto de aminoácidos que aumenta a força e a explosão muscular. Ajuda a treinar com mais intensidade.'
    ],
    'bcaa' => [
        'nome' => 'BCAA',
        'desc' => 'Aminoácidos de cadeia ramificada. Ajudam a evitar a fadiga durante o treino e diminuem a dor muscular depois.'
    ]
];

require_once __DIR__ . '/includes/init.php';
// O parâmetro 'ler' não é mais necessário aqui
$suplemento_escolhido = $_GET['suplemento'] ?? '';
$extra_params = ['suplemento' => $suplemento_escolhido];

// 4. Preparação do Texto para Áudio (PHP gera, JS lê)

// Texto padrão: O Diálogo dos Heróis
$texto_dialogo = "Desperte o Herói que Existe em Você. Palestra Interativa sobre Suplementos. " .
    "Capitão América diz: Olá, pessoal! Eu sou o Capitão América, Steve Rogers. Hoje vou guiá-los sobre suplementos. " .
    "Tempestade diz: Olá, pessoal! Eu sou a Tempestade. Hoje vamos falar de suplementos de forma geral. Whey e creatina são mencionados no site. " .
    "Capitão América diz: Exatamente! Suplementos são aliados, não mágicos. Disciplina e consistência no treino são o verdadeiro poder. " .
    "Tempestade diz: Suplementos também podem beneficiar a mente. Mas cuidado com exageros. A orientação de um nutricionista é essencial. " .
    "Capitão América diz: Vamos falar sobre responsabilidade. Suplementos complementam, mas o corpo precisa de treino e alimentação adequados. " .
    "Tempestade diz: Cada corpo é diferente. O equilíbrio é essencial: treino, descanso, alimentação e suplementação consciente. " .
    "Capitão América diz: O verdadeiro poder está no esforço diário. " .
    "Tempestade diz: Cada um de vocês pode ser o herói da própria história. " .
    "Abaixo temos uma lista com detalhes sobre suplementos essenciais.";

// Define o texto do áudio: Se escolheu um suplemento, lê ele. Se não, lê o diálogo.
$texto_audio = $texto_dialogo;

if ($suplemento_escolhido && isset($suplementosData[$suplemento_escolhido])) {
    $texto_audio = "Informações sobre " . $suplementosData[$suplemento_escolhido]['nome'] . ". " . $suplementosData[$suplemento_escolhido]['desc'];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Suplementos - Accessibility Fitness</title>
  <link rel="stylesheet" href="style.css">

  <style>
    /* CSS Acessibilidade (Padrão) */
    body { font-family: sans-serif; line-height: 1.6; margin: 0; }

    body.fonte-pequeno { font-size: 14px; }
    body.fonte-medio   { font-size: 18px; }
    body.fonte-grande  { font-size: 24px; }

    body.tema-alto-contraste { background-color: black !important; color: yellow !important; }
    body.tema-alto-contraste select, body.tema-alto-contraste button { 
        background-color: #333; color: yellow; border: 1px solid yellow; 
    }
    body.tema-alto-contraste .info-box { border: 2px solid yellow; background: #222; }
    body.tema-alto-contraste a { color: #00FF00 !important; }

    /* Barra */
    #barra-acessibilidade { padding: 10px; background: #eee; text-align: center; border-bottom: 2px solid #ccc; margin-bottom: 20px;}
    body.tema-alto-contraste #barra-acessibilidade { background: #000; border-bottom: 1px solid yellow; }
    
    .btn-acess {
        text-decoration: none; padding: 5px 10px; background: #007bff; color: white; 
        border-radius: 4px; margin: 0 5px; display: inline-block;
        cursor: pointer; border: none; font-size: 1rem; font-family: inherit; font-weight: bold;
    }

    /* NOVO ESTILO: Botão Principal */
    .btn-nav-principal {
        text-decoration: none;
        padding: 10px 20px;
        background: #dc3545; /* Vermelho/Destaque */
        color: white !important;
        border-radius: 8px;
        margin-top: 20px;
        font-weight: bold;
        display: inline-block;
        transition: background-color 0.3s;
        border: none;
    }
    .btn-nav-principal:hover {
        background: #c82333;
    }

    /* Adaptação para Alto Contraste */
    body.tema-alto-contraste .btn-nav-principal {
        background: #00FF00; /* Verde Brilhante para contraste */
        color: black !important;
        border: 2px solid yellow;
    }

    /* Layout */
    main { max-width: 800px; margin: 0 auto; padding: 15px; }
    .info-box { padding: 20px; border: 1px solid #ccc; border-radius: 8px; margin-top: 20px; background: #303094ff; }
  </style>
</head>

<body class="pg-interna com-barra fonte-<?php echo $tamanho_fonte; ?> tema-<?php echo $tema_atual; ?>">

  <?php
    $audio_controls = true;
    include __DIR__ . '/includes/barra.php';
  ?>

  <main>
    <h1 style="color:orange"><strong>Desperte o Herói que Existe em Você — O Poder dos Suplementos nas Suas Mãos!</strong></h1>
    <p style="color:white; background:#333; padding:5px;"><strong>Capitão América e Tempestade — Palestra Interativa sobre Suplementos</strong></p>
    
    <p style="color:orange">Capitão América:</p>
    <p style="color:white; background:#444; padding:10px; border-radius:5px;">
        Olá, pessoal! Eu sou o Capitão América, Steve Rogers. Tenho 1,88m, corpo atlético, postura firme e resistência adquirida com anos de treino e disciplina militar. Meu uniforme azul com detalhes em vermelho e branco, e a estrela no peito, simboliza coragem e liderança. Hoje vou guiá-los sobre suplementos, mostrando como eles podem apoiar o corpo e a mente durante a jornada de treino e saúde. E agora passo a vez para minha amiga e heroína, a Tempestade.
    </p>

    <p style="color:orange">Tempestade:</p>
    <p style="color:white; background:#444; padding:10px; border-radius:5px;">
        Olá, pessoal! Eu sou a Tempestade, Ororo Munroe. Tenho pele negra, cabelos brancos longos e olhos cinza intensos. Minha presença é segura e confiante, meu uniforme reflete controle e poder. Hoje vamos falar de **suplementos de forma geral**, lembrando que cada um tem seu papel, mas **não substituem treino, alimentação equilibrada ou descanso**. Por exemplo, whey e creatina são mencionados na página do site, com detalhes de como usar corretamente.
    </p>

    <p style="color:orange">Capitão América:</p>
    <p style="color:white; background:#444; padding:10px; border-radius:5px;">
        Exatamente! Suplementos são aliados — não mágicos. Eles ajudam a manter energia, força, resistência e recuperação. Mas devem ser usados com responsabilidade, orientação profissional e dentro dos limites do seu corpo. Nunca se esqueçam: **disciplina e consistência no treino são sempre o verdadeiro poder**. Agora passo a palavra novamente para a Tempestade.
    </p>

    <p style="color:orange">Tempestade:</p>
    <p style="color:white; background:#444; padding:10px; border-radius:5px;">
        Suplementos também podem beneficiar a mente. Energia, foco e bem-estar estão ligados à forma como você se alimenta e se suplementa. Mas **cuidado com exageros**: doses erradas ou uso sem acompanhamento podem causar efeitos adversos como insônia, alterações digestivas ou desequilíbrios nutricionais. É por isso que a orientação de um nutricionista ou médico é essencial. Agora deixo a palavra de volta para o Capitão América.
    </p>

    <p style="color:orange">Capitão América:</p>
    <p style="color:white; background:#444; padding:10px; border-radius:5px;">
        Vamos falar sobre responsabilidade. Muitos mitos cercam a suplementação: que fazem milagres, que substituem refeições, ou que são só para quem quer “ficar gigante”. Nada disso é verdade. Suplementos complementam, ajudam a recuperar e fortalecer, mas **o corpo precisa de treino e alimentação adequados**. E lembrem-se: a página do site já explica detalhadamente cada tipo de suplemento, seus benefícios e formas de uso. Passo de volta para a Tempestade.
    </p>

    <p style="color:orange">Tempestade:</p>
    <p style="color:white; background:#444; padding:10px; border-radius:5px;">
        Cada corpo é diferente. Idade, condição física, objetivos e histórico médico influenciam na escolha dos suplementos. Por isso, não sigam apenas opiniões aleatórias — busquem orientação profissional. E, pessoal, o equilíbrio é essencial: treino, descanso, alimentação e suplementação consciente formam a base da saúde e da performance. Capitão América, de volta para você.
    </p>

    <p style="color:orange">Capitão América:</p>
    <p style="color:white; background:#444; padding:10px; border-radius:5px;">
        Lembrando que cada escolha saudável é um passo para mais energia, força e equilíbrio. Suplementos, quando usados corretamente, ajudam a otimizar resultados e manter o corpo pronto para qualquer desafio. E nunca esqueçam: **o verdadeiro poder está no esforço diário, na disciplina e no cuidado com a própria saúde**. Tempestade, sua vez.
    </p>

    <p style="color:orange">Tempestade:</p>
    <p style="color:white; background:#444; padding:10px; border-radius:5px;">
        Cada um de vocês pode ser o herói da própria história. Suplementos são ferramentas que, aliados a treino, alimentação e descanso, ajudam a alcançar o máximo potencial de corpo e mente. Mantenham-se informados, responsáveis e conscientes. Nunca se trata de atalhos, mas de escolhas inteligentes para cuidar de si mesmo. Deixo a última palavra para o Capitão América.
    </p>

    <p style="color:orange">Capitão América:</p>
    
    <div style="background-color: #002244; color: white; padding: 20px; font-family: Arial, sans-serif; font-size: 18px; margin-bottom: 30px;">
        <ul style="list-style-type: disc; margin: 0; padding-left: 30px;">
            <li style="margin-bottom: 15px;">
                <strong style="color: #f7d04e;">Os suplementos essenciais:</strong> desde proteínas, vitaminas, até fórmulas avançadas que impulsionam seu corpo.
            </li>
            <li style="margin-bottom: 15px;">
                <strong style="color: #f7d04e;">Para que servem:</strong> o papel de cada suplemento para seu crescimento, recuperação e saúde.
            </li>
            <li style="margin-bottom: 15px;">
                <strong style="color: #f7d04e;">Composição detalhada:</strong> saiba exatamente o que você está colocando no seu corpo.
            </li>
            <li style="margin-bottom: 15px;">
                <strong style="color: #f7d04e;">Como usar com segurança:</strong> orientações para maximizar resultados e evitar efeitos colaterais.
            </li>
            <li style="margin-bottom: 15px;">
                <strong style="color: #f7d04e;">Dicas naturais e saudáveis:</strong> opções para quem quer o melhor do poder da natureza.
                <p style="color:white; margin-top:5px;">Prepare-se para elevar seu treino a um novo patamar. A jornada do herói começa com a decisão de ser melhor — e a força para isso está na sua mão.</p>
            </li>
        </ul>
    </div>

    <h1>Guia de Suplementos</h1>
    <p>Descubra qual suplemento é ideal para o seu objetivo:</p>

    <form action="" method="GET">
        <input type="hidden" name="tema" value="<?php echo $tema_atual; ?>">
        <input type="hidden" name="fonte" value="<?php echo $tamanho_fonte; ?>">

        <label for="supplements" style="font-weight:bold;">Escolha o suplemento:</label>
        <br>
        <select id="supplements" name="suplemento" style="padding: 5px; margin-bottom: 10px; font-size: 1rem;">
            <option value="">-- Selecione --</option>
            <option value="whey" <?php if($suplemento_escolhido == 'whey') echo 'selected'; ?>>Whey Protein</option>
            <option value="creatina" <?php if($suplemento_escolhido == 'creatina') echo 'selected'; ?>>Creatina</option>
            <option value="bcaa" <?php if($suplemento_escolhido == 'bcaa') echo 'selected'; ?>>BCAA</option>
        </select>
        
        <button type="submit" class="btn-nav" style="padding: 5px 15px; cursor: pointer;">Ver Informações</button>
    </form>

    <?php if ($suplemento_escolhido && isset($suplementosData[$suplemento_escolhido])): ?>
        <div id="info-supplement" class="info-box">
            <h2 style="margin-top:0;"><?php echo $suplementosData[$suplemento_escolhido]['nome']; ?></h2>
            <p><?php echo $suplementosData[$suplemento_escolhido]['desc']; ?></p>
        </div>
    <?php endif; ?>

    <hr>
    <a href="index.php?tema=<?php echo $tema_atual; ?>&fonte=<?php echo $tamanho_fonte; ?>" class="btn-nav-principal">
        Voltar ao Menu Principal
    </a>

  </main>

  <!-- SCRIPT JAVASCRIPT PARA ÁUDIO -->
  <script>
      var textoParaLer = <?php echo json_encode($texto_audio); ?>;
      var synthesis = window.speechSynthesis;
      var utterance = null;

      function lerTexto() {
          if (!textoParaLer) return;
          synthesis.cancel(); // Para falas anteriores

          utterance = new SpeechSynthesisUtterance(textoParaLer);
          utterance.lang = 'pt-BR';
          utterance.rate = 1.0;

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
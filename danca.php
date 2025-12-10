<?php
// --- LÓGICA PHP (Controla a acessibilidade sem JavaScript) ---

require_once __DIR__ . '/includes/init.php';
$ler_texto = $_GET['ler'] ?? 'nao';
$extra_params = ['ler' => $ler_texto];

// 3. Texto que será lido se a pessoa clicar em "Ouvir"
$texto_para_ler = "Você está na página de Dança Inclusiva. " .
                  "Abaixo temos um vídeo de um show especial. " .
                  "Descrição do vídeo: O vídeo mostra um palco iluminado com luzes azuis. " .
                  "Um dançarino cadeirante gira em sincronia com uma bailarina em pé ao som de música clássica.";

// Prepara o link do áudio (Google TTS)
$url_audio = "https://translate.google.com/translate_tts?ie=UTF-8&q=" . urlencode($texto_para_ler) . "&tl=pt-BR&client=tw-ob";
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Dança - Accessibility Fitness</title>
  <link rel="stylesheet" href="style.css">

  <style>
    /* Tamanhos de Fonte */
    body.fonte-pequeno { font-size: 14px; }
    body.fonte-medio   { font-size: 18px; }
    body.fonte-grande  { font-size: 24px; }

    /* Alto Contraste */
    body.tema-alto-contraste { background-color: black !important; color: yellow !important; }
    body.tema-alto-contraste a { color: #00FF00 !important; }
    body.tema-alto-contraste .info-box { background-color: #333; color: white; border: 1px solid white; }
    body.tema-alto-contraste .descricao-video { background-color: #222; color: yellow; border-left: 4px solid yellow; }

    /* Estilo da Barra */
    #barra-acessibilidade { padding: 10px; background: #eee; text-align: center; border-bottom: 2px solid #ccc; }
    body.tema-alto-contraste #barra-acessibilidade { background: #000; border-bottom: 1px solid yellow; }
    
    .btn-acess {
        text-decoration: none; padding: 5px 10px; background: #007bff; color: white; 
        border-radius: 4px; margin: 0 5px; display: inline-block;
    }
    
    /* Estilo da Descrição do Vídeo */
    .descricao-video {
        margin-top: 15px;
        padding: 15px;
        background-color: #f8f9fa;
        border-left: 5px solid #007bff;
        line-height: 1.5;
    }
  </style>
</head>

<body class="pg-interna com-barra fonte-<?php echo $tamanho_fonte; ?> tema-<?php echo $tema_atual; ?>">

  <?php
    $audio_controls = false;
    include __DIR__ . '/includes/barra.php';
  ?>
  <?php if($ler_texto == 'sim'): ?>
        <a href="<?php echo criarLink(['ler' => 'nao'], $extra_params); ?>" class="btn-acess" style="background:red; display:inline-block; margin-top:10px;">⏹️ Parar</a>
        <div style="margin-top:10px;">
            <audio controls autoplay>
                <source src="<?php echo $url_audio; ?>" type="audio/mpeg">
            </audio>
            <p><small>Lendo descrição...</small></p>
        </div>
    <?php else: ?>
        <a href="<?php echo criarLink(['ler' => 'sim'], $extra_params); ?>" class="btn-acess" style="display:inline-block; margin-top:10px;">🔊 Ouvir Página</a>
    <?php endif; ?>

  <main>
    <h1>Dança Inclusiva</h1>
    
    <div class="info-box">
      <h2>Show Especial</h2>
      
      <video controls width="100%">
        <source src="videos/video12.mp4" type="video/mp4">
        Seu navegador não suporta a tag de vídeo.
      </video>

      <div class="descricao-video">
        <h3>Para cegos e baixa visão: O que acontece no vídeo?</h3>
        <p>
            O vídeo mostra um palco de teatro iluminado com focos de luz azul. 
            No centro, um dançarino em cadeira de rodas, vestido de preto, realiza movimentos de giro rápido em sincronia com uma bailarina que está de pé, vestida de branco.
            Eles se aproximam, dão as mãos e giram juntos. Ao fundo, é possível ouvir a música clássica e, no final, os aplausos da plateia.
        </p>
      </div>

    </div>
  </main>

  </body>
</html>


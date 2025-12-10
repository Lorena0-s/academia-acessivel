<?php
// --- LÓGICA PHP (Padrão para todas as páginas) ---

require_once __DIR__ . '/includes/init.php';
$ler_texto = $_GET['ler'] ?? 'nao';
$extra_params = ['ler' => $ler_texto];

// Texto de boas-vindas para o áudio
$texto_audio = "Bem-vindo ao Accessibility Fitness. Escolha sua modalidade no menu abaixo: " .
               "Guia de Treinos, Anabolizantes, Suplementos, Lutas, Dança, Depoimentos e Sobre o Projeto.";

$url_audio = "https://translate.google.com/translate_tts?ie=UTF-8&q=" . urlencode($texto_audio) . "&tl=pt-BR&client=tw-ob";
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Home - Accessibility Fitness</title>
  <link rel="stylesheet" href="style.css">

  <style>

    /* Classes de Acessibilidade (PHP) */
    body.fonte-pequeno { font-size: 14px; }
    body.fonte-medio   { font-size: 18px; }
    body.fonte-grande  { font-size: 24px; }

    /* Alto Contraste */
    body.tema-alto-contraste { background-color: black !important; color: yellow !important; }
    body.tema-alto-contraste a.btn-nav { 
        background-color: #333 !important; 
        color: yellow !important; 
        border: 2px solid yellow !important;
    }
    body.tema-alto-contraste .frase-home { color: #00FF00 !important; }

    /* Barra Superior */
    #barra-acessibilidade { padding: 10px; background: #eee; text-align: center; border-bottom: 2px solid #ccc; margin-bottom: 20px;}
    body.tema-alto-contraste #barra-acessibilidade { background: #000; border-bottom: 1px solid yellow; }
    
    .btn-acess {
        text-decoration: none; padding: 5px 10px; background: #007bff; color: white; 
        border-radius: 4px; margin: 0 5px; display: inline-block; font-size: 1rem;
    }
  </style>
</head>

<body class="pg-home com-barra fonte-<?php echo $tamanho_fonte; ?> tema-<?php echo $tema_atual; ?>">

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
        </div>
    <?php else: ?>
        <a href="<?php echo criarLink(['ler' => 'sim'], $extra_params); ?>" class="btn-acess" style="display:inline-block; margin-top:10px;">🔊 Ouvir Menu</a>
    <?php endif; ?>

  <main>
    <h1>Accessibility Fitness</h1>
    <p>Escolha sua modalidade e comece seu treino heroico!</p>

    <nav class="menu-botoes">
      <a href="treino.php" class="btn-nav">💪 Guia de Treinos</a>
      
      <a href="anabolizantes.php" class="btn-nav">💊 Anabolizantes (Info)</a>
      
      <a href="suplementos.php" class="btn-nav">🥤 Suplementos</a>
      <a href="lutas.php" class="btn-nav">🥋 Lutas</a>
      
      <a href="danca.php" class="btn-nav">💃 Dança</a>
      
      <a href="depoimentos.php" class="btn-nav">🎥 Depoimentos</a>
      
      <a href="contato.html" class="btn-nav">📞 Contato</a>
      <a href="login.php" class="btn-nav">🔐 Login</a>
      
      <a href="index.php" class="btn-nav">ℹ️ Sobre o Projeto</a>
    </nav>

    <div class="frase-home">
      <p><em>"O impossível só existe até alguém provar o contrário."</em></p>
    </div>
  </main>

  </body>

</html>


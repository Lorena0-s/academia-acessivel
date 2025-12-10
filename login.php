<?php
// --- LÓGICA PHP ---

require_once __DIR__ . '/includes/init.php';

// 2. LÓGICA DE LOGIN SIMPLIFICADA (PHP)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    if (!empty($email) && !empty($senha)) {
        // Redireciona para a Home (index.php) mantendo a acessibilidade
        header("Location: index.php?tema=$tema_atual&fonte=$tamanho_fonte");
        exit;
    } else {
        $erro = "Por favor, preencha todos os campos!";
    }
}

// Texto para o áudio (será lido pelo JS)
$texto_audio = "Tela de Login do Accessibility Fitness. Por favor, digite seu e-mail e senha para entrar.";
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Accessibility Fitness</title>
  <link rel="stylesheet" href="style.css">

  <style>
    /* CSS para Acessibilidade Dinâmica */
    body { font-family: sans-serif; line-height: 1.6; margin: 0; }

    body.fonte-pequeno { font-size: 14px; }
    body.fonte-medio   { font-size: 18px; }
    body.fonte-grande  { font-size: 24px; }

    body.tema-alto-contraste { background-color: black !important; color: yellow !important; }
    body.tema-alto-contraste input { background-color: #333; color: white; border: 1px solid yellow; }
    body.tema-alto-contraste button { background-color: yellow; color: black; font-weight: bold; border: 1px solid white; }
    body.tema-alto-contraste a { color: #00FF00 !important; }

    /* Barra Superior */
    #barra-acessibilidade { padding: 15px; background: #eee; text-align: center; border-bottom: 2px solid #ccc; margin-bottom: 20px;}
    body.tema-alto-contraste #barra-acessibilidade { background: #000; border-bottom: 1px solid yellow; }
    
    .btn-acess {
        text-decoration: none; padding: 8px 12px; background: #007bff; color: white; 
        border-radius: 4px; margin: 0 5px; display: inline-block; font-size: 1rem;
        cursor: pointer; border: none; font-weight: bold; font-family: inherit;
    }

    /* Layout */
    .login-container { max-width: 400px; margin: 0 auto; padding: 20px; text-align: center; }
    input { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
    button[type="submit"] { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; font-size: 1.1rem; margin-top: 10px; }
    
    /* Mensagem de Erro */
    .msg-erro { color: red; font-weight: bold; margin-bottom: 15px; background: #ffe6e6; padding: 10px; border: 1px solid red; }
  </style>
</head>

<body class="pg-login com-barra fonte-<?php echo $tamanho_fonte; ?> tema-<?php echo $tema_atual; ?>">

  <?php
    $audio_controls = true;
    $extra_params = [];
    include __DIR__ . '/includes/barra.php';
  ?>

  <main class="login-container">
    <header>
      <h2>Accessibility Fitness</h2>
      <p>Bem-vindo ao treino com liberdade.</p>
    </header>

    <?php if (isset($erro)): ?>
        <p class="msg-erro"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form action="" method="POST">
      <!-- Mantém acessibilidade ao dar erro e recarregar -->
      <input type="hidden" name="tema" value="<?php echo $tema_atual; ?>">
      <input type="hidden" name="fonte" value="<?php echo $tamanho_fonte; ?>">

      <div style="text-align: left;">
        <label for="email" style="display:block; font-weight:bold;">E-mail</label>
        <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required>
      </div>
      
      <div style="text-align: left;">
        <label for="senha" style="display:block; font-weight:bold;">Senha</label>
        <input type="password" id="senha" name="senha" required>
      </div>
      
      <button type="submit">Entrar</button>
    </form>
    
    <p class="login-ajuda" style="margin-top: 20px;">
      <a href="contato.html">Precisa de ajuda?</a>
      <a href="index.php" class="nav-btn-redondo">Início</a>

    </p>
  </main>

  <!-- SCRIPT JAVASCRIPT PARA ÁUDIO -->
  <script>
      var textoParaLer = <?php echo json_encode($texto_audio); ?>;
      var synthesis = window.speechSynthesis;
      var utterance = null;

      function lerTexto() {
          if (!textoParaLer) return;

          synthesis.cancel(); // Cancela falas anteriores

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
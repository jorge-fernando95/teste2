<?php
require_once 'conexao.php';
require_once 'funcoes.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$mensagem = '';
$telefone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // usar filter_input + trim
    $telefone = trim(filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING) ?? '');
    $senha = trim(filter_input(INPUT_POST, 'senha', FILTER_UNSAFE_RAW) ?? '');

    // validações simples
    if ($telefone === '' || $senha === '') {
        $mensagem = "Preencha telefone e senha.";
    } else {
        // loginTelefone deve retornar true/false e aceitar $conn
        if (loginTelefone($senha, $telefone, $conn)) {
            // opcional: setar sessão do usuário aqui (ex: $_SESSION['usuario_id'] = $id;)
           header("Location: index.php");
            exit;
        } else {
            $mensagem = "Senha ou Telefone não encontrado. Cadastre-se primeiro.";
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>FinBot - Login</title>
<link rel="stylesheet" href="assets/login.css">

</head>
<body>
<header class="topo">FINBOT</header>

<main class="container">
  <div class="card form-card">
    <h2>Entrar com Telefone</h2>

    <?php if ($mensagem): ?>
      <p class="aviso"><?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" novalidate>
      <label for="telefone">Digite seu número de telefone</label>
      <input id="telefone" type="tel" name="telefone"
             value="<?php echo htmlspecialchars($telefone, ENT_QUOTES, 'UTF-8'); ?>"
             required placeholder="Ex: 999204591" pattern="[0-9]{8,15}">

      <label for="senha">Senha</label>
      <input id="senha" type="password" name="senha" required>

      <button type="submit" class="botao-primario">Entrar</button>
    </form>

    <p>Não tem conta? <a href="registro.php">Cadastre-se</a></p>
  </div>
</main>

          <!-- JavaScript -->
  <script src="assets/login.js"></script>

</body>
</html>

<?php
require_once 'conexao.php';
require_once 'funcoes.php';

$mensagem = '';
$nome = '';
$email = '';
$senha = '';
$telefone = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $telefone = $_POST['telefone'] ?? '';

    $telefoneLimpo = str_replace(' ', '', $telefone);
    

    // Verifica e-mail
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resEmail = $stmt->get_result();

    // Verifica telefone
    $stmt2 = $conn->prepare("SELECT id FROM usuarios WHERE telefone = ?");
    $stmt2->bind_param("s", $telefoneCompleto);
    $stmt2->execute();
    $resTel = $stmt2->get_result();

    if ($resEmail->num_rows > 0) {
        $mensagem = "Erro: Este e-mail já está em uso.";
    } elseif ($resTel->num_rows > 0) {
        $mensagem = "Erro: Este telefone já está em uso.";
    } else {
        if (registro($nome, $email, $senha, $telefone, $conn)) {
            $mensagem = "Cadastro realizado! Você já pode fazer login.";
            $nome = $email = $senha = $telefone = '';
            
        } else {
            $mensagem = "Erro ao cadastrar. Tente novamente.";
        }
    }
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Registrar - FINBOT</title>
<link rel="stylesheet" href="assets/login.css">

</head>
<body>
<header class="topo">FINBOT</header>

<main class="container">
<div class="card form-card">
<h2>Registrar Usuário</h2>

<?php if ($mensagem): ?>
<p class="aviso"><?php echo htmlspecialchars($mensagem); ?></p>
<?php endif; ?>

<form method="POST">
<label>Nome</label>
<input type="text" name="nome" value="<?php echo htmlspecialchars($nome); ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

<label>Senha</label>
<input type="password" name="senha" required>



<label>Telefone</label>
<input id="telefone" type="tel" name="telefone" value="<?php echo htmlspecialchars($telefone); ?>" required placeholder="Ex: 999204591">

<button type="submit">Cadastrar</button>
</form>

<p>Já tem conta? <a href="login.php">Fazer Login</a></p>
</div>
</main>

            <!-- JavaScript -->
  <script src="assets/registro.js"></script>
</body>
</html>

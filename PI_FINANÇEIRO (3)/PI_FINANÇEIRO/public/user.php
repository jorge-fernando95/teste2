<?php
require_once 'conexao.php';
require_once 'funcoes.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id']; // <-- Agora a variável existe

// --- TRATAMENTO DO UPLOAD DE FOTO ---
$mensagemUpload = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['upload-foto'])) {
    $file = $_FILES['upload-foto'];

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $mensagemUpload = "Erro no upload do arquivo.";
    } elseif ($file['size'] > $maxSize) {
        $mensagemUpload = "Arquivo muito grande. Máx 2MB.";
    } elseif (!in_array(mime_content_type($file['tmp_name']), $allowedTypes)) {
        $mensagemUpload = "Tipo de arquivo não permitido. Use JPG, PNG ou WEBP.";
    } else {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $novoNome = 'user_' . $usuario_id . '_' . time() . '.' . $ext;
        $destino = $uploadDir . $novoNome;

        if (move_uploaded_file($file['tmp_name'], $destino)) {
            $caminhoRelativo = 'uploads/' . $novoNome;
            $stmtUp = $conn->prepare("UPDATE usuarios SET foto = ? WHERE id = ?");
            $stmtUp->bind_param('si', $caminhoRelativo, $usuario_id);
            $stmtUp->execute();
            $stmtUp->close();
            $mensagemUpload = "Foto atualizada com sucesso.";
        } else {
            $mensagemUpload = "Falha ao mover o arquivo.";
        }
    }
}

// --- BUSCA DADOS DO USUÁRIO ---
$stmt = $conn->prepare("SELECT nome, email, senha, foto FROM usuarios WHERE id = ?");
$stmt->bind_param('i', $usuario_id);
$stmt->execute();
$stmt->bind_result($nomeUsuario, $emailUsuario, $senhaHash, $fotoUsuario);
$stmt->fetch();
$stmt->close();

$nomeUsuario = $nomeUsuario ?? 'Usuário';
$emailUsuario = $emailUsuario ?? '';
$senhaHash = $senhaHash ?? '';
$fotoUsuario = $fotoUsuario ?: 'assets/img/img-use.png';

// --- Função para mascarar hash ---
function mascarar_hash($hash) {
    if (empty($hash)) return '';
    return substr($hash, 0, 10) . '...' . substr($hash, -6);
}

$senhaMascarada = mascarar_hash($senhaHash);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Perfil | FinBot</title>
<link rel="icon" href="paletadesonhos.png" type="image/png">
<link rel="stylesheet" href="assets/user.css">
</head>
<body>

<section class="perfil-container">
  <div class="logo">
    <img src="assets/img/chatbot-img.webp" alt="Logo FinBot">
  </div>

  <h1 class="titulo">Perfil do Usuário</h1>

  <div class="cartao">
    <div class="foto-perfil">
      <img id="preview-imagem" class="profile-img" src="<?php echo htmlspecialchars($fotoUsuario); ?>" alt="Foto do Perfil">
    </div>
    <h2 id="nome-cartao">Olá, <?php echo htmlspecialchars($nomeUsuario); ?>!</h2>
    <p id="descricao-cartao">Bem-vindo ao FINBOT</p>

    <div class="dados-login">
      <p><span class="label">Suas informações pessoais de login são:</span></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($emailUsuario); ?></p>
      <p><strong>Senha (hash criptografado):</strong> <?php echo htmlspecialchars($senhaMascarada); ?></p>
      <p style="font-size:0.9em;color:#f7f7f7;opacity:0.9;margin-top:8px;">
        Nota: por segurança, a senha é armazenada como hash. Nunca exibimos a senha em texto claro.
      </p>
    </div>

    <form method="post" enctype="multipart/form-data" style="margin-top: 16px;">
      <label class="upload-label" for="upload-foto">📸 Alterar Foto</label>
      <input type="file" id="upload-foto" name="upload-foto" accept="image/*" style="display:none;" onchange="this.form.submit()">
      <noscript>
        <button type="submit" class="botao-primario" style="display:block;margin:12px auto;">Enviar Foto</button>
      </noscript>
      <br><br>

      <div id="voltar-btn">
        <button type="button" class="botao-primario" id="btn-voltar">⬅ Voltar</button>
      </div>
    </form>

    <?php if (!empty($mensagemUpload)): ?>
      <div class="mensagem"><?php echo htmlspecialchars($mensagemUpload); ?></div>
    <?php endif; ?>
  </div>
</section>

<script>
document.getElementById('btn-voltar').addEventListener('click', () => {
  window.location.href = 'index.php';
});
</script>

</body>
</html>

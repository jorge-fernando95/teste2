<?php
session_start();
require_once 'conexao.php';

$fotoUsuario = 'assets/img/img-use.png';

if (isset($_SESSION['usuario_id'])) {
    $usuario_id = intval($_SESSION['usuario_id']);
    if ($stmt = $conn->prepare("SELECT foto FROM usuarios WHERE id = ?")) {
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $stmt->bind_result($fotoBanco);
        $stmt->fetch();
        $stmt->close();

        if (!empty($fotoBanco)) {
            $fotoUsuario = $fotoBanco;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FinBot</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
  <div class="container">

    <a class="navbar-brand fw-bold" href="#">💸 FinBot</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item"><a class="nav-link" href="#features">Como Funciona</a></li>
        <li class="nav-item"><a class="nav-link" href="#beneficios">Vantagens</a></li>
        <li class="nav-item"><a class="nav-link" href="#depoimentos">Depoimentos</a></li>
        <li class="nav-item"><a class="nav-link" href="#sobre">Sobre</a></li>

        <li class="nav-item ms-2">
          <a href="login.php" class="btn btn-success rounded-pill px-3">Entrar</a>
        </li>

        <li class="nav-item ms-2">
          <img src="<?php echo htmlspecialchars($fotoUsuario); ?>" 
               height="40" class="rounded-circle"
               style="cursor:pointer;"
               onclick="window.location.href='user.php'">
        </li>

      </ul>
    </div>

  </div>
</nav>

<!-- HERO -->
<section class="py-5 bg-success text-white">
  <div class="container">
    <div class="row align-items-center">

      <div class="col-md-6">
        <h2>Controle seu dinheiro direto no <span>WhatsApp</span></h2>
        <p>Envie mensagens como <strong>"Gastei 30 reais com comida"</strong> e o FinBot registra tudo.</p>

        <a href="#" class="btn btn-light text-success fw-bold">Começar agora</a>
      </div>

      <div class="col-md-6 text-center">
        <img src="assets/img/chatbot-img.jpg" class="img-fluid" style="max-width:300px;">
      </div>

    </div>
  </div>
</section>

<!-- COMO FUNCIONA -->
<section id="features" class="py-5">
  <div class="container text-center">
    <h3 class="mb-4">💬 Como funciona</h3>

    <div class="row g-4">

      <div class="col-md-4">
        <div class="card shadow h-100">
          <div class="card-body">
            <h5>1️⃣ Envie uma mensagem</h5>
            <p>Diga "Gastei 50 reais com transporte"</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow h-100">
          <div class="card-body">
            <h5>2️⃣ Organização automática</h5>
            <p>O FinBot salva tudo automaticamente</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow h-100">
          <div class="card-body">
            <h5>3️⃣ Veja relatórios</h5>
            <p>Acompanhe seus gastos facilmente</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- BENEFÍCIOS -->
<section id="beneficios" class="py-5 bg-light">
  <div class="container text-center">
    <h3 class="mb-4">✨ Vantagens</h3>

    <div class="row g-4">

      <div class="col-md-3">
        <div class="card shadow h-100">
          <div class="card-body">
            ⚡ Praticidade
            <p class="text-muted small">
      Gerencie suas finanças de forma rápida e simples no dia a dia.
    </p>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card shadow h-100">
          <div class="card-body">
            📊 Relatórios
             <p class="text-muted small">
      Visualize seus gastos e lucros com relatórios claros e organizados.
    </p>

          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card shadow h-100">
          <div class="card-body">
            🔒 Segurança
            <p class="text-muted small">
      Seus dados protegidos com segurança e privacidade.
    </p>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card shadow h-100">
          <div class="card-body">
            🎯 Metas
            <p class="text-muted small">
      Defina objetivos financeiros e acompanhe seu progresso.
    </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- DEPOIMENTOS -->
<section id="depoimentos" class="py-5">
  <div class="container text-center">
    <h3 class="mb-4">💚 Depoimentos</h3>

    <div class="row g-4">

      <div class="col-md-4">
        <div class="card shadow-sm p-3 h-100">
          <p>"Nunca consegui controlar meus gastos..."</p>
          <strong>— Ana Paula</strong>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm p-3 h-100">
          <p>"Simplesmente incrível!"</p>
          <strong>— Carlos</strong>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm p-3 h-100">
          <p>"Economizei mais de R$ 500..."</p>
          <strong>— Júlia</strong>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- SOBRE -->
<section id="sobre" class="py-5 bg-light">
  <div class="container text-center">
    <h3>💡 Sobre</h3>
    <p>O FinBot ajuda você a controlar suas finanças de forma simples.</p>
  </div>
</section>

<!-- CONTATO -->
<section class="py-5">
  <div class="container text-center">
    <h3>📧 Newsletter</h3>

    <form class="d-flex justify-content-center gap-2">
      <input type="email" class="form-control w-50" placeholder="Seu e-mail">
      <button class="btn btn-success">Enviar</button>
    </form>

  </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">
  <p>© 2026 FinBot</p>
</footer>

<!-- CHAT BOTÃO -->
<button class="btn btn-primary rounded-circle position-fixed bottom-0 end-0 m-4"
        data-bs-toggle="modal"
        data-bs-target="#chatModal">
  💬
</button>

<!-- MODAL -->
<div class="modal fade" id="chatModal">
  <div class="modal-dialog modal-dialog-end">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5>FinBot</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="chat-body">
        <div class="alert alert-secondary">Olá 👋</div>
        <div class="d-flex flex-wrap gap-2 mb-3">

  <button class="btn btn-outline-secondary btn-sm q-btn"
          data-answer="Você pode registrar gastos enviando mensagens como: 'Gastei 50 reais com comida'.">
    Como funciona?
  </button>

  <button class="btn btn-outline-secondary btn-sm q-btn"
          data-answer="Sim! Seus dados são protegidos com segurança.">
    É seguro?
  </button>

  <button class="btn btn-outline-secondary btn-sm q-btn"
          data-answer="Sim! Você pode acessar relatórios diretamente pelo sistema.">
    Tem relatório?
  </button>

  <button class="btn btn-outline-secondary btn-sm q-btn"
          data-answer="Você pode usar o FinBot pelo WhatsApp ou pelo sistema.">
    Onde usar?
  </button>

</div>

      
      </div>
      
      

      <div class="modal-footer">
        <input type="text" id="userInput" class="form-control">
        <button id="sendBtn" class="btn btn-success">Enviar</button>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
// CHAT
const chatBody = document.getElementById("chat-body");
const sendBtn = document.getElementById("sendBtn");
const userInput = document.getElementById("userInput");
                
function showMessage(text, sender) {
  const msg = document.createElement("div");
  msg.classList.add("chat-message", sender);
  msg.textContent = text;
  chatBody.appendChild(msg);
  chatBody.scrollTop = chatBody.scrollHeight;
}

// Enviar mensagem
if (sendBtn) {
  sendBtn.addEventListener("click", () => {
    const text = userInput.value.trim();
    if (!text) return;

    showMessage(text, "user");
    userInput.value = "";

    setTimeout(() => {
      showMessage("Desculpe, ainda não entendo tudo 😅.", "bot");
    }, 700);
  });
}

// Clique nas perguntas prontas
document.addEventListener("click", function(e) {
  if (e.target.classList.contains("q-btn")) {

    const question = e.target.textContent;
    const answer = e.target.getAttribute("data-answer");

    showMessage(question, "user");

    setTimeout(() => {
      showMessage(answer, "bot");
    }, 600);
  }
});

</script>

</body>
</html>

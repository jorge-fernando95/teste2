
// Efeitos de rolagem

document.addEventListener("DOMContentLoaded", () => {
  const animated = document.querySelectorAll(".fade-in, .slide-up");

  function checkScroll() {
    const windowHeight = window.innerHeight;
    animated.forEach(el => {
      const rect = el.getBoundingClientRect();
      if (rect.top < windowHeight - 100) el.classList.add("visible");
    });
  }

  window.addEventListener("scroll", checkScroll);
  checkScroll();
});

// Animação de clique suave nos botões

const btns = document.querySelectorAll(".btn");
btns.forEach(btn => {
  btn.addEventListener("mousedown", () => btn.style.transform = "scale(0.95)");
  btn.addEventListener("mouseup", () => btn.style.transform = "scale(1)");
});


// CHAT FUNCIONAL

const chatBtn = document.getElementById("chat-btn");
const chatModal = document.getElementById("chat-modal");
const closeChat = document.getElementById("close-chat");
const chatBody = document.getElementById("chat-body");
const sendBtn = document.getElementById("sendBtn");
const userInput = document.getElementById("userInput");
const questionBtns = document.querySelectorAll(".q-btn");

chatBtn.addEventListener("click", () => chatModal.style.display = "block");
closeChat.addEventListener("click", () => chatModal.style.display = "none");

function showMessage(text, sender) {
  const msg = document.createElement("div");
  msg.classList.add("chat-message", sender);
  msg.textContent = text;
  chatBody.appendChild(msg);
  chatBody.scrollTop = chatBody.scrollHeight;
}

sendBtn.addEventListener("click", () => {
  const text = userInput.value.trim();
  if (!text) return;
  showMessage(text, "user");
  userInput.value = "";

  setTimeout(() => {
    showMessage("Desculpe, ainda não entendo tudo 😅. Mas você pode tentar uma das perguntas abaixo!", "bot");
  }, 700);
});

// Perguntas pré-definidas

questionBtns.forEach(btn => {
  btn.addEventListener("click", () => {
    const question = btn.textContent;
    const answer = btn.getAttribute("data-answer");
    showMessage(question, "user");

    setTimeout(() => {
      showMessage(answer, "bot");
    }, 600);
  });
});


// ENVIO DE NEWSLETTER VIA PHP

const newsletterForm = document.getElementById("newsletterForm");

newsletterForm.addEventListener("submit", (e) => {
  e.preventDefault();
  const formData = new FormData(newsletterForm);

  fetch("enviar_email.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(res => {
    if(res === "success") {
      alert("Obrigado! Seu email foi enviado com sucesso.");
      newsletterForm.reset();
    } else {
      alert("Ocorreu um erro. Tente novamente.");
    }
  })
  .catch(() => alert("Ocorreu um erro. Tente novamente."));
});

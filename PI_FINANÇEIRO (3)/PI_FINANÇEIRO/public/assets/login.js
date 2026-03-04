/* opcional: máscara/validação do telefone */
const telefoneInput = document.getElementById('telefone');

// Exemplo simples: permitir só números
telefoneInput.addEventListener('input', () => {
  telefoneInput.value = telefoneInput.value.replace(/\D/g,'');
});


// Função do botão Voltar
const voltarBtn = document.getElementById('botao-primario');
if (botao-primario) {
  voltarBtn.addEventListener('click', () => {
    window.location.href = 'index.php';
  });
}

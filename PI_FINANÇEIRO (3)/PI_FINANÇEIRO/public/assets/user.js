// Preview da imagem 
const inputFoto = document.getElementById('upload-foto');
const previewImagem = document.getElementById('preview-imagem');

if (inputFoto && previewImagem) {
  inputFoto.addEventListener('change', function (event) {
    const arquivo = event.target.files[0];
    if (arquivo) {
      const leitor = new FileReader();
      leitor.onload = function (e) {
        previewImagem.src = e.target.result;
      };
      leitor.readAsDataURL(arquivo);
    }
  });
}

// Preenche automaticamente os dados do usuário logado 
document.addEventListener('DOMContentLoaded', () => {
  const usuarioLogado = JSON.parse(localStorage.getItem('usuarioLogado')) || null;
  const artistas = JSON.parse(localStorage.getItem('artistas')) || [];

  if (usuarioLogado && usuarioLogado.email) {
    const artistaExistente = artistas.find(a => a.email === usuarioLogado.email);
    if (artistaExistente) {
      const campos = [
        'nome', 'profissao', 'idade', 'local', 'sobre',
        'nome-cartao', 'descricao-cartao'
      ];
      campos.forEach(campo => {
        const el = document.getElementById(campo);
        if (el && artistaExistente[campo.replace('-', '')]) {
          el.textContent = artistaExistente[campo.replace('-', '')];
        }
      });
      if (artistaExistente.foto && previewImagem) {
        previewImagem.src = artistaExistente.foto;
      }
    }
  }
});

// Salvar artista no localStorage 
const salvarBtn = document.getElementById('salvar-artista');
if (salvarBtn) {
  salvarBtn.addEventListener('click', () => {
    const usuarioLogado = JSON.parse(localStorage.getItem('usuarioLogado')) || null;
    const usuarios = JSON.parse(localStorage.getItem('usuarios')) || [];

    let email = '', senha = '';
    if (usuarioLogado && usuarioLogado.email) {
      email = usuarioLogado.email;
      const usuario = usuarios.find(u => u.email === email);
      if (usuario) senha = usuario.senha;
    }

    const artista = {
      nome: document.getElementById('nome')?.textContent || '',
      profissao: document.getElementById('profissao')?.textContent || '',
      idade: document.getElementById('idade')?.textContent || '',
      local: document.getElementById('local')?.textContent || '',
      sobre: document.getElementById('sobre')?.textContent || '',
      foto: previewImagem?.src || '',
      nomeCartao: document.getElementById('nome-cartao')?.textContent || '',
      descricaoCartao: document.getElementById('descricao-cartao')?.textContent || '',
      email,
      senha
    };

    let artistas = JSON.parse(localStorage.getItem('artistas')) || [];
    const indexExistente = artistas.findIndex(a => a.email === artista.email);

    if (indexExistente >= 0) {
      artistas[indexExistente] = artista;
    } else {
      artistas.push(artista);
    }

    localStorage.setItem('artistas', JSON.stringify(artistas));
    alert('Perfil atualizado com sucesso!');
  });
}

// Função do botão Voltar
const voltarBtn = document.getElementById('voltar-btn');
if (voltarBtn) {
  voltarBtn.addEventListener('click', () => {
    window.location.href = 'index.php';
  });
}

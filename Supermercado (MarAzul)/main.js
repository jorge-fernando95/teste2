let Carrinho = JSON.parse(localStorage.getItem("Carrinho")) || [] //|| or ou
//recupera os itens do Carrinho salvo no localStorage (se existir) //se não houver nada salvo, cria um Carrinho vazio[]

function adicionarproduto(nome, preco, imagem){
    const index = Carrinho.findIndex(p => p.nome === nome);

    if(index !== -1){
        Carrinho[index].quantidade += 1;
    } else {
        Carrinho.push({nome, preco, imagem, quantidade: 1});
    }

    salvarCarrinho();
    atualizarCarrinho();
    
    // Altere aqui para garantir que o carrinho apareça ao adicionar
    document.querySelector('.Carrinho').style.display = 'block';


    salvarCarrinho() // salva o Carrinho no localStorage
    atualizarCarrinho() // atualizar a lista de itens exibida na
    mostrarCarrinho() // garantir que o Carrinho fique visível
}

function removerProduto(index){
    Carrinho.splice(index, 1) // remove o item do Carrinho pelo indice (posição)
    salvarCarrinho() // salva o Carrinho no LocalStorage
    atualizarCarrinho() // atualiza a lista de itens exibida na

}

function atualizarCarrinho(){
    const listarcarrinho = document.querySelector(".listar-Carrinho") //cria um <li> para cada produto
    listarcarrinho.innerHTML = "" // limpa a lista de exibição antes de renderizar de novo

    Carrinho.forEach((produto, index) => {
        const li = document.createElement("li") //cria um <li> para cada produto
        li.innerHTML = `
        <img src="${produto.imagem}" width="50">
        <span>${produto.nome}</span>
        <span>Qtd:${produto.quantidade}</span>
        <span>${(produto.preco * produto.quantidade).toFixed(2).replace('.',',')}</span>
        <button onclick="removerProduto(${index})">Remover</button>
        `
    //Mostra a imagem, nome, quantidade, valor total (preço x quantidade) e cria um botão para remover o produto.
                listarcarrinho.appendChild(li)
                //adiciona o item na lista do Carrinho
    });
    const total = Carrinho.reduce((soma,p)=> soma + p.preco * p.quantidade,0)

    document.querySelector(".total-Carrinho").innerText = total.toFixed(2).replace('.',',')
    //Mostra o valor total formatado (duas casas decimais, vírgula em vez de ponto)
}

// Altere de ToggleCarrinho para toggleCarrinho (t minúsculo)
function toggleCarrinho() {
    const carrinhoDiv = document.querySelector('.Carrinho');
    
    // Se estiver visível, esconde. Se estiver escondido, mostra.
    if (carrinhoDiv.style.display === 'block') {
        carrinhoDiv.style.display = 'none';
    } else {
        carrinhoDiv.style.display = 'block';
    }
}

function salvarCarrinho(){
    localStorage.setItem("Carrinho", JSON.stringify(Carrinho))
}
//integração com paypal

paypal.Buttons({
    createOrder:(data, actions) =>{
        if(Carrinho.length === 0){
            alert("o Carrinho está vazio")
            return
            //Se Carrinho vazio, não cria pedido
        }

       const total = Carrinho.reduce((total, p) => total + p.preco * p.quantidade, 0) // calcula o total da compra
        //criando a ordem de pagamento com o valor total em reais
        return actions.order.create({
            purchase_units: [{
                amount: {
                    currency_code: "BRL",
                    value: total.toFixed(2)
                }
            }]
        })
    },
    

onApprove:(data, actions)=>{
    return actions.order.capture().then(details => {
        alert(`Pagamento ralizado com sucesso por ${details.payer.name.given_name}!`)
        //Exibe mensagem de sucesso com o nome do pagador
        Carrinho = [] //esvaziando o Carrinho após a confirmação do pagamento
        salvarCarrinho() //atualizando o localStorage (limpa)
        atualizarCarrinho()
        document.querySelector(`.Carrinho`).style.display = 'none';
    })
},
  // Tratando erros de pagamento
    onError: err =>{
        console.error("Erro no PayPal:", err)
        alert(`Erro no pagamento: ${err.message || "Erro desconhecido"}`)
    }
}).render("#paypal-button-container") // renderizar o botão do PayPal com a div paypal-button-container
 
/*Inicializando o Carrinho */
 
document.addEventListener('DOMContentLoaded',() => {
    atualizarCarrinho()
    //Assim que a página carrega, atualiza a exibição do Carrinho e mostra os itens que estavam salvos no localStrirage.
})
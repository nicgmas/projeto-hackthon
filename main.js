const mural = document.getElementById("mural");
const form = document.getElementById("formMensagem");
const inputTexto = document.getElementById("texto");
const inputNome = document.getElementById("nome");

function carregarMensagens() {
    fetch('ler.php')
        .then(resposta => {
            if (!resposta.ok) throw new Error('Erro HTTP: ' + resposta.status);
            return resposta.json();
        })
        .then(dados => {
            if (dados.erro) {
                console.error(dados.erro);
                return;
            }
            mural.innerHTML = '';
            dados.forEach(msg => {
                mural.innerHTML += `
                    <div class="col-md-8 text-start p-3 rounded shadow card-msg w-75">
                        <h5 class="m-0">${msg.texto}</h5>
                        <small class="text-dark">Enviado às: ${msg.hora}</small>
                        <small class="text-dark">Enviado por: ${msg.autor}</small>
                    </div>
                `;
            });
        })
        .catch(erro => console.error("Erro ao buscar dados:", erro));
}

form.addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData();
    formData.append('nome', inputNome.value);
    formData.append('texto', inputTexto.value);

    fetch('salvar.php', {
        method: 'POST',
        body: formData
    })
    .then(resposta => {
        if (!resposta.ok) throw new Error('Erro HTTP: ' + resposta.status);
        return resposta.json();
    })
    .then(dados => {
        if (dados.status === 'sucesso') {
            inputTexto.value = '';
            inputNome.value = '';
            carregarMensagens();
        } else {
            alert("Erro: " + dados.mensagem);
        }
    })
    .catch(erro => {
        console.error("Erro na comunicação:", erro);
        alert("Falha na comunicação com o servidor.");
    });
});

// Carrega mensagens iniciais e atualiza a cada 2s
carregarMensagens();
setInterval(carregarMensagens, 100000);

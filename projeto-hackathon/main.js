const mural       = document.getElementById("mural");
const form        = document.getElementById("formMensagem");
const inputTexto  = document.getElementById("texto");

function carregarMensagens() {
    fetch('ler.php', { credentials: 'include' })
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
    formData.append('texto', inputTexto.value);

    fetch('salvar.php', {
        method: 'POST',
        body: formData,
        credentials: 'include'
    })
        .then(resposta => {
            if (!resposta.ok) throw new Error('Erro HTTP: ' + resposta.status);
            return resposta.json();
        })
        .then(dados => {
            if (dados.status === 'sucesso') {
                inputTexto.value = '';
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

// Carrega as mensagens ao abrir a página
carregarMensagens();

// Atualiza o mural a cada 10 segundos
setInterval(carregarMensagens, 10000);
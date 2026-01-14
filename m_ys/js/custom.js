// Receber o SELETOR do formulário
const form_nomecliente = document.getElementById("form_nomecliente");
const id_campo = document.getElementById("cod_cli");
const inclui_nome_btn = document.getElementById("inclui_nome_btn");
const nome_cliente = document.getElementById("nome_cliente"); // O select box
const cadastroclienteModal = document.getElementById("cadastrocliente"); // O elemento do modal

if (form_nomecliente) {
  form_nomecliente.addEventListener("submit", async (e) => {
    e.preventDefault();

    const dadosform = new FormData(form_nomecliente);
    inclui_nome_btn.value = "Salvando...";
    inclui_nome_btn.disabled = true;

    try {
      /* MUDANÇA IMPORTANTE NO CAMINHO:
         Usar o caminho absoluto (começando com /) é mais seguro.
         Se sua pasta do projeto se chama "mundial", use: "/mundial/controllers/incluir_cliente.php"
         Se estiver na raiz, use apenas: "/controllers/incluir_cliente.php"
         
         Abaixo, corrigi o caminho relativo removendo a barra dupla:
      */
      const dados = await fetch("../../controllers/incluir_cliente.php", {
        method: "POST",
        body: dadosform
      });

      // Se o servidor retornar HTML (Login) em vez de JSON, o erro acontece aqui:
      const resposta = await dados.json(); 
      // console.log("Retorno do PHP:", resposta);

      if (resposta['status'] === true) {
        // Sucesso!
       
        var novooption = document.createElement("option");
        novooption.value = resposta['nome_cliente']; // Ou resposta['marca_id'] se quiser salvar o ID
        novooption.text = resposta['nome_cliente'];
        novooption.selected = true;
        
        nome_cliente.appendChild(novooption);
        // Limpa formulário
        // Fecha o modal (Bootstrap 5) - Verifica se a instância existe antes

        const campoCodigoVisivel = document.querySelector("input[name='codigo_cliente1']");
        const campoCodigoHidden = document.querySelector("input[name='codigo_cliente']");
        
        // Usamos 'codigo_cliente' que geramos no PHP (o número sequencial)
        // Se preferir o ID do banco, use resposta['marca_id']
        if (campoCodigoVisivel) {
            campoCodigoVisivel.value = resposta['codigo_cliente']; 
        }
        if (campoCodigoHidden) {
             campoCodigoHidden.value = resposta['codigo_cliente'];
        }
       
        form_nomecliente.reset();

        const modalInstance = bootstrap.Modal.getInstance(cadastroclienteModal);
        if (modalInstance) {
            modalInstance.hide();
        } else {
            // Fallback se a instância não for encontrada (simplesmente esconde via CSS ou tenta criar nova)
            // mas geralmente o usuário clica em "cancelar" ou no X
             document.querySelector('.div_AdicionarNovo2[name="NewCliente"]').style.display = 'flex'
             document.getElementById('blackout').classList.remove('active');
             cancel_Add_div();
        }

      } else {
        // Erro vindo do PHP (ex: nome vazio)
        alert(resposta['msg'] ? resposta.msg.replace(/<[^>]*>?/gm, '') : "Erro ao cadastrar");
      }

    } catch (erro) {
      console.error("Erro fatal (Provavelmente caminho errado ou redirecionamento para login):", erro);
      alert("Erro no sistema. Verifique o console (F12) para detalhes.");
    } finally {
      inclui_nome_btn.value = "Incluir";
      inclui_nome_btn.disabled = false;
    }
  });
}
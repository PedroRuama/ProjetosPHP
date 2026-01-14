

$(document).ready(function () {

  $("input[name='num_pedido']").blur(function () {

    var $endereco = $("input[name='endereco']");

    var $nome_cliente_pedido = $("input[name='nome_cliente_pedido']");

    var $nome_cliente_pedido2 = $("input[name='nome_cliente_pedido2']");

    var $codigo_cliente_pedido = $("input[name='codigo_cliente_pedido']");

    var $cep = $("input[name='cep']");

    var $Numero = $("input[name='Numero']");

    var $complemento = $("input[name='complemento']");

    var $bairro = $("input[name='bairro']");

    var $municipio = $("input[name='municipio']");

    var $valor = $("input[name='valor']");

    var $comentario = $("input[name='comentario']");

    var $status = $("input[name='status']");

    var $num_pedido = $("input[name='num_ped']");

    var $motorista = $("select[name='motorista']");

    var $telefone_cliente_pedido = $("input[name='telefone_cliente_pedido']");

    var $id_cliente = $("input[name='id_cliente']");

    var $credito_cliente = $("input[name='for_pag']");

    var $tipo_valor = $("input[name='tipo_valor']");

    var $tipo_se = $("select[name='tipo_se']");

    var $periodo = $("select[name='periodo']");



    $.getJSON('../../funcoes/func_copia.php', {

      matricula: $(this).val()

    }, function (json) {

      $endereco.val(json.endereco);

      $nome_cliente_pedido.val(json.nome_cliente_pedido);

      $nome_cliente_pedido2.val(json.nome_cliente_pedido);

      $codigo_cliente_pedido.val(json.codigo_cliente_pedido);

      $cep.val(json.cep);

      $Numero.val(json.Numero);

      $complemento.val(json.complemento);

      $bairro.val(json.bairro);

      $municipio.val(json.municipio);

      $valor.val(json.valor);

      $comentario.val(json.comentario);

      $status.val(json.status);

      $num_pedido.val(json.num_pedido);

      $motorista.val(json.motorista);

      $telefone_cliente_pedido.val(json.telefone_cliente_pedido);

      $id_cliente.val(json.id_cliente);

      $credito_cliente.val(json.for_pag);

      $tipo_valor.val(json.tipo_valor);

      $tipo_se.val(json.tipo_servico);

      $periodo.val(json.periodo);



    });

  });

});

let obj_filtro = {
  pedido: "",
  nome_c: "",
  bairro: "",
  n_ende: "",
  ende: "",
  complemento: "",
  cep: "",
  tipoOS: "",
  moto: "",
  status: "",
  data_en: "",
  data_ret: "",
  aterro: "",
  telefone: "",
  cacamba: "",
  tipo_cacamba: "",
  valor: "",
  val_pago: "",
  forma_pag: "",
  num_nota: "",
  num_nota: "",
  tipo_nota: "",
  status_pag: "",
  d_vencimento: "",
  d_emissao: "",
  d_pag: "",
  comentario: "",
  troca: "",
  banco: "",
  periodo: "",
  nf: ""
};



function busc(input) {
  var tr_tabela = document.getElementsByClassName("tr_tabela");
  var td_nome = document.getElementsByClassName(input.name);
  console.log(obj_filtro);


  // console.log(tr_tabela[0].getElementsByClassName("filtro_nome_pedido")[0]);


  switch (input.name) {

    case 'filtro_endereco_pedido':
      obj_filtro.ende = input.value.toLowerCase();

      break;
    case 'filtro_motorista':

      var selectedOption = input.options[input.selectedIndex].value;
      console.log(selectedOption);
      var primeiroNome = selectedOption.split(' ')[0];

      obj_filtro.moto = primeiroNome.toLowerCase();


      break;

    case 'filtro_status':
      var selectedOption = input.options[input.selectedIndex].value;

      obj_filtro.status = selectedOption.toLowerCase();

      break;
    case 'filtro_tipoOS':
      var selectedOption = input.options[input.selectedIndex].value;

      obj_filtro.tipoOS = selectedOption.toLowerCase();

      break;
    case 'd_entrega':
      var partesData = input.value.split('-');
      var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
      obj_filtro.data_en = dataFormatada;

      break;

    case 'd_retirada':
      var partesData = input.value.split('-');
      var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
      obj_filtro.data_ret = dataFormatada;


      break;
    case 'filtro_pedido':
      obj_filtro.pedido = input.value.toLowerCase();



      break;
    case 'filtro_nome_pedido':
      obj_filtro.nome_c = input.value.toLowerCase();

      break;
    case 'filtro_bairro':
      obj_filtro.bairro = input.value.toLowerCase();

      break;
    case 'filtro_n_ende':
      obj_filtro.n_ende = input.value.toLowerCase();

      break;
    case 'filtro_aterro_pedido':
      obj_filtro.aterro = input.value.toLowerCase();

      break;
    case 'filtro_NF':
      obj_filtro.nf = input.value.toLowerCase();

      break;
    case 'f_complemento':
      obj_filtro.complemento = input.value.toLowerCase();

      break;
    case 'f_cep':
      obj_filtro.cep = input.value.toLowerCase();

      break;
    case 'telefone':
      obj_filtro.telefone = input.value.toLowerCase();

      break;
    case 'f_cacamba':
      obj_filtro.cacamba = input.value.toLowerCase();
    case 'f_tipo_c':
      obj_filtro.tipo_cacamba = input.value.toLowerCase();

      break;
    case 'f_valor':
      obj_filtro.valor = input.value.toLowerCase();

      break;
    case 'f_val_pago':
      obj_filtro.val_pago = input.value.toLowerCase();

      break;
    case 'f_form_pag':
      obj_filtro.forma_pag = input.value.toLowerCase();

      break;
    case 'f_num_nota':
      obj_filtro.forma_pag = input.value.toLowerCase();

      break;
    case 'f_tipo_nota':
      obj_filtro.tipo_nota = input.value.toLowerCase();

      break;
    case 'f_status_pag':
      obj_filtro.status_pag = input.value.toLowerCase();

      break;
    case 'f_d_pag':
      var partesData = input.value.split('-');
      var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
      obj_filtro.d_pag = dataFormatada;


      break;
    case 'f_d_vencimento':

      var partesData = input.value.split('-');
      var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
      obj_filtro.d_vencimento = dataFormatada;

      break;
    case 'f_d_emissao':
      var partesData = input.value.split('-');
      var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];

      obj_filtro.d_emissao = dataFormatada;

      break;
    case 'f_comentario':
      obj_filtro.comentario = input.value.toLowerCase();
      break;
    case 'f_troca':
      obj_filtro.troca = input.value.toLowerCase();
      break;

    case 'f_banco':
      obj_filtro.banco = input.value.toLowerCase();
      break;
    case 'f_periodo':
      obj_filtro.periodo = input.value.toLowerCase();
      break;

    case 'limpar':
      obj_filtro.data_en = ""
      obj_filtro.data_ret = ""
      obj_filtro.moto = ""
      obj_filtro.status = ""
      obj_filtro.tipoOS = ""
      obj_filtro.bairro = ""
      obj_filtro.n_ende = ""
      obj_filtro.nome_c = ""
      obj_filtro.pedido = ""
      obj_filtro.aterro = ""
      obj_filtro.nf = ""
      obj_filtro.ende = ""
      obj_filtro.complemento = ""
      obj_filtro.cep = ""
      obj_filtro.telefone = ""
      obj_filtro.cacamba = ""
      obj_filtro.tipo_cacamba = ""
      obj_filtro.valor = ""
      obj_filtro.val_pago = ""
      obj_filtro.forma_pag = ""
      obj_filtro.num_nota = ""
      obj_filtro.tipo_nota = ""
      obj_filtro.status_pag = ""
      obj_filtro.d_vencimento = ""
      obj_filtro.d_emissao = ""
      obj_filtro.d_pag = ""
      obj_filtro.comentario = ""
      obj_filtro.troca = ""
      obj_filtro.banco = ""
      obj_filtro.periodo = ""

      document.querySelectorAll('.table_f_in').forEach(div => {
        div.querySelectorAll('input, select, textarea').forEach(element => {
          if (element.tagName === 'SELECT') {
            element.selectedIndex = 0; // Reseta para a primeira opção
          } else {
            element.value = ''; // Limpa inputs e textareas
          }
        });
      });


      break;
    default:
      break;
  }

  console.log(obj_filtro);

  for (let index = 0; index < tr_tabela.length; index++) {
    // const nome_c = td_nome[index].innerHTML
    const linha = tr_tabela[index]
    var status__ = linha.getElementsByClassName('status_')[0].innerHTML.toLowerCase()
    var entrega__ = linha.getElementsByClassName('d_entrega')[0].innerHTML.toLowerCase()
    var ende__ = linha.getElementsByClassName('filtro_endereco_pedido')[0].innerHTML.toLowerCase()
    var retirada__ = linha.getElementsByClassName('d_retirada')[0].innerHTML.toLowerCase()
    var motorista__ = linha.getElementsByClassName('filtro_motorista')[0].innerHTML.toLowerCase()
    var os__ = linha.getElementsByClassName('tipo_os')[0].innerHTML.toLowerCase()

    var n_ped = linha.getElementsByClassName('num_pedido')[0].innerHTML.toLowerCase()
    var nome__ = linha.getElementsByClassName('filtro_nome_pedido')[0].innerHTML.toLowerCase()
    var bairro__ = linha.getElementsByClassName('bairro')[0].innerHTML.toLowerCase()
    var n_ende__ = linha.getElementsByClassName('numero')[0].innerHTML.toLowerCase()
    var aterro__ = linha.getElementsByClassName('filtro_aterro_pedido')[0].innerHTML.toLowerCase()
    var complemento__ = linha.getElementsByClassName('complemento')[0].innerHTML.toLowerCase()
    var cep__ = linha.getElementsByClassName('cep')[0].innerHTML.toLowerCase()
    var telefone__ = linha.getElementsByClassName('telefone')[0].innerHTML.toLowerCase()
    var cacamba__ = linha.getElementsByClassName('cacamba')[0].innerHTML.toLowerCase()
    var tipo_cacamba__ = linha.getElementsByClassName('tipo_cacamba')[0].innerHTML.toLowerCase()
    var valor__ = linha.getElementsByClassName('valor')[0].innerHTML.toLowerCase()
    var val_pago__ = linha.getElementsByClassName('val_pago')[0].innerHTML.toLowerCase()
    var forma_pag__ = linha.getElementsByClassName('forma_pag')[0].innerHTML.toLowerCase()
    var num_nota___ = linha.getElementsByClassName('num_nota')[0].innerHTML.toLowerCase()
    var tipo_nota___ = linha.getElementsByClassName('tipo_nota')[0].innerHTML.toLowerCase()
    var status_pag___ = linha.getElementsByClassName('status_pag')[0].innerHTML.toLowerCase()
    var d_emissao___ = linha.getElementsByClassName('d_emissao')[0].innerHTML.toLowerCase()
    var d_vencimento___ = linha.getElementsByClassName('d_vencimento')[0].innerHTML.toLowerCase()
    var d_pag___ = linha.getElementsByClassName('d_pag')[0].innerHTML.toLowerCase()
    var comentario___ = linha.getElementsByClassName('comentario')[0].innerHTML.toLowerCase()
    var troca___ = linha.getElementsByClassName('troca')[0].innerHTML.toLowerCase()
    var banco___ = linha.getElementsByClassName('banco')[0].innerHTML.toLowerCase()
    var periodo___ = linha.getElementsByClassName('periodo')[0].innerHTML.toLowerCase()

    var nf__ = linha.getElementsByClassName('num_nota')[0].innerHTML.toLowerCase()

    if (ende__.includes(obj_filtro.ende) && status__.includes(obj_filtro.status) &&
      entrega__.includes(obj_filtro.data_en) && retirada__.includes(obj_filtro.data_ret) && motorista__.includes(obj_filtro.moto) &&
      os__.includes(obj_filtro.tipoOS) && n_ped.includes(obj_filtro.pedido) && nome__.includes(obj_filtro.nome_c) &&
      bairro__.includes(obj_filtro.bairro) && n_ende__.includes(obj_filtro.n_ende) && aterro__.includes(obj_filtro.aterro) && nf__.includes(obj_filtro.nf) &&
      complemento__.includes(obj_filtro.complemento) && cep__.includes(obj_filtro.cep) && telefone__.includes(obj_filtro.telefone) && cacamba__.includes(obj_filtro.cacamba) &&
      tipo_cacamba__.includes(obj_filtro.tipo_cacamba) && valor__.includes(obj_filtro.valor) && val_pago__.includes(obj_filtro.val_pago) && forma_pag__.includes(obj_filtro.forma_pag) &&
      num_nota___.includes(obj_filtro.num_nota) && status_pag___.includes(obj_filtro.status_pag) && tipo_nota___.includes(obj_filtro.tipo_nota) && d_emissao___.includes(obj_filtro.d_emissao) &&
      d_vencimento___.includes(obj_filtro.d_vencimento) && d_pag___.includes(obj_filtro.d_pag) && comentario___.includes(obj_filtro.comentario) && troca___.includes(obj_filtro.troca) &&
      banco___.includes(obj_filtro.banco) && periodo___.includes(obj_filtro.periodo)
    ) {
      linha.style.display = "table-row";

    } else {
      linha.style.display = "none";
    }

  }

}

$(document).ready(function () {

  $("input[name='c_r_ped']").blur(function () {

    var $c_r_cliente = $("input[name='c_r_cliente']");

    var $c_r_endereco = $("input[name='c_r_endereco']");

    var $total = $("input[name='total']");

    var $credito_cliente = $("input[name='for_pag']");

    var $tipo_valor = $("input[name='tipo_valor']");

    var $tipo_se = $("select[name='tipo_se']");






    $.getJSON('f_c_r.php', {

      matricula: $(this).val()

    }, function (json) {

      $c_r_cliente.val(json.c_r_cliente);

      $c_r_endereco.val(json.c_r_endereco);

      $total.val(json.total);

      $credito_cliente.val(json.for_pag);

      $tipo_valor.val(json.tipo_valor);









    });

  });

});

// function fix_ped(fix_ped) {
//     var quadro_peds = document.getElementById("pedidos_div")
//     if (fix_ped.checked) {
//         quadro_peds.style.position = "sticky";
//     } else {
//         quadro_peds.style.position = "relative";
//     }

// }

// function fix_con(fix_con) {
//     var quadro_peds = document.getElementById("contas_div")
//     if (fix_con.checked) {
//         quadro_peds.style.position = "sticky";
//     } else {
//         quadro_peds.style.position = "relative";
//     }

// }


let i = 1

function divAcao() {
  i = i * (-1)
}

function maxmize(btn) {
  var minimize = btn.parentElement.parentElement.getElementsByClassName('minimize')[0];
  console.log(i);

  if (i < 0) {
    btn.style = "scale: 1; font-size=100%; transition: 0.3s;"
    btn.innerHTML = "➕"
    minimize.style = "height: 0; overflow-y: hidden;"
  } else {
    btn.style = "scale: 0.5; font-size=3rem; transition: 0.3s;"
    btn.innerHTML = "➖"
    minimize.style = "height: auto; overflow-y: visible; "
  }




};


let acesso = "<?php echo $_SESSION['ACESSO']; ?>"; // Obtém o valor da sessão
let select = document.getElementById("tipo_se");
let radio_se = document.getElementsByClassName('select_se');

console.log(acao);


if (acesso != "ADMIN" && acesso != "USER") {
  // Percorre todas as opções e remove as que não são iguais ao valor da sessão
  Array.from(select.options).forEach(option => {
    if (option.value !== "" && option.value !== acesso) {
      option.remove(); // Remove a opção que não é permitida
    }
  });

  // Se apenas um valor estiver disponível, já o seleciona
  if (select.options.length === 2) {
    select.selectedIndex = 1;
  }

  document.getElementById('contas_div').style.display = 'none'

  for (let i = 0; i < radio_se.length; i++) {
    const servicos = radio_se[i];
    if (servicos.name != acesso) {
      servicos.parentElement.remove()
    }
  }
}



function show_Add_div(btn) {

  let divs = document.getElementsByClassName('div_AdicionarNovo');

  let name = btn.getAttribute('name');

  for (let i = 0; i < divs.length; i++) {
    const element = divs[i];

    const divName = element.getAttribute('name');


    if (name == divName) {
      console.log('encontrado: ', element)
      element.style.display = 'flex'
      // blackout.style.display = 'flex'
    } else {
      element.style.display = 'none';
    }

  }
}

function show_Add_div_(btn, id) {

  let divs = document.getElementsByClassName('div_AdicionarNovo');
  let name = btn.getAttribute('name');

  for (let i = 0; i < divs.length; i++) {
    const element = divs[i];
    const divName = element.getAttribute('name');

    if (name == divName) {
      console.log('encontrado: ', element)
      element.style.display = 'flex'

      switch (name) {
        case "NewPedido":
          let campo = element.querySelector("input[name='num_pedido']");
          if (campo) {
            console.log(campo);
            campo.value = id;
          }

          if (campo.value.length > 0) {
            // Dispara o evento "blur"
            campo.dispatchEvent(new Event('blur'));
          }
          break;

        default:
          break;
      }


      // blackout.style.display = 'flex'


    } else {
      element.style.display = 'none';
    }

  }
}

function cancel_Add_div(btn) {
  let divs = document.getElementsByClassName('div_AdicionarNovo');
  for (let i = 0; i < divs.length; i++) {
    const element = divs[i];
    element.style.display = 'none';
  }
  // blackout.style.display = 'none'
}


document.addEventListener("DOMContentLoaded", function () {
  console.log('carregou o scroll');

  // 1. Encontre os elementos
  const topScrollContainer = document.getElementById("top-scrollbar-container");
  const topScrollContent = document.getElementById("top-scrollbar-content");
  const tableWrapper = document.getElementById("table-wrapper");
  const table = tableWrapper.querySelector("table");

  if (!tableWrapper || !topScrollContainer) return;

  // 2. Medir a largura real da tabela
  const tableWidth = table.offsetWidth;

  // 3. Definir a largura do conteúdo "fantasma"
  // Isso é o que faz o scrollbar de cima ter o mesmo tamanho do de baixo
  topScrollContent.style.width = tableWidth + 'px';

  // 4. Sincronizar de CIMA para BAIXO
  topScrollContainer.addEventListener("scroll", function () {
    tableWrapper.scrollLeft = topScrollContainer.scrollLeft;
  });

  // 5. Sincronizar de BAIXO para CIMA
  tableWrapper.addEventListener("scroll", function () {
    topScrollContainer.scrollLeft = tableWrapper.scrollLeft;
  });

});
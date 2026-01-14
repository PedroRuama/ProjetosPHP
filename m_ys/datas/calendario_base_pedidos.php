<?php

include_once __DIR__ . '/../BD/conexao.php';

?>

<?php

if (!isset($_SESSION)) {

  session_start();
}

$user = $_SESSION['usuario'];



?>



<link rel="stylesheet" type="text/css" href="https://code.jquery.com/ui/1.12.1/themes/pepper-grinder/jquery-ui.css">

<link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/dubrox/Multiple-Dates-Picker-for-jQuery-UI/master/jquery-ui.multidatespicker.css">
<!-- <link rel="stylesheet" href="../css/datas.css"> -->

<!-- <link rel="stylesheet" type="text/css" href="../css/indexm.css">
<link rel="stylesheet" href="../css/relatorios.css"> -->
<!-- <link rel="stylesheet" href="../css_/servicos_m.css"> -->



<form name="select-multiple" action="../../controllers/filtro_geral_pedido.php" method="post" style="background: white;">

  <h2 class="h2filtro_form">
    <!-- <button class="btn_Maxmin" type="button" onclick="maxmize(this), divAcao()">+</button> -->
    Pesquisa no Banco de Dados
  </h2>
  <div class="forms__">
    <div class="inputGroup">
      <label>Nome</label>
      <input size="25" onkeyup="maiuscula(this)" autocomplete="on" maxlength="45" type="name" name="filtro_nome_pedido"
        value="<?php echo $ncp ?>">
    </div>

    <div class="inputGroup">

      <label>Endereço</label>
      <input size="25" onkeyup="maiuscula(this)" autocomplete="on" maxlength="45" type="name" name="filtro_endereco_pedido"
        value="<?php echo $ecp ?>">
    </div>

    <div class="inputGroup">

      <p class="label_select">Motorista</p>

      <select name="filtro_motorista_pedido">

        <option value="<?php echo $mcp ?>"><?php echo $mcp ?></option>

        <option value=""></option>

        <?php



        while ($b_motorista_f = $sql_c_motorista_f->fetch_assoc()) { ?>

          <option value='<?php echo $b_motorista_f['nome_motorista']; ?>'>

            <?php echo $b_motorista_f['nome_motorista']; ?></option>

        <?php } ?>



      </select>


    </div>


    <div class="inputGroup">

      <p class="label_select">Aterro</p>


      <select name="filtro_aterro_pedido">

        <option value="<?php echo $acp ?>"><?php echo $acp ?></option>

        <option value=""></option>



        <?php



        while ($p_aterro_f = $aterros_f->fetch_assoc()) { ?>

          <option value='<?php echo $p_aterro_f['Nome_aterro']; ?>'>

            <?php echo $p_aterro_f['Nome_aterro']; ?></option>

        <?php } ?>

      </select>


    </div>

    <div class="inputGroup">

      <label>Telefone</label>
      <input maxlength="15" type="name" name="telefone" id="telefone" value="<?php echo $tcp ?>">

    </div>


    <div class="inputGroup">

      <p class="label_select">Status</p>

      <select name="filtro_status">

        <option value="<?php echo $scp ?>"><?php echo $scp ?></option>

        <option value=""></option>



        <?php

        while ($status = $sql_status->fetch_assoc()) { ?>

          <option value='<?php echo $status['status']; ?>'>

            <?php echo $status['status']; ?></option>

        <?php } ?>

      </select>
    </div>


    <div class="inputGroup">

      <p class="label_select">Entrega:</p>

      <input id="multiple-date-select-e" autocomplete="off" name="data_entrega" style="color: black" size="5" value="<?php echo $diecp ?>">

    </div>

    <div class="inputGroup">
      <p class="label_select">Retirada:</p>
      <input id="multiple-date-select-r" autocomplete="off" name="data_retirada" style="color: black" size="5" value="<?php echo $dfecp ?>">
    </div>
    <div class="inputGroup">
      <div class="dropdown-container">
        <button type="button" class="dropdown-button2" id="dropdownButton">Filtrar Mensal</button>
        <div class="dropdown-menu" id="dropdownMenu">

          <div class="form-content">
            <div class="month-grid">
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="1"> Janeiro</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="2"> Fevereiro</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="3"> Março</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="4"> Abril</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="5"> Maio</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="6"> Junho</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="7"> Julho</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="8"> Agosto</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="9"> Setembro</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="10"> Outubro</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="11"> Novembro</label>
              <label class="month-option"><input type="checkbox" name="mes[]" class="month-input" value="12"> Dezembro</label>
            </div>

            <div class="form-controls">
              <select id="select-year" name="ano" class="year-select">

              </select>

              <input type="text" id="output-dates" name="data" class="dates-output" style="display: none;" readonly>

              <!-- <div class="buttons-container">
              <button type="button" id="generate-dates" class="action-button" style="display: none;">Gravar Datas</button>
              <button type="submit" class="submit-button">Enviar</button>
            </div> -->
            </div>
          </div>

        </div>
      </div>
      <script>
        //check automatico de acordo com a consulta dos meses
        const mesesConsulta = [<?php echo $meses_consulta; ?>]
        var options_meses = document.getElementsByClassName('month-input');
        for (let i = 0; i < options_meses.length; i++) {
          const mes = options_meses[i];
          if (mesesConsulta.includes(parseInt(mes.value))) {
            mes.checked = true;

          }
        }
      </script>
    </div>

    <div class="inputGroup">

      <p class="label_select">Pago?</p>

      <select name="filtro_pago">

        <option value="<?php echo $pago ?>"><?php echo $pago ?></option>
        <option value="SIM">SIM</option>
        <option value="NÃO">NÃO</option>

      </select>

    </div>
    <div class="inputGroup">

     
    </div>
    <div class="inputGroup">

     
    </div>
    
      
    
    <!-- <button class="btn_filtro"><a href="Exportar_OS.php">EXPORTAR</a></button> -->
    <button class="button_padrao" input type="submit" name="acao">FILTRAR</button>
    <button class="new_btn" type="button" onclick="window.location.href='../../datas/limpar/l_c_ped.php'">LIMPAR FILTRO</button>
    <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
  </div>
</form>




<!-- <table id="table-data" border="1"></table> -->

    <script src="../../js/mudar.js"></script>

    <script src="../../js/jquery.min.js"></script>

    <script src="../../js/jquery-ui.min.js"></script>

    <script src="../../js/jquery-ui.multidatespicker.js"></script>


<script>
  // document.addEventListener('DOMContentLoaded', function() {
  //   const dropdownButton = document.getElementById('dropdownButton');
  //   const dropdownMenu = document.getElementById('dropdownMenu');
  //   const dropdownContainer = document.querySelector('.dropdown-container');
  //   const yearSelect = document.getElementById('select-year');

  //   // Preencher anos (exemplo: 2020-2030)
  //   const currentYear = new Date().getFullYear();
  //   for (let year = currentYear - 3; year <= currentYear; year++) {
  //     const option = document.createElement('option');
  //     option.value = year;
  //     option.textContent = year;
  //     yearSelect.appendChild(option);
  //   }
  //   yearSelect.value = currentYear; // Definir ano atual como padrão

  //   // Controle do dropdown
  //   dropdownButton.addEventListener('click', function() {
  //     dropdownContainer.classList.toggle('open');
  //   });

  //   // Fechar dropdown ao clicar fora
  //   document.addEventListener('click', function(event) {
  //     if (!dropdownContainer.contains(event.target)) {
  //       dropdownContainer.classList.remove('open');
  //     }
  //   });
  // })


  document.addEventListener('DOMContentLoaded', function() {
    const dropdownButton = document.getElementById('dropdownButton');
    const dropdownMenu = document.getElementById('dropdownMenu');
    const dropdownContainer = document.querySelector('.dropdown-container');
    const yearSelect = document.getElementById('select-year');

    // Preencher anos (exemplo: 2020-2030)
    const currentYear = new Date().getFullYear();
    for (let year = currentYear - 3; year <= currentYear; year++) {
      const option = document.createElement('option');
      option.value = year;
      option.textContent = year;
      yearSelect.appendChild(option);
    }
    yearSelect.value = currentYear; // Definir ano atual como padrão

    // Controle do dropdown
    dropdownButton.addEventListener('click', function() {
      dropdownContainer.classList.toggle('open');
    });

    // Fechar dropdown ao clicar fora
    document.addEventListener('click', function(event) {
      if (!dropdownContainer.contains(event.target)) {
        dropdownContainer.classList.remove('open');
      }
    });



    // Gerar datas (exemplo de funcionalidade)
    // document.getElementById('generate-dates').addEventListener('click', function() {
    //   const selectedMonths = Array.from(document.querySelectorAll('input[name="mes[]"]:checked')).map(el => el.value);
    //   const selectedYear = yearSelect.value;

    //   if (selectedMonths.length === 0) {
    //     alert('Selecione pelo menos um mês');
    //     return;
    //   }

    //   const monthNames = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
    //     'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
    //   ];

    //   const formattedDates = selectedMonths.map(month =>
    //     `${monthNames[parseInt(month) - 1]}/${selectedYear}`
    //   ).join(', ');

    //   document.getElementById('output-dates').value = formattedDates;
    // });
  });




  // Arrays para armazenar as datas selecionadas
  var arrEntrega = [];
  var arrRetirada = [];

  // Funções para remover datas dos arrays
  function removeDateEntrega(date) {
    var index = arrEntrega.indexOf(date);
    if (index > -1) {
      arrEntrega.splice(index, 1);
    }
  }

  function removeDateRetirada(date) {
    var index = arrRetirada.indexOf(date);
    if (index > -1) {
      arrRetirada.splice(index, 1);
    }
  }

  // Configuração do datepicker para data de entrega
  $('#multiple-date-select-e').multiDatesPicker({
    onSelect: function(datetext) {
      handleDateSelection(datetext, arrEntrega, 'e');
    }
  });

  // Configuração do datepicker para data de retirada
  $('#multiple-date-select-r').multiDatesPicker({
    onSelect: function(datetext) {
      handleDateSelection(datetext, arrRetirada, 'r');
    }
  });

  // Função comum para manipular a seleção de datas
  function handleDateSelection(datetext, arr, prefix) {
    let table = $('#table-data');
    let rowLast = table.data('lastrow') || -1;
    let rowNext = rowLast + 1;

    let row = table.find('tr').filter(function() {
      return ($(this).data('date') == datetext);
    }).eq(0);

    if (row.length && arr.includes(datetext)) {
      // Data já existe - remover
      if (prefix === 'e') {
        removeDateEntrega(datetext);
      } else {
        removeDateRetirada(datetext);
      }
      row.remove();
    } else {
      // Nova data - adicionar
      let col = $('<td></td>').html(datetext);
      let newRow = $('<tr></tr>');
      newRow.data('date', datetext);
      newRow.attr('id', 'newrow' + prefix + rowNext);
      newRow.append(col).appendTo(table);
      table.data('lastrow', rowNext);
      arr.push(datetext);
    }

    // Forçar atualização do calendário
    $(this).multiDatesPicker('refresh');
  }

  // Inicializa o contador de linhas
  $('#table-data').data('lastrow', -1);
</script>

<!-- <script>
  var arr1 = [];



  function removeRow(r) {

    var index = arr1.indexOf(r);

    if (index > -1) {

      arr1.splice(index, 1);

    }

  }

  $('#multiple-date-select-r').multiDatesPicker({

    onSelect: function(datetext) {

      let table = $('#table-data');

      let rowLast = table.data('lastrow');

      let rowNext = rowLast + 1;

      let r = table.find('tr').filter(function() {

        return ($(this).data('date') == datetext);

      }).eq(0);

      // a little redundant checking both here

      if (!!r.length && arr1.includes(datetext)) {

        removeRow(datetext);

        r.remove();

      } else {

        // not found so add it

        let col = $('<td></td>').html(datetext);

        let row = $('<tr></tr>');

        row.data('date', datetext);

        row.attr('id', 'newrow' + rowNext);

        row.append(col).appendTo(table);

        table.data('lastrow', rowNext);

        arr1.push(datetext);

      }

    }

  });

  // set start, first row will be 0 could be in markup

  $('#table-data').data('lastrow', -1);






  var arr2 = [];



  function removeRow(r) {

    var index = arr2.indexOf(r);

    if (index > -1) {

      arr2.splice(index, 1);

    }

  }

  $('#multiple-date-select-e').multiDatesPicker({

    onSelect: function(datetext) {

      let table = $('#table-data');

      let rowLast = table.data('lastrow');

      let rowNext = rowLast + 1;

      let r = table.find('tr').filter(function() {

        return ($(this).data('date') == datetext);

      }).eq(0);

      // a little redundant checking both here

      if (!!r.length && arr2.includes(datetext)) {

        removeRow(datetext);

        r.remove();

      } else {

        // not found so add it

        let col = $('<td></td>').html(datetext);

        let row = $('<tr></tr>');

        row.data('date', datetext);

        row.attr('id', 'newrow' + rowNext);

        row.append(col).appendTo(table);

        table.data('lastrow', rowNext);

        arr2.push(datetext);

      }

    }

  });

  // set start, first row will be 0 could be in markup

  $('#table-data').data('lastrow', -1); 
</script>-->
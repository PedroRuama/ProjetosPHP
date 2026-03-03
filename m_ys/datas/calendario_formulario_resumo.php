<?php
$user = $_SESSION['usuario'];
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=0.9">

  <link rel="stylesheet" type="text/css" href="https://code.jquery.com/ui/1.12.1/themes/pepper-grinder/jquery-ui.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/dubrox/Multiple-Dates-Picker-for-jQuery-UI/master/jquery-ui.multidatespicker.css">
  <link rel="stylesheet" type="text/css" href="../../css/datas.css">


</head>


<!-- <div class="calendario no-print"> -->

<form name="select-multiple" action="../../controllers/g_c_fr.php" method="post">
  <div class="inputGroup">
    <input id="multiple-date-select-r" autocomplete="off" name="datas" size="5" value="<?php echo $DFFR ?>">

  </div>
  <div class="inputGroup">
    <div class="dropdown-container">
      <button type="button" class="dropdown-button2" id="dropdownButton">Filtrar Mensal</button>
      <div class="dropdown-menu" id="dropdownMenu">
        <!-- <form action="../../controllers/g_c_fr.php?mensal" method="post" id="monthForm"> -->
        <div class="form-content">
          <div class="month-grid">
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="1"> Janeiro</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="2"> Fevereiro</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="3"> Março</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="4"> Abril</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="5"> Maio</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="6"> Junho</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="7"> Julho</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="8"> Agosto</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="9"> Setembro</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="10"> Outubro</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="11"> Novembro</label>
            <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="12"> Dezembro</label>
          </div>

          <div class="form-controls">
            <select id="select-year" name="ano" class="year-select">
              <?php

              while ($anos_registros_ = $anos_registros->fetch_assoc()) {
              ?>
                <option class="ano-input_r" value="<?php echo $anos_registros_['ano'] ?>"><?php echo $anos_registros_['ano'] ?></option>
              <?php
              }
              ?>
            </select>

            <input type="text" id="output-dates" name="data" class="dates-output" style="display: none;" readonly>

            <div class="buttons-container">
              <button type="button" id="generate-dates" class="action-button" style="display: none;">Gravar Datas</button>
              <!-- <button type="submit" class="submit-button">Enviar</button> -->
            </div>
          </div>
        </div>
        <!-- </form> -->
      </div>
    </div>

    <script>
      const mesesConsulta = [<?php echo $meses_consulta_r; ?>]
      const anoConsulta = [<?php echo $ano_consulta_r; ?>]
      var options_meses = document.getElementsByClassName('month-input_r');
      var options_anos = document.getElementsByClassName('ano-input_r');
      for (let i = 0; i < options_meses.length; i++) {
        const mes = options_meses[i];
        if (mesesConsulta.includes(parseInt(mes.value))) {
          mes.checked = true;
        }
      }
     
      for (let i = 0; i < options_anos.length; i++) {
        const ano = options_anos[i];
        
        
        if (anoConsulta == parseInt(ano.value)) {
          ano.selected = true;
        }
      }
    </script>
  </div>
  <button input type="submit" class="btn-add-order" name="acao">Confirmar Datas Relatorios</button>

</form>






<button class="new_btn" type="button" onclick="window.location.href='../../datas/limpar/l_c_fr.php'">LIMPAR</button>

<!-- </div> -->


<script src="../../js/jquery.min.js"></script>
<script src="../../js/jquery-ui.min.js"></script>
<script src="../../js/jquery-ui.multidatespicker.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const dropdownButton = document.getElementById('dropdownButton');
    const dropdownMenu = document.getElementById('dropdownMenu');
    const dropdownContainer = document.querySelector('.dropdown-container');
    // const yearSelect = document.getElementById('select-year');

    // Preencher anos (exemplo: 2020-2030)
    // const currentYear = new Date().getFullYear();
    // for (let year = currentYear - 3; year <= currentYear; year++) {
    //   const option = document.createElement('option');
    //   option.value = year;
    //   option.textContent = year;
    //   yearSelect.appendChild(option);
    // }
    // yearSelect.value = currentYear; // Definir ano atual como padrão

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
</script>
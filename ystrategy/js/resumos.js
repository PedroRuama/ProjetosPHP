function MesConsulta(mes_select) {
    var forms = document.getElementById('forms_mes');
    console.log(forms);

    var mes_s = forms.getElementsByClassName("mes_s")[0];
    var ano_s = forms.getElementsByClassName("ano_s")[0];



    // console.log(mes_select.getElementsByClassName('mes')[0]);

    mes_s.value = mes_select.getElementsByClassName('mes')[0].innerHTML
    ano_s.value = mes_select.getElementsByClassName('ano')[0].innerHTML

    forms.getElementsByClassName("btn_sub")[0].click()


}

let filtro_g = {
    valor: "",
    desc: "",
    cat: "",
    data: ""
}


function busc_g(input) {
    var tr = document.getElementsByClassName('tr_gasto')
    var i_name = input.name
    switch (i_name) {
        case 'valor':
            filtro_g.valor = input.value
            break;

        case 'descricao':
            filtro_g.desc = input.value.toLowerCase();
            break;

        case 'categoria_id':
            let selectedOption = input.options[input.selectedIndex].innerHTML;
            filtro_g.cat = selectedOption
            break;
        case 'data':
            let partesData = input.value.split('-');
            let dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];

            filtro_g.data = dataFormatada
            break;
        case 'limpar':
            filtro_g.valor = ""
            filtro_g.desc = ""
            filtro_g.cat = ""
            filtro_g.data = ""

            let inputs_f = document.getElementsByClassName('input_cad')

            for (let i = 0; i < inputs_f.length; i++) {
                const input_f = inputs_f[i];
                input_f.value = "";
                
            }

            break;

        default:
            break;
    }
    console.log(filtro_g);

    for (let i = 0; i < tr.length; i++) {
        const gasto = tr[i];

        var valor_f = gasto.getElementsByClassName("gastos")[0].innerHTML
        var desc_f = gasto.getElementsByClassName("desc_f")[0].innerHTML.toLowerCase();
        var cat_f = gasto.getElementsByClassName("cat_f")[0].innerHTML
        var data_f = gasto.getElementsByClassName("data_f")[0].innerHTML

        if (valor_f.includes(filtro_g.valor) && desc_f.includes(filtro_g.desc) && cat_f.includes(filtro_g.cat) && data_f.includes(filtro_g.data)) {
            gasto.style.display = "table-row";
        } else {
            gasto.style.display = "none";
        }

    }



}
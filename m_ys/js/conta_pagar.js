

function preencher_id_cc(select) {
    let inputCC = document.getElementById('id_CC')
    inputCC.value = select.value;
}

function preencher_id_SubCat(select) {
    console.log('ok');
    
    let inputSub = document.getElementById("id_subcat");
    let inputCat = document.getElementById("id_cat_");
    let selectCat = document.getElementById("CategoriaSelect_forms");

    // Pega o ID da subcategoria do valor do select
    inputSub.value = select.value;

    // Pega o elemento option que foi selecionado
    let selectedOption = select.options[select.selectedIndex];

    // Verifica se a opção selecionada tem um atributo data-id-cat
    if (selectedOption && selectedOption.dataset.idCat) {
        inputCat.value = selectedOption.dataset.idCat;
        selectCat.value = selectedOption.dataset.idCat;
    } else {
        // Se nenhuma opção válida for selecionada (ex: a opção vazia), limpa o campo
        inputCat.value = '';
    }



}

function preencher_id_categoriaNew(select) {
    let inputCat = document.getElementById('id_Cat')
    let inputSubCat = document.getElementById('id_SubCat')
    inputCat.value = parseInt(select.value);


    inputSubCat.value = parseInt(select.value) + 1;
}

function preencher_id_cat_by_select(select) {
    let inputCat = document.getElementById('id_cat_')
     let selectedOption = select.options[select.selectedIndex];
    inputCat.value = selectedOption.value;
}
function mascaraMoeda(input) {
    input.addEventListener("input", () => {
        // Armazena a posição do cursor para mantê-lo estável
        let cursorPosition = input.selectionStart;
        const originalValue = input.value;

        
        const isNegative = originalValue.includes("-");

      
        let valor = originalValue.replace(/[^0-9]/g, "");

      
        if (valor === "") {
           
            input.value = isNegative ? "-" : "";
            
            if (isNegative) {
                input.setSelectionRange(1, 1);
            }
            return;
        }

        
        if (valor.length < 3) {
            valor = valor.padStart(3, "0");
        }

        
        let parteInteira = valor.slice(0, -2);
        let parteDecimal = valor.slice(-2);

        
        parteInteira = parseInt(parteInteira, 10).toString();

        let valorFinal = `${parteInteira},${parteDecimal}`;
        if (isNegative) {
            valorFinal = `-${valorFinal}`;
        }

        input.value = valorFinal;

        const diff = valorFinal.length - originalValue.length;
        let newCursorPosition = cursorPosition + diff;
       
        if (!originalValue.includes('-') && isNegative) {
            newCursorPosition = cursorPosition + 1;
        }

        input.setSelectionRange(newCursorPosition, newCursorPosition);
    });

   
    input.addEventListener("blur", () => {
        if (input.value === "-") {
            input.value = "";
        }
    });
}




// function mascaraMoeda(input) {
//     input.addEventListener("input", () => {
//         let valor = input.value.replace(/[^0-9]/g, "");

//         if (valor.length < 3) {
//             // Garante pelo menos 3 dígitos para ter 2 casas decimais
//             valor = valor.padStart(3, "0");
//         }

//         let parteInteira = valor.slice(0, -2);
//         let parteDecimal = valor.slice(-2);

//         input.value = `${parseInt(parteInteira)},${parteDecimal}`;
//     });
// }

document.addEventListener('DOMContentLoaded', function () {
    const numbersFormat = document.getElementsByClassName('numeroFormat');

    for (let i = 0; i < numbersFormat.length; i++) {
        const elemento = numbersFormat[i];
        
        // 1. Pega o valor do elemento, que é "97782.89"
        let valorTexto = elemento.innerHTML.trim();
        
        // 2. Converte diretamente para número. O parseFloat já entende "97782.89".
        let valorNumerico = parseFloat(valorTexto);

        // 3. Verifica se a conversão foi bem-sucedida
        if (!isNaN(valorNumerico)) {
            // 4. Formata o NÚMERO CORRETO para o padrão brasileiro.
            const valorFormatado = valorNumerico.toLocaleString('pt-BR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
        
            // 5. Atualiza o HTML com o valor formatado.
            elemento.innerHTML = 'R$ ' + valorFormatado;
        }
    }
});
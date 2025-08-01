document.addEventListener('DOMContentLoaded', function() {
    async function fetchData(url, chartId, chartConfig) {
        try {
            const response = await fetch(url);
            
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Resposta não é JSON');
            }
            
            const data = await response.json();
            
            if (data.error) throw new Error(data.error);
            
            const ctx = document.getElementById(chartId).getContext('2d');
            new Chart(ctx, chartConfig(data));
            
        } catch (error) {
            console.error('Erro ao carregar gráfico:', error);
            const chartElement = document.getElementById(chartId);
            if (chartElement) {
                chartElement.innerHTML = `
                    <div class="chart-error">
                        Erro ao carregar dados: ${error.message}
                    </div>
                `;
            }
        }
    }

    // Gráfico de gastos por categoria
    fetchData('./js/charts/graficos.php', 'salesChart', (data) => ({
        type: 'bar', //bar, line , pie(pizza), doughnut(rosca), radar, polarArea, scatter (precisa de x e y), bubble?
        data: {
            labels: data.categorias.labels,
            datasets: [{
                label: 'Valor Gasto',
                data: data.categorias.values,  // CORREÇÃO: usar values em vez de labels
                backgroundColor: 'rgba(235, 54, 54, 0.5)',
                //  backgroundColor: [
                //     'rgba(255, 99, 132, 0.7)',
                //     'rgba(54, 162, 235, 0.7)',
                //     'rgba(255, 206, 86, 0.7)',
                //     'rgba(75, 192, 192, 0.7)',
                //     'rgba(153, 102, 255, 0.7)',
                //     'rgba(255, 159, 64, 0.7)',
                //     'rgba(199, 199, 199, 0.7)',
                //     'rgba(83, 102, 255, 0.7)',
                //     'rgba(40, 159, 64, 0.7)',
                //     'rgba(210, 99, 132, 0.7)'
                // ],
                
                borderColor: 'rgb(143, 7, 5)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Valor(R$)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Categorias'
                    }
                }
            }
        }
    }));

    
    // grafico de recebimentos
    fetchData('./js/charts/graficos.php', 'recebimentosChart', (data) => ({
        type: 'bar',
        data: {
            labels: data.recebimentos.labels,
            datasets: [{
                label: 'Valor Recebido',
                data: data.recebimentos.values,  // CORREÇÃO: usar values em vez de labels
                backgroundColor: 'rgba(54, 235, 54, 0.5)',
                borderColor: 'rgb(44, 143, 5)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Valor(R$)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Categorias'
                    }
                }
            }
        }
    }));

    

   

    // Gráfico de receitapor motorista2
    // fetchData('/mundial/js/charts/graficos.php', 'receitasMotoChart2', (data) => ({
    //     type: 'pie',
    //     data: {
    //         labels: data.receitaMoto.labels,
    //         datasets: [{
    //             label: 'Nº Caçambas',  // CORREÇÃO: Alterado para refletir o conteúdo
    //             data: data.receitaMoto.values_qtde,  // CORREÇÃO: usar values em vez de labels
    //             backgroundColor: [
    //                 'rgba(255, 99, 132, 0.7)',
    //                 'rgba(54, 162, 235, 0.7)',
    //                 'rgba(255, 206, 86, 0.7)',
    //                 'rgba(75, 192, 192, 0.7)',
    //                 'rgba(153, 102, 255, 0.7)',
    //                 'rgba(255, 159, 64, 0.7)',
    //                 'rgba(199, 199, 199, 0.7)',
    //                 'rgba(83, 102, 255, 0.7)',
    //                 'rgba(40, 159, 64, 0.7)',
    //                 'rgba(210, 99, 132, 0.7)'
    //             ],
    //             borderColor: 'rgba(255, 255, 255, 1)',
    //             borderWidth: 1
    //         }]
    //     },
    //     options: {
    //         responsive: true,
    //         plugins: {
    //             legend: {
    //                 position: 'left',  // Posição da legenda
    //             },
    //             title: {
    //                 display: true,
    //                 text: 'Distribuição de Caçambas por Cliente'
    //             }
    //         }
    //     }
    // }));
});
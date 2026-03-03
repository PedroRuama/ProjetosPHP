document.addEventListener('DOMContentLoaded', function () {

    // Função assíncrona genérica para buscar dados e renderizar
   async function fetchData(chartId, configGenerator) {
        
        let basePath;
        const host = window.location.hostname;

        // Verifica se o host CONTÉM "localhost" ou é um IP local (127.0.0.1)
        // Isso resolve o problema do "www.localhost"
        if (host.includes('localhost') || host === '127.0.0.1') {
            basePath = 'http://www.localhost/ProjetosPHP/Ystrategy_project/m_ys'; // Caminho do seu XAMPP
        } else {
            basePath = 'https://www.ystrategy.com.br/m_ys'; // Caminho do servidor online
        }

        // Monta a URL
        const url = `${basePath}/datas/graficos.php?chart=${chartId}`;
      
        console.log(url)
        // console.log(`Buscando dados em: ${url}`); // Descomente se precisar testar

        try {
            const ctxElement = document.getElementById(chartId);
            if (!ctxElement) return;

            // 3. FETCH COM CREDENCIAIS (Resolve o erro 302)
            const response = await fetch(url, {
                method: 'GET',
                credentials: 'include' // <--- OBRIGATÓRIO: Envia o login/sessão PHP junto com o pedido
            });

            if (!response.ok) {
                // Se der erro 302 ou 404, vai cair aqui
                throw new Error(`Erro HTTP! Status: ${response.status} - URL: ${url}`);
            }

            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                // Se o PHP devolver HTML (ex: tela de erro), mostra isso no console
                const text = await response.text();
                console.error("O servidor devolveu HTML em vez de JSON:", text.substring(0, 100));
                throw new Error('Resposta não é JSON (provavelmente erro de PHP ou Login)');
            }

            const data = await response.json();

            if (data.error) throw new Error(data.error);

            const ctx = ctxElement.getContext('2d');
            new Chart(ctx, configGenerator(data));

        } catch (error) {
            console.error(`Erro no gráfico ${chartId}:`, error);
            const chartElement = document.getElementById(chartId);
            if (chartElement) {
                chartElement.innerHTML = `
                    <div class="chart-error" style="color: red; padding: 10px; font-size: 12px;">
                        Erro: ${error.message}
                    </div>
                `;
            }
        }
    }
    // --- Objeto de Configuração de Todos os Gráficos ---
    // A chave é o ID do Canvas no HTML, o valor é uma função que retorna a config do Chart.js
    const chartConfigs = {

        // 1. Gráfico de Top 10 Clientes
        'salesChart': (data) => ({
            type: 'bar',
            data: {
                labels: data.clientes.labels,
                datasets: [{
                    label: 'Nº Caçambas',
                    data: data.clientes.values,
                    backgroundColor: 'rgba(54, 235, 99, 0.5)',
                    borderColor: 'rgba(46, 210, 87, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Quantidade de Caçambas' } },
                    x: { title: { display: true, text: 'Clientes' } }
                }
            }
        }),

        // 2. Gráfico de Top 10 Receitas
        'receitasChart': (data) => ({
            type: 'bar',
            data: {
                labels: data.receitas.labels,
                datasets: [{
                    label: 'Valor Total (R$)',
                    data: data.receitas.values,
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Valor Total (R$)' } },
                    x: { title: { display: true, text: 'Clientes' } }
                }
            }
        }),

        // 3. Gráfico de Receita por Motorista
        'receitasMotoChart': (data) => ({
            type: 'pie',
            data: {
                labels: data.receitaMoto.labels,
                datasets: [{
                    label: 'Valor Total (R$)',
                    data: data.receitaMoto.values,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)', 'rgba(54, 162, 235, 0.7)', 'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)', 'rgba(153, 102, 255, 0.7)', 'rgba(255, 159, 64, 0.7)',
                        'rgba(199, 199, 199, 0.7)', 'rgba(83, 102, 255, 0.7)', 'rgba(40, 159, 64, 0.7)',
                        'rgba(210, 99, 132, 0.7)'
                    ],
                    borderColor: 'rgba(255, 255, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'left' },
                    title: { display: true, text: 'Receita gerada por motorista' }
                }
            }
        }),

        // --- Gráficos Financeiros (Doughnuts) ---

        'faturamento_chart': (data) => ({
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.porcentagem_fat.fat_v,
                    backgroundColor: ['rgba(116, 154, 202, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false }, tooltip: { enabled: false } } }
        }),

        'Pags_n_r_charts': (data) => ({
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.porcentagem_fat.pags_n_r,
                    backgroundColor: ['rgba(97, 205, 35, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'custo_chart': (data) => ({
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.porcentagem_fat.custo_v,
                    backgroundColor: ['rgba(185, 8, 46, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'imposto_chart': (data) => ({
            type: 'doughnut',
            data: {
                datasets: [{
                    data: data.porcentagem_fat.imposto,
                    backgroundColor: ['rgba(185, 8, 46, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'lucro_bruto_chart': (data) => ({
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.porcentagem_fat.lucro_bruto,
                    backgroundColor: ['rgba(116, 154, 202, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'despesa_fixa_chart': (data) => ({
            type: 'doughnut',
            data: {
                datasets: [{
                    data: data.porcentagem_fat.despesa_f,
                    backgroundColor: ['rgba(185, 8, 46, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'despesa_v_chart': (data) => ({
            type: 'doughnut',
            data: {
                datasets: [{
                    data: data.porcentagem_fat.despesa_v,
                    backgroundColor: ['rgba(185, 8, 46, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'es_chart': (data) => ({
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.porcentagem_fat.entrada_saida,
                    backgroundColor: ['rgba(116, 154, 202, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'custos_i_chart': (data) => ({
            type: 'doughnut',
            data: {
                datasets: [{
                    data: data.porcentagem_fat.custo_investimentos,
                    backgroundColor: ['rgba(185, 8, 46, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'margem_c_chart': (data) => ({
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.porcentagem_fat.margem_contribuicao,
                    backgroundColor: ['rgba(116, 154, 202, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'despesa_f_chart': (data) => ({
            type: 'doughnut',
            data: {
                datasets: [{
                    data: data.porcentagem_fat.despesa_financeira,
                    backgroundColor: ['rgba(185, 8, 46, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'receita_f_chart': (data) => ({
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.porcentagem_fat.receita_financeira,
                    backgroundColor: ['rgba(97, 205, 35, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'outras_r_chart': (data) => ({
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.porcentagem_fat.outras_receitas,
                    backgroundColor: ['rgba(97, 205, 35, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'lucro_l_chart': (data) => ({
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.porcentagem_fat.lucro_liquido,
                    backgroundColor: ['rgba(116, 154, 202, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        }),

        'bonus_d_chart': (data) => ({
            type: 'doughnut',
            data: {
                datasets: [{
                    data: data.porcentagem_fat.bonus_dividendos,
                    backgroundColor: ['rgba(185, 8, 46, 0.7)', 'rgba(201, 211, 218, 0.7)'],
                    borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, title: { display: false } } }
        })
    };

    // --- Execução Otimizada ---
    // Itera sobre as chaves e só chama o fetch se o elemento HTML existir
    Object.keys(chartConfigs).forEach(chartId => {
        if (document.getElementById(chartId)) {
            fetchData(chartId, chartConfigs[chartId]);
        }
    });

});
<?php
// src/pages/faturas_cora_list.php
session_start();

include '../Elements/menu.php';
require_once '../../BD/conexao_pdo.php';

require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('FaturasCora')) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}

/* require_once __DIR__ . '/../../security/acesso.php';
* if (!temAcesso('FaturasCora')) {
*     erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
* }
*  */
// ---------------------------
//  QUERY DE DADOS E CÁLCULOS
// ---------------------------
try {
    // Busca faturas e conta quantos itens cada uma tem
    $sql = "SELECT 
                fc.*,
                COUNT(fio.id) as qtd_pedidos
            FROM faturas_cora fc
            LEFT JOIN faturas_itens_os fio ON fc.id = fio.id_fatura
            GROUP BY fc.id
            ORDER BY fc.id DESC";
            
    $stmt = $pdo->query($sql);
    $faturas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Totais para o Dashboard
    $totalRecebido = 0;
    $totalAberto = 0;
    
    foreach($faturas as $f) {
        // Normaliza o status (Remove espaços e põe em maiúsculo)
        $statusLimpo = strtoupper(trim($f['status']));
        $valor = floatval($f['valor_total']); 

        // Lógica de Soma 
        if($statusLimpo === 'PAGO') {
            $totalRecebido += $valor;
        } 
        elseif(in_array($statusLimpo, ['PENDENTE', ''])) {
            $totalAberto += $valor;
        }
    }

} catch (Exception $e) {
    echo "Erro de conexão: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Faturas Cora</title>

    <link rel="stylesheet" href="../../css/reset.css">
    <link rel="stylesheet" href="../../css/estilo.css">
    <link rel="stylesheet" href="../../css/form_cliente.css">
    <link rel="stylesheet" href="../../css/datas.css"> 
    
    <link rel="stylesheet" href="../../css/faturas_cora.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="box-dashboard">
        <div class="Conteudo-Dashbord">
            
            <div class="div_forms fatura-container">
                
                <div class="d-flex justify-content-between align-items-center mb-4 fatura-header-page" style="display:flex; justify-content:space-between; flex-wrap:wrap;">
                    <div>
                        <h1 class="h1_title" style="margin-bottom: 5px;">Faturas Cora</h1>
                        <p style="color: #64748b; font-size: 0.9rem;">Gestão Financeira Integrada</p>
                    </div>
                    
                    <div class="resumo-topo" style="display:flex; gap:15px; margin-top:10px;">
                        <div class="quadro-pedidos" style="background:white; padding:15px 25px; border-radius:10px; border-left:5px solid #22c55e; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
                            <span class="fatura-label">Recebido</span>
                            <div class="fatura-value" style="color:#15803d; font-size:1.2rem; font-weight:bold;">
                                R$ <?php echo number_format($totalRecebido, 2, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="quadro-pedidos" style="background:white; padding:15px 25px; border-radius:10px; border-left:5px solid #f59e0b; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
                            <span class="fatura-label">Em Aberto</span>
                            <div class="fatura-value" style="color:#b45309; font-size:1.2rem; font-weight:bold;">
                                R$ <?php echo number_format($totalAberto, 2, ',', '.'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if(isset($_SESSION['msg'])): ?>
                    <div style="margin-bottom: 20px;">
                        <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
                    </div>
                <?php endif; ?>

                <div class="lista-faturas">
                    <?php if(count($faturas) > 0): ?>
                        <?php foreach($faturas as $f): ?>
                            
                            <?php 
                                $st = strtoupper(trim($f['status']));
                                
                                // Definição de Cores
                                $statusClass = 'status-processando'; 
                                $statusNome = $st ?: 'Rascunho'; 

                                if($st == 'PAGO') { $statusClass = 'status-pago'; $statusNome = 'Pago'; }
                                // Adicionado PENDENTE visualmente também
                                elseif($st == 'PENDENTE') { $statusClass = 'status-pendente'; $statusNome = 'Pendente'; }
                                elseif($st == 'PROCESSANDO') { $statusClass = 'status-processando'; $statusNome = 'Rascunho'; }
                                elseif($st == 'CANCELADA') { $statusClass = 'status-vencido'; $statusNome = 'Cancelado'; }
                            ?>

                            <div class="fatura-card" id="card-<?php echo $f['id']; ?>">
                                <div class="fatura-header" onclick="toggleDetails(<?php echo $f['id']; ?>)">
                                    
                                    <div class="fatura-info-group" style="min-width:60px;">
                                        <span class="fatura-label">ID</span>
                                        <span class="fatura-value">#<?php echo $f['id']; ?></span>
                                    </div>

                                    <div class="fatura-info-group" style="flex:1;">
                                        <span class="fatura-label">Cora ID / Data</span>
                                        <span class="fatura-value" style="font-size:0.9rem;">
                                            <?php echo substr($f['cora_id'] ?? '---', 0, 15); ?>...
                                            <br>
                                            <small style="color:#64748b; font-weight:normal;">
                                                <?php echo date('d/m/Y', strtotime($f['data_emissao'] ?? date('Y-m-d'))); ?>
                                            </small>
                                        </span>
                                    </div>

                                    <form method="post" action="../../controllers/cancelar_fatura.php" style="display:inline">
                                        <input type="hidden" name="fatura_id" value="<?= $f['id'] ?>">

                                        <button
                                            type="submit"
                                            onclick="return confirm('Cancelar esta fatura?')"
                                            class="btn btn-danger btn-sm">
                                            Cancelar
                                        </button>
                                    </form>


                                    <div class="fatura-info-group" style="min-width:120px;">
                                        <span class="fatura-label">Valor</span>
                                        <span class="fatura-value valor">R$ <?php echo number_format($f['valor'], 2, ',', '.'); ?></span>
                                    </div>

                                    <div class="fatura-info-group">
                                        <span class="fatura-label">Status</span>
                                        <span class="status-badge <?php echo $statusClass; ?>">
                                            <?php echo $statusNome; ?>
                                        </span>
                                    </div>

                                    <div class="fatura-actions" onclick="event.stopPropagation()">
                                        <a href="../../controllers/sincronizar_fatura.php?id=<?php echo $f['id']; ?>" class="btn-icon" title="Atualizar"><i class="fas fa-sync-alt"></i></a>
                                        
                                        <?php if(!empty($f['link_boleto'])): ?>
                                            <a href="<?php echo $f['link_boleto']; ?>" target="_blank" class="btn-icon"><i class="fas fa-file-pdf" style="color:#ef4444;"></i></a>
                                        <?php endif; ?>
                                        
                                        <button class="btn-expand"><i class="fas fa-chevron-down"></i></button>
                                    </div>
                                </div>

                                <div class="fatura-details" id="details-<?php echo $f['id']; ?>">
                                    <h5 style="margin-bottom:10px; color:#475569; font-size:0.9rem;"><i class="fas fa-list"></i> Detalhes dos Pedidos</h5>
                                    
                                    <div class="pedidos-grid">
                                        <?php
                                        // Consulta Itens
                                        $sqlItens = "SELECT fio.num_pedido_os, fio.valor_pedido, os.data_entrega, os.Endereco, os.bairro 
                                                     FROM faturas_itens_os fio 
                                                     LEFT JOIN base_os os ON fio.num_pedido_os = os.num_pedido 
                                                     WHERE fio.id_fatura = ?";
                                        $stmtI = $pdo->prepare($sqlItens);
                                        $stmtI->execute([$f['id']]);
                                        $itens = $stmtI->fetchAll(PDO::FETCH_ASSOC);

                                        foreach($itens as $i): 
                                        ?>
                                            <div class="pedido-item">
                                                <div style="display:flex; justify-content:space-between;">
                                                    <strong>OS #<?php echo $i['num_pedido_os']; ?></strong>
                                                    <span style="font-size:0.8rem;"><?php echo date('d/m', strtotime($i['data_entrega'])); ?></span>
                                                </div>
                                                <div style="font-size:0.8rem; color:#64748b; margin:5px 0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                    <?php echo $i['Endereco']; ?> - <?php echo $i['bairro']; ?>
                                                </div>
                                                <div style="font-weight:bold; color:#0f172a;">R$ <?php echo number_format($i['valor_pedido'], 2, ',', '.'); ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                        
                                        <?php if(count($itens) == 0): ?>
                                            <p style="color:#94a3b8; font-size:0.85rem;">Nenhum detalhe encontrado.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align:center; padding:50px; color:#94a3b8;">
                            <i class="fas fa-folder-open" style="font-size:3rem; margin-bottom:10px;"></i><br>
                            Nenhuma fatura encontrada.
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <script>
        function toggleDetails(id) {
            var el = document.getElementById('details-'+id);
            var card = document.getElementById('card-' + id);
            if(el.style.display === 'block') {
                el.style.display = 'none';
                card.classList.remove('expanded');
            } else {
                el.style.display = 'block';
                card.classList.add('expanded');
            }
        }
    </script>

</body>
</html>

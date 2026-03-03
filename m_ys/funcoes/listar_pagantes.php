<?php
include_once __DIR__ . '/../BD/conexao.php';

if (!isset($_GET['id_cliente_vinculado'])) exit;

$id_cliente = mysqli_real_escape_string($conexao, $_GET['id_cliente_vinculado']);

// Busca pagantes + Endereço Principal
$query = "
    SELECT p.*, 
           e.rua, e.numero, e.bairro, e.cidade
    FROM base_pagantes p
    LEFT JOIN base_enderecos_pagantes e ON p.id = e.id_pagante
    WHERE p.id_cliente_vinculado = '{$id_cliente}'
    GROUP BY p.id 
    ORDER BY p.nome_pagante ASC
";

$result = mysqli_query($conexao, $query);
?>

<div class="modern-table">
    <table class="table-orders">
        <thead>
            <tr>
                <th>Nome / Acesso</th>
                <th>Documento</th>
                <th>Contato</th>
                <th>Endereço Principal</th>
                <th style="text-align: center;">Ações</th>
            </tr>
        </thead>
        <tbody>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($pagante = $result->fetch_assoc()): ?>
                <tr>
                    
                    <td>
                        <strong style="color: var(--primary-blue);"><?php echo $pagante['nome_pagante']; ?></strong>
                        <br>
                        <?php if(!empty($pagante['senha'])): ?>
                            <span class="badge status-entregue" style="margin-top: 5px; display: inline-block;">
                                <i class="fas fa-lock"></i> Web Ativo
                            </span>
                        <?php else: ?>
                            <span class="badge status-pendente" style="margin-top: 5px; display: inline-block;">
                                Sem Senha
                            </span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <span class="card-label"><?php echo $pagante['tipo_documento']; ?></span><br>
                        <span style="font-weight: 500;"><?php echo $pagante['documento_identidade']; ?></span>
                    </td>

                    <td>
                        <div style="display: flex; flex-direction: column; gap: 2px;">
                            <span style="font-size: 0.85rem; color: #64748b;">
                                <i class="far fa-envelope"></i> <?php echo $pagante['email_cobranca']; ?>
                            </span>
                            <span style="font-size: 0.85rem; color: #64748b;">
                                <i class="fas fa-phone"></i> <?php echo $pagante['telefone']; ?>
                            </span>
                        </div>
                    </td>

                    <td>
                        <?php if(!empty($pagante['rua'])): ?>
                            <div style="font-size: 0.85rem;">
                                <?php echo $pagante['rua'] . ', ' . $pagante['numero']; ?><br>
                                <span style="color: #94a3b8;"><?php echo $pagante['bairro'] . ' - ' . $pagante['cidade']; ?></span>
                            </div>
                        <?php else: ?>
                            <span style="color:#94a3b8;">- Sem endereço -</span>
                        <?php endif; ?>
                    </td>

                    <td style="text-align: center;">
                        <form action="../../controllers/delete.php" method="post" onsubmit="return confirm('ATENÇÃO: Isso removerá o pagante e todos os seus endereços. Confirmar?')">
                            <input type="hidden" name="id" value="<?php echo $pagante['id']; ?>">
                            <input type="hidden" name="tabela" value="base_pagantes">
                            
                            <button type="submit" class="delete_btn" style="background: transparent; border: none; color: #ef4444; cursor: pointer; font-size: 1.1rem;">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="padding: 30px; text-align:center; color: #64748b;">
                    <i class="fas fa-users-slash" style="font-size: 2rem; margin-bottom: 10px; display: block; opacity: 0.5;"></i>
                    Nenhum pagante cadastrado para este cliente.
                </td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>
</div>

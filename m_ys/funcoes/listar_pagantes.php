<?php

include_once __DIR__ . '/../BD/conexao.php';

if (!isset($_GET['id_cliente_vinculado'])) {
    exit;
}

$id_cliente = mysqli_real_escape_string(
    $conexao,
    $_GET['id_cliente_vinculado']
);

// Busca pagantes do cliente
$query = "
    SELECT *
    FROM base_pagantes
    WHERE id_cliente_vinculado = '{$id_cliente}'
    ORDER BY nome_pagante ASC
";

$result = mysqli_query($conexao, $query);

?>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Documento</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>❌</th>
            </tr>
        </thead>
        <tbody>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($pagante = $result->fetch_assoc()): ?>

                <tr>
                    <td><?php echo $pagante['nome_pagante']; ?></td>

                    <td>
                        <?php echo $pagante['tipo_documento']; ?>:
                        <?php echo $pagante['documento_identidade']; ?>
                    </td>

                    <td><?php echo $pagante['email_cobranca']; ?></td>

                    <td><?php echo $pagante['telefone']; ?></td>

                    <td>
                        <form action="../../controllers/delete.php"
                              method="post"
                              onsubmit="return confirm('Deseja remover este pagante?')">

                            <input type="hidden" name="id"
                                   value="<?php echo $pagante['id']; ?>">

                            <input type="hidden" name="tabela"
                                   value="base_pagantes">

                            <button type="submit" class="delete_btn">
                                <i class="fas fa-trash-alt"></i>
                            </button>

                        </form>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="5" style="text-align:center;">
                    Nenhum pagante cadastrado para este cliente
                </td>
            </tr>

        <?php endif; ?>

        </tbody>
    </table>
</div>

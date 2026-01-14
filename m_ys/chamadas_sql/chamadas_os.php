<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
include_once __DIR__ . '/../BD/conexao.php';
include_once __DIR__ . '/../BD/conexao_pdo.php';

// echo "<script> console.log('chamadas_os'); </script>";

$hoje = date('Y-m-d');


// VISÃO consulta pedido em aberto

if ($acp == 'EM_ABERTO') {

    if ($_SESSION['ACESSO'] == 'USER') {
        if ($D_R_S_M1 == null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*,(select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta order by data_entrega desc, num_pedido desc") or die($mysqli_error);
            // echo 1;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and (data_entrega in ($D_R_S_M1) or data_retirada in ($D_R_S_M2)) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta order by data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 2;
        } elseif ($D_R_S_M1 == null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and data_retirada in ($D_R_S_M2) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta order by data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 3;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and data_entrega in ($D_R_S_M1) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta order by data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 4; 
        }
    } elseif ($_SESSION['ACESSO'] != 'ADMIN') {
        if ($D_R_S_M1 == null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*,(select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and b.Usuario = '$user' AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta order by  data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 5;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and (data_entrega in ($D_R_S_M1) or data_retirada in ($D_R_S_M2)) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta order by data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 6;
        } elseif ($D_R_S_M1 == null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and data_retirada in ($D_R_S_M2) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta order by data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 7;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and data_entrega in ($D_R_S_M1) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta order by data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 8;
        }
    } else {
        if ($D_R_S_M1 == null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*,(select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and  b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null  $se order by  data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 9;
        } elseif ($meses_consulta != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*,(select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and  b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null  $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta order by  data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 10;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and (data_entrega in ($D_R_S_M1) or data_retirada in ($D_R_S_M2) ) $se order by data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 11;
        } elseif ($D_R_S_M1 == null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and data_retirada in ($D_R_S_M2) $se order by data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 12;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro is null and data_entrega in ($D_R_S_M1) $se order by  data_entrega desc,num_pedido desc") or die($mysqli_error);
            // echo 13;
        }
    }
} else {


    //aaaaaa
    if ($_SESSION['ACESSO'] == 'USER') {

        if ($D_R_S_M1 == null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*,(select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and  b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago' order by data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 14;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and (data_entrega in ($D_R_S_M1) or data_retirada in ($D_R_S_M2) ) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago' order by  data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 15;
        } elseif ($D_R_S_M1 == null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and data_retirada in ($D_R_S_M2) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago' order by  data_entrega desc,num_pedido desc LIMIT 1500 ") or die($mysqli_error);
            // echo 16;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and data_entrega in ($D_R_S_M1) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago'  order by data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 17;
        }
    } else if ($_SESSION['ACESSO'] != 'ADMIN') {

        if ($D_R_S_M1 == null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*,(select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and  b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and b.Usuario = '$user' $se order by data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 18;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and (data_entrega in ($D_R_S_M1) or data_retirada in ($D_R_S_M2) ) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago' order by  data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 19;
        } elseif ($D_R_S_M1 == null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and data_retirada in ($D_R_S_M2) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago' order by data_entrega desc,num_pedido desc LIMIT 1500 ") or die($mysqli_error);
            // echo 20;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and data_entrega in ($D_R_S_M1) and b.Usuario = '$user' $se AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago' order by  data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 21;
        }
    } elseif (isset($meses_consulta) && $meses_consulta != null) {
        if ($D_R_S_M1 == null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*,(select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and  b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' $check_pago AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta $se order by data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 22;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and (data_entrega in ($D_R_S_M1) or data_retirada in ($D_R_S_M2) ) AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago' $se order by data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 23;
        } elseif ($D_R_S_M1 == null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and data_retirada in ($D_R_S_M2) AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago' $se order by data_entrega desc,num_pedido desc LIMIT 1500 ") or die($mysqli_error);
            // echo 24;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and data_entrega in ($D_R_S_M1) AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago' $se order by data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 25;
        }
    } else {
        if ($D_R_S_M1 == null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*,(select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and  b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' $check_pago $se order by data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 26;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and (data_entrega in ($D_R_S_M1) or data_retirada in ($D_R_S_M2)) AND EXTRACT(MONTH FROM b.data_entrega) in ($meses_consulta) AND EXTRACT(YEAR FROM b.data_entrega) = $ano_consulta AND b.status_pagamento = '$pago' $se order by data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 27;
        } elseif ($D_R_S_M1 == null && $D_R_S_M2 != null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and data_retirada in ($D_R_S_M2) $se order by  data_entrega desc,num_pedido desc LIMIT 1500 ") or die($mysqli_error);
            // echo 28;
        } elseif ($D_R_S_M1 != null && $D_R_S_M2 == null) {
            $base_os_g =  mysqli_query($conexao, "select b.*, (select telefone_contato from base_clientes a where a.codigo_cliente = b.codigo_cliente ) as telefone  from base_os b INNER JOIN base_clientes c on b.codigo_cliente = c.codigo_cliente where b.status like '%$scp%' and c.telefone_contato like '%$tcp%' and b.nome_cliente like '%$ncp%' and b.endereco like '%$ecp%' and b.motorista like '%$mcp%' and b.aterro like '%$acp%' and data_entrega in ($D_R_S_M1) $se order by  data_entrega desc,num_pedido desc LIMIT 1500") or die($mysqli_error);
            // echo 29;
        }
    }
}


// $pedidos_do_dia = mysqli_query($conexao, 'SELECT COUNT(num_pedido) from base_os WHERE (data_pagamento = ');

?>
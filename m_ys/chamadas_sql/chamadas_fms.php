<?php
include_once __DIR__ . '/../BD/conexao.php';
include_once __DIR__ . '/../BD/conexao_pdo.php';

 

if (!isset($_SESSION['usuario']) && !isset($_SESSION['motorista'])) {

    header("Location: ../../index.php");

    exit;
} else {


    $user1 = $_SESSION['usuario'];

    if (isset($user1)) {
        $user = $user1;
    } else {
        $userMoto = $_SESSION['motorista'];

        $n = explode(' ', $userMoto);

        $pN = $n[0]; // 'Carlos'
        $user = $pN;
    }
}


if ($_SESSION['ACESSO'] == 'FORMIGA' && !isset($_GET['se_FORMIGA'])) {
    echo "<script>location.href='form_m_servicos_NEW.php?se_FORMIGA';</script>";
}


$C_D_I_F1 =  mysqli_query($conexao, "select * from consulta where entrega <> '' and tabela = 'servico'") or die($mysqli_error);

while ($arquivos1 = $C_D_I_F1->fetch_assoc()) {

    $im = $arquivos1['entrega'];

    $Q = "SELECT * FROM `consulta` WHERE entrega <> '' and tabela = 'servico' ";

    $R = mysqli_query($conexao, $Q);

    $row11 = mysqli_num_rows($R);

    $hoje = date('Y,m,d');
}


// $pedidos_aberto = mysqli_query($conexao, "select  motorista,aterro,status,tipo_os,data_entrega,data_retirada,Endereco,numero,complemento,(select num_pedido from base_os a where  data_retirada = '$im' and a.num_pedido = x.num_pedido and a.motorista = x.motorista and a.codigo_cliente = x.codigo_cliente)as Ped_ret,(select obs from base_os b where b.num_pedido = x.num_pedido and b.motorista = x.motorista and (data_entrega = '$im' or data_retirada = '$im') and b.codigo_cliente = x.codigo_cliente) as comentario,(select num_pedido from base_os c where  c.num_pedido = x.num_pedido and c.motorista = x.motorista and data_entrega = '$im'  and c.codigo_cliente = x.codigo_cliente and (status = 'Entregar' or status = 'entregue') ) as Ped_ENT from base_os x where  (data_entrega = '$im' or  (data_retirada = '$im' and status <> 'Entregue') )  GROUP BY motorista order by Endereco,troca") or die($mysqli_error);                
$pedidos_aberto = mysqli_query($conexao, "select * from base_os where data_entrega = '$im' OR data_retirada = '$im' group by motorista;") or die($mysqli_error);


$aterross =  mysqli_query($conexao, "select * from base_aterro order by nome_aterro") or die($mysqli_error);


$e_a_p_m =  mysqli_query($conexao, "SELECT 
                        motorista,
                   
                        COUNT(CASE 
                                WHEN tipo_os <> 'Troca' 
                                AND data_entrega = '$im' 
                                THEN 1 END) AS Entregar,
                                
                                (SELECT 

                        COUNT(CASE 
                                WHEN (status = 'Retirar' OR status = 'Retirado') 
                                AND data_retirada = '$im'   
                                THEN 1 END) 
                        - COUNT(CASE 
                               WHEN (status IN ('Entregar', 'Entregue', 'Retirar', 'Retirado')) 
                                AND (tipo_os = 'Troca' OR troca != '')
                                AND (data_entrega = '$im' OR data_retirada ='$im')
                                AND (Motorista_retirada = b.motorista AND b.data_retirada = '$im') 
                                THEN 1 END)

                    FROM base_os b
                    WHERE b.Motorista_retirada = a.motorista) AS Retirar,

                        (SELECT 
                           COUNT(CASE 
                                WHEN (status IN ('Entregar', 'Entregue', 'Retirar', 'Retirado')) 
                                AND (tipo_os = 'Troca' OR troca != '')
                                AND (data_entrega = '$im' OR data_retirada ='$im')
                                AND (Motorista_retirada = b.motorista AND b.data_retirada = '$im') 
                                THEN 1 END)
                        FROM base_os b
                        WHERE b.Motorista_retirada = a.motorista) AS Trocar,

                        
                        (COUNT(CASE 
                                WHEN (status = 'Entregar' OR status = 'Entregue') 
                                AND tipo_os <> 'Troca' 
                                AND data_entrega = '$im' 
                                THEN 1 END) +
                        COUNT(CASE 
                                WHEN (status IN ('Entregar', 'Entregue', 'Retirar', 'Retirado')) 
                                AND tipo_os = 'Troca' 
                                AND data_entrega = '$im'
                                THEN 1 END) +
                        COUNT(CASE 
                                WHEN (status = 'Retirar' OR status = 'Retirado') 
                                AND tipo_os <> 'Troca'
                                AND data_retirada = '$im' 
                                THEN 1 END) 
                        - COUNT(CASE 
                                WHEN (status = 'Retirar' OR status = 'Retirado') 
                                AND (confirm_troca = '1' OR tipo_os = 'Troca')
                                AND data_entrega = '$im'
                                THEN 1 END)) AS Total
                    FROM base_os a
                    GROUP BY motorista;
                    ") or die($mysqli_error);


if (isset($_GET['se_FORMIGA']) && !isset($_SESSION['motorista'])) {
    $tipo_servico_filtro = "(tipo_servico='FORMIGA' OR tipo_servico='AMBOS')";
} elseif (isset($_SESSION['usuario']) && !isset($_SESSION['motorista'])) {
    $tipo_servico_filtro = "(tipo_servico='MUNDIAL' OR tipo_servico='AMBOS' OR tipo_servico IS NULL)";
} else {
    $tipo_servico_filtro =  "1=1";
}





$status_by_moto = mysqli_query($conexao, "WITH Contagens AS (
    SELECT
        motorista,
        SUM(
            CASE
                WHEN (status = 'Entregar') AND tipo_os <> 'Troca' AND data_entrega = '$im' THEN 1
                WHEN (status IN ('Entregar', 'Retirar')) AND tipo_os = 'Troca' AND data_entrega = '$im' THEN 1
                WHEN (status = 'Retirar') AND tipo_os <> 'Troca' AND data_retirada = '$im' THEN 1
                WHEN (status = 'Retirar') AND (confirm_troca = '1' OR tipo_os = 'Troca') AND data_entrega = '$im' THEN -1
                ELSE 0
            END
        ) AS pendentes,
        SUM(
            CASE
                WHEN (status = 'Entregue') AND tipo_os <> 'Troca' AND data_entrega = '$im' THEN 1
                WHEN (status IN ('Entregue', 'Retirado')) AND tipo_os = 'Troca' AND data_entrega = '$im' THEN 1
                WHEN (status = 'Retirado') AND tipo_os <> 'Troca' AND data_retirada = '$im' THEN 1
                WHEN (status = 'Retirado') AND (confirm_troca = '1' OR tipo_os = 'Troca') AND data_entrega = '$im' THEN -1
                ELSE 0
            END
        ) AS realizados
        
    FROM base_os
    GROUP BY motorista
)
SELECT *
FROM Contagens
WHERE 
    pendentes <> 0 OR realizados <> 0;");




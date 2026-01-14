<?php

 include('conexao.php');



 $usuario = $_SESSION['usuario'];



 ?>



 <?php



 $incluircadastro1 = $conexao ->prepare("DELETE FROM consulta where tabela = 'pedido' and usuario = '$usuario' ");

 $incluircadastro1->execute();

 echo "<script>location.href='../../src/pages/form_rt.php';</script>";


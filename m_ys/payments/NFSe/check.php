<?php
echo "<h3>Verificação de Extensões NFS-e</h3>";
$extensoes = ['soap', 'openssl', 'dom', 'libxml', 'pdo', 'pdo_mysql'];

foreach ($extensoes as $ext) {
    $status = extension_loaded($ext) ? "<b style='color:green;'>ATIVADA</b>" : "<b style='color:red;'>FALTANDO</b>";
    echo str_pad(strtoupper($ext), 15, '.') . " $status <br>";
}

?>
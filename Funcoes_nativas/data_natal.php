<?php
$hoje = new DateTime('');
$natal = new Datetime("2025-12-25");
$intervalo = $hoje->diff($natal);
Echo "Faltam" . $intervalo->days. "Dias para o natal";
?>
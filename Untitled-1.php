<?php

$nomeDoce = "Brigadeiro";
$valorCompra = 50.00;
$cupom = "sim"; 

if ($cupom == "sim") {
    $valorFinal = $valorCompra - ($valorCompra * 0.10); 
} else {
    $valorFinal = $valorCompra; 
}

echo "Doce escolhido: " . $nomeDoce . "<br>";
echo "Valor final da compra: R$ " . number_format($valorFinal, 2, ',', '.');

?>
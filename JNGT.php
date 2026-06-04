<?php

$codigo = 3;

switch ($codigo) {
    case 1:
        $setor = "Balas";
        break;

    case 2:
        $setor = "Pirulitos";
        break;

    case 3:
        $setor = "Chocolates";
        break;

    case 4:
        $setor = "Gomas";
        break;

    case 5:
        $setor = "Marshmallows";
        break;

    default:
        $setor = "Categoria inválida";
}

echo "O produto será listado no setor: " . $setor;

?>
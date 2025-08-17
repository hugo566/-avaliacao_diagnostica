<?php

// QUESTÃO 01

$temp1 = 25;
$temp2 = 32;
$temp3 = 12;
$temp4 = 20;
$temp5 = 28;

$temperaturas = [$temp1, $temp2, $temp3, $temp4, $temp5];
$somaTemperaturas = 0;

echo "<h2>QUESTÃO 01</h2>";
foreach ($temperaturas as $temperatura) {
    echo "Temperatura: " . $temperatura . "°C - ";
    if ($temperatura > 30) {
        echo "Alerta: temperatura alta!<br>";
    } elseif ($temperatura < 15) {
        echo "Alerta: temperatura baixa!<br>";
    } else {
        echo "Temperatura normal.<br>";
    }
    $somaTemperaturas += $temperatura;
}

$mediaTemperaturas = $somaTemperaturas / count($temperaturas);
echo "Média das temperaturas: " . number_format($mediaTemperaturas, 2) . "°C<br><br>";

?>



<?php

// QUESTÃO 02 

$numeroTabuada = 7;

echo "<h2>QUESTÃO 02</h2>";
for ($i = 1; $i <= 10; $i++) {
    $resultado = $numeroTabuada * $i;
    $parOuImpar = ($resultado % 2 == 0) ? "par" : "ímpar";
    echo $numeroTabuada . " x " . $i . " = " . $resultado . " ( " . $parOuImpar . ")<br>";
}
echo "<br>";

?>



<?php

// QUESTÃO 03 
$produto1 = 50.00;
$produto2 = 75.50;
$produto3 = 30.00;
$produto4 = 60.25;
$produto5 = 45.75;

$totalCompra = $produto1 + $produto2 + $produto3 + $produto4 + $produto5;

echo "<h2>QUESTÃO 03</h2>";
echo "Total da compra: R$ " . number_format($totalCompra, 2) . "<br>";

if ($totalCompra > 200) {
    $desconto = $totalCompra * 0.10;
    $totalComDesconto = $totalCompra - $desconto;
    echo "Desconto de 10% aplicado! Valor com desconto: R$ " . number_format($totalComDesconto, 2) . "<br>";
} else {
    echo "Nenhum desconto aplicado.<br>";
}
echo "<br>";

?>



<?php

// QUESTÃO 04 

$idade1 = 8;
$idade2 = 15;
$idade3 = 30;
$idade4 = 65;
$idade5 = 19;

$idades = [$idade1, $idade2, $idade3, $idade4, $idade5];

$criancas = 0;
$adolescentes = 0;
$adultos = 0;
$idosos = 0;

echo "<h2>QUESTÃO 04</h2>";
foreach ($idades as $idade) {
    echo "Idade: " . $idade . " anos - ";
    if ($idade < 13) {
        echo "Criança<br>";
        $criancas++;
    } elseif ($idade >= 13 && $idade <= 19) {
        echo "Adolescente<br>";
        $adolescentes++;
    } elseif ($idade >= 20 && $idade <= 59) {
        echo "Adulto<br>";
        $adultos++;
    } else {
        echo "Idoso<br>";
        $idosos++;
    }
}

echo "<br>Resumo por categoria:<br>";
echo "Crianças: " . $criancas . "<br>";
echo "Adolescentes: " . $adolescentes . "<br>";
echo "Adultos: " . $adultos . "<br>";
echo "Idosos: " . $idosos . "<br>";

?>
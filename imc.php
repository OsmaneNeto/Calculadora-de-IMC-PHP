<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = $_POST["peso"];
    $altura = $_POST["altura"];

    if ($peso > 0 && $altura > 0) {
        $imc = $peso / ($altura * $altura);
        $imcFormatado = number_format($imc, 2, ',', '.');

        // Valida o peso da pessoa
        if ($imc < 18.5) {
            $situacao = "Abaixo do peso";
        } elseif ($imc < 25) {
            $situacao = "Peso normal";
        } elseif ($imc < 30) {
            $situacao = "Sobrepeso";
        } elseif ($imc < 35) {
            $situacao = "Obesidade grau I";
        } elseif ($imc < 40) {
            $situacao = "Obesidade grau II (severa)";
        } else {
            $situacao = "Obesidade grau III (mórbida)";
        }

        // Retorna para o html
        echo "<h2>Resultado do IMC</h2>";
        echo "Peso: {$peso} kg<br>";
        echo "Altura: {$altura} m<br>";
        echo "IMC: <strong>{$imcFormatado}</strong><br>";
        echo "Classificação: <strong>{$situacao}</strong>";
    } else {
        echo "Peso e altura devem ser maiores que zero.";
    }
} else {
    echo "Acesso inválido.";
}
?>

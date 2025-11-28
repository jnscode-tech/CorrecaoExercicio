<?php
$resultado = "";
$area = "";

if ($_POST) {

    $lados = 0;
//verifica se tem informacao nos inputs dos formularios
//se tiver inserir um valor na variavel lado
    if (!empty($_POST["lado1"])) $lados++;
    if (!empty($_POST["lado2"])) $lados++;
    if (!empty($_POST["lado3"])) $lados++;
    if (!empty($_POST["lado4"])) $lados++;
    if (!empty($_POST["lado5"])) $lados++;

    // Pega os 5 valores
    $lado1 = $_POST["lado1"];
    $lado2 = $_POST["lado2"];
    $lado3 = $_POST["lado3"];
    $lado4 = $_POST["lado4"];
    $lado5 = $_POST["lado5"];

    if ($lados == 3) {

        $resultado = "TRIÂNGULO";
        $a = $lado1;
        $b = $lado2;
        $c = $lado3;

        $p = ($a + $b + $c) / 2;
        $area = "Área: " . sqrt($p * ($p - $a) * ($p - $b) * ($p - $c));

    } elseif ($lados == 4) {

        if ($lado1 == $lado2 && $lado2 == $lado3 && $lado3 == $lado4) {
            $resultado = "QUADRADO";
            $area = "Área: " . ($lado1 * $lado1) . " cm²";
        } else {
            $resultado = "Os 4 lados precisam ser iguais para ser um quadrado.";
        }

    } elseif ($lados == 5) {

        // Verificar se é pentágono regular
        if ($lado1 == $lado2 && $lado2 == $lado3 && $lado3 == $lado4 && $lado4 == $lado5) {
            $resultado = "PENTÁGONO REGULAR";

            // Cálculo da área
            $areaCalc = (5 * ($lado1 * $lado1)) / (4 * tan(pi() / 5));
            $area = "Área: " . number_format($areaCalc, 2) . " cm²";
        } else {
            $resultado = "PENTÁGONO (não regular)";
            $area = "Não é possível calcular a área porque os lados são diferentes.";
        }
    }
}
?>


<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Exercício 2 - Polígono</h2>

    <form method="post">

        <input type="number" step="0.01" name="lado1" placeholder="Lado 1 (não obrigatório)">
        <input type="number" step="0.01" name="lado2" placeholder="Lado 2 (não obrigatório)">
        <input type="number" step="0.01" name="lado3" placeholder="Lado 3 (não obrigatório)">
        <input type="number" step="0.01" name="lado4" placeholder="Lado 4 (não obrigatório)">
        <input type="number" step="0.01" name="lado5" placeholder="Lado 5 (não obrigatório)">

        <button>Calcular</button>
    </form>

    <div class="result">
        <?= $resultado ?><br>
        <?= $area ?>
    </div>
</div>

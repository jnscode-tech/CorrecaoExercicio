<?php
$resultado = "";
$area = "";

if ($_POST) {

    $lados = 0;

    if (!empty($_POST["lado1"])) $lados++;
    if (!empty($_POST["lado2"])) $lados++;
    if (!empty($_POST["lado3"])) $lados++;
    if (!empty($_POST["lado4"])) $lados++;
    if (!empty($_POST["lado5"])) $lados++;
    if (!empty($_POST["lado6"])) $lados++;

    // Pegando os valores
    $lado1 = $_POST["lado1"];
    $lado2 = $_POST["lado2"];
    $lado3 = $_POST["lado3"];
    $lado4 = $_POST["lado4"];
    $lado5 = $_POST["lado5"];
    $lado6 = $_POST["lado6"];

    // MENOS DE 3 LADOS
    if ($lados < 3) {
        $resultado = "NÃO É UM POLÍGONO";
        $area = "";

    // TRIÂNGULO
    } elseif ($lados == 3) {

        $resultado = "TRIÂNGULO";

        $a = $lado1;
        $b = $lado2;
        $c = $lado3;

        $p = ($a + $b + $c) / 2;
        $areaTri = sqrt($p * ($p - $a) * ($p - $b) * ($p - $c));

        $area = "Área: " . number_format($areaTri, 2) . " cm²";

    // QUADRADO
    } elseif ($lados == 4) {

        if ($lado1 == $lado2 && $lado2 == $lado3 && $lado3 == $lado4) {
            $resultado = "QUADRADO";
            $area = "Área: " . ($lado1 * $lado1) . " cm²";
        } else {
            $resultado = "Os 4 lados precisam ser iguais para ser um quadrado.";
            $area = "";
        }

    // PENTÁGONO
    } elseif ($lados == 5) {

        if ($lado1 == $lado2 && $lado2 == $lado3 && $lado3 == $lado4 && $lado4 == $lado5) {

            $resultado = "PENTÁGONO REGULAR";

            $areaPent = (5 * ($lado1 * $lado1)) / (4 * tan(pi() / 5));
            $area = "Área: " . number_format($areaPent, 2) . " cm²";

        } else {
            $resultado = "PENTÁGONO (não regular)";
            $area = "Não é possível calcular a área porque os lados são diferentes.";
        }

    // MAIS DE 5 LADOS
    } else {
        $resultado = "POLÍGONO NÃO IDENTIFICADO";
        $area = "";
    }
}
?>

<!-- FORMULÁRIO -->
 <link rel="stylesheet" href="style.css">
<div class="container">
    <form method="post">
        <label>Lado 1: <input type="number" name="lado1"></label>
        <label>Lado 2: <input type="number" name="lado2"></label>
        <label>Lado 3: <input type="number" name="lado3"></label>
        <label>Lado 4: <input type="number" name="lado4"></label>
        <label>Lado 5: <input type="number" name="lado5"></label>
        <label>Lado 6: <input type="number" name="lado6"></label>

        <button type="submit">Calcular</button>
    </form>

    <h2><?php echo $resultado; ?></h2>
    <h3><?php echo $area; ?></h3>
</div>

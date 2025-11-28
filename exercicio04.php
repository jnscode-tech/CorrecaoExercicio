<?php
$resp = "";

if ($_POST) {
    $a = $_POST["a"];
    $b = $_POST["b"];
    $c = $_POST["c"];

    if ($a == $b && $b == $c) {
        $resp = "Triângulo Equilátero";
    } elseif ($a == $b || $b == $c || $a == $c) {
        $resp = "Triângulo Isósceles";
    } else {
        $resp = "Triângulo Escaleno";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Classificar Triângulo</h2>

    <form method="post">
        <input type="number" step="0.01" name="a" placeholder="Lado A" required>
        <input type="number" step="0.01" name="b" placeholder="Lado B" required>
        <input type="number" step="0.01" name="c" placeholder="Lado C" required>

        <button>Classificar</button>
    </form>

    <div class="result"><?= $resp ?></div>
</div>

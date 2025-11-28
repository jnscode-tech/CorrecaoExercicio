<?php
$resultado = "";

if ($_POST) {
    $idade = $_POST["idade"];
    $valor = $_POST["valor"];

    if ($idade < 12) {
        $resultado = "Meia entrada: R$ " . ($valor / 2);
    } elseif ($idade <= 59) {
        $resultado = "Inteira: R$ " . $valor;
    } else {
        $resultado = "Desconto 30%: R$ " . ($valor * 0.7);
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Valor do Ingresso</h2>

    <form method="post">
        <input type="number" name="idade" placeholder="Idade" required>
        <input type="number" step="0.01" name="valor" placeholder="Valor do ingresso" required>

        <button>Calcular</button>
    </form>

    <div class="result"><?= $resultado ?></div>
</div>

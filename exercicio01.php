<?php
$resultado = "";

if ($_POST) {
    $altura = $_POST["altura"];
    $sexo = $_POST["sexo"];

    if ($sexo == 1) {
        $resultado = "Peso ideal: " . (62.1 * $altura - 44.7) . " kg";
    } elseif ($sexo == 2) {
        $resultado = "Peso ideal: " . (72.7 * $altura - 58) . " kg";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Calcular Peso Ideal</h2>

    <form method="post">
        <input type="number" step="0.01" name="altura" placeholder="Altura (m)" required>
        
        <select name="sexo" required>
            <option value="">Selecione o sexo</option>
            <option value="1">Feminino</option>
            <option value="2">Masculino</option>
        </select>

        <button>Calcular</button>
    </form>

    <div class="result"><?= $resultado ?></div>
</div>

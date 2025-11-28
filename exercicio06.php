<?php
$resultado = "";

if ($_POST) {

    $pontos = 0;

    if ($_POST['p0'] == "s") $pontos++;
    if ($_POST['p1'] == "s") $pontos++;
    if ($_POST['p2'] == "s") $pontos++;
    if ($_POST['p3'] == "s") $pontos++;
    if ($_POST['p4'] == "s") $pontos++;

    if ($pontos == 5) {
        $resultado = "Assassino";
    } elseif ($pontos >= 3) {
        $resultado = "Cúmplice";
    } elseif ($pontos == 2) {
        $resultado = "Suspeita";
    } else {
        $resultado = "Inocente";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Investigação Criminal</h2>

    <form method="post">

        <label>Telefonou para a vítima?</label>
        <select name="p0">
            <option value="n">Não</option>
            <option value="s">Sim</option>
        </select>

        <label>Esteve no local do crime?</label>
        <select name="p1">
            <option value="n">Não</option>
            <option value="s">Sim</option>
        </select>

        <label>Mora perto da vítima?</label>
        <select name="p2">
            <option value="n">Não</option>
            <option value="s">Sim</option>
        </select>

        <label>Devia para a vítima?</label>
        <select name="p3">
            <option value="n">Não</option>
            <option value="s">Sim</option>
        </select>

        <label>Já trabalhou com a vítima?</label>
        <select name="p4">
            <option value="n">Não</option>
            <option value="s">Sim</option>
        </select>

        <button>Ver Resultado</button>
    </form>

    <div class="result"><?= $resultado ?></div>
</div>

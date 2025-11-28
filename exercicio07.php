<?php
$resultado = "";

if ($_POST) {
    $litros = $_POST["litros"];
    $tipo = $_POST["tipo"];
    
    if ($tipo == "A") {
        $preco = 3.00;

        if ($litros <= 20) {
            $desconto = 0.03;
            $percentual = "3%";
        } else {
            $desconto = 0.05;
            $percentual = "5%";
        }

    } else { // GASOLINA
        $preco = 5.00;

        if ($litros <= 20) {
            $desconto = 0.04;
            $percentual = "4%";
        } else {
            $desconto = 0.06;
            $percentual = "6%";
        }
    }

    // Cálculos
    $total = $litros * $preco;
    $valorDesconto = $total * $desconto;
    $valorFinal = $total - $valorDesconto;

    // Resultado detalhado
    $resultado = 
        "Preço por litro: R$ " . number_format($preco, 2, ",", ".") . "<br>" .
        "Total sem desconto: R$ " . number_format($total, 2, ",", ".") . "<br>" .
        "Desconto aplicado: $percentual<br>" .
        "Valor do desconto: R$ " . number_format($valorDesconto, 2, ",", ".") . "<br>" .
        "<strong>Valor final a pagar: R$ " . number_format($valorFinal, 2, ",", ".") . "</strong>";
}
?>


<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Posto de Combustível</h2>

    <form method="post">
        <input type="number" step="0.01" name="litros" placeholder="Litros" required>
        
        <select name="tipo" required>
            <option value="A">Álcool</option>
            <option value="G">Gasolina</option>
        </select>

        <button>Calcular</button>
    </form>

    <div class="result"><?= $resultado ?></div>
</div>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Compra do Cliente</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Compra do Cliente</h2>
    <form method="post">
        <label>Nome do Cliente:</label>
        <input type="text" name="nome" required>

        <label>Valor da Compra (R$):</label>
        <input type="number" name="valor" step="0.01" required>

        <label>Tipo de Cliente:</label>
        <select name="tipo">
            <option value="comum">Comum</option>
            <option value="VIP">VIP</option>
        </select>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $valorCompra = floatval($_POST["valor"]);
        $tipoCliente = $_POST["tipo"];

        if (strtoupper($tipoCliente) == "VIP") {
            $valorPagar = $valorCompra - ($valorCompra * 0.10);
        } else {
            $valorPagar = $valorCompra;
        }

        echo "<div class='resultado'>";
        echo "<strong>Nome do Cliente:</strong> $nome <br>";
        echo "<strong>Valor da Compra:</strong> R$ " . number_format($valorCompra, 2, ',', '.') . "<br>";
        echo "<strong>Valor a Pagar:</strong> R$ " . number_format($valorPagar, 2, ',', '.') . "<br>";
        echo "</div>";
    }
    ?>
</div>
</body>
</html>

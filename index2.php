<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela com PHP</title>
</head>
<body>

<form method="post">
    <select name="tabuada" id="tabuada" onchange="this.form.submit()">
        <option value="">Escolhe uma tabuada</option>
        <?php
        for ($i = 1; $i <= 10; $i++) {
            $selecionada = (
                isset($_POST["tabuada"]) &&
                (int) $_POST["tabuada"] === $i
            ) ? "selected" : "";

            echo "<option value='$i' $selecionada>$i</option>";
        }
        ?>
    </select>
</form>

<?php
if (isset($_POST["tabuada"]) && $_POST["tabuada"] !== "") {
    $tabuadaEscolhida = (int) $_POST["tabuada"];

    echo "<p>Tabuada do $tabuadaEscolhida</p>";
    echo "<table border='1' style='border-collapse: collapse;'>";

    for ($n = 1; $n <= 10; $n++) {
        $resultado = $tabuadaEscolhida * $n;

        echo "<tr>";
        echo "<td>$tabuadaEscolhida</td>";
        echo "<td>x</td>";
        echo "<td>$n</td>";
        echo "<td>=</td>";
        echo "<td>$resultado</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>

</body>
</html>
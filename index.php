<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="imagem.png">
</head>
<body>
    
    <section class="box">
            <h1>TABUADA DOS</h1>
            <form class="pick" action="<?= (htmlspecialchars($_SERVER['PHP_SELF'])) ?>">
                <select class="btn" name="tabuada" id="">
                    
                    <?php
                        for($i=1;$i<=10;$i++){
                        echo("<option value='$i'>$i</option>");
                        }
                    ?>
                </select>
                <input class="btn" type="submit" value="Calcular">
            </form>
    <?php
    if(isset($_GET['tabuada'])){
        $i=$_GET['tabuada'];
    }else{
        $i=7;
    }
        echo("<table class='tabela' border='1''>");
            echo("<tr>");
            for($n=1;$n<=10;$n++){
                echo("<td class='tabela-esc'>$i</td>");
                echo("<td>x</td>");
                echo("<td class='tabela-esc'>$n</td>");
                echo("<td>=</td>");
                echo("<td class='tabela-esc'>" . $n*$i ."</td>");
                echo("</tr>");
            }
        echo("</table>");
    ?>
    </section>
</body>
</html>

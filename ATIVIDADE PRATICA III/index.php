<?php

if (isset($_POST["pais"])) {
    $pais = $_POST["pais"];
    $link = "https://restcountries.com/v3.1/name/" . $pais;
    $resposta = @file_get_contents($link);
    if($resposta){
        $dados = json_decode($resposta, true);
        $capital = $dados[0]["capital"][0];
        $regiao = $dados[0]["region"];
        $populacao = $dados[0]["population"];
        $bandeira = $dados[0]["flags"]["png"];

        echo "<h3>Informações sobre: $pais </h3>";
        echo "Capital: $capital <br>";
        echo "Região: $regiao <br>";
        echo "População: $populacao <br><br>";
        echo "<img src='$bandeira' width='150'> <br><br>";
    } else {
        echo "País não encontrado!<br><br>";
    }

}
?>

<form method="POST">
    Digite o nome do país <br>
    <input type="text" name="pais">
    <button type="submit">PROCURAR</button>
</form>
<h2>Receitas cadastradas</h2>

<?php
if (file_exists("receitas.md")) {
    $texto = file_get_contents("receitas.md");

    preg_match_all(
        '/^# (.*?)\n## Ingredientes\n(.*?)\n## Modo de preparo\n(.*?)\n!\[Foto\]\((.*?)\)/ms',
        $texto,
        $receitas,
        PREG_SET_ORDER
    );

    foreach ($receitas as $receita) {
        echo "<h2>" . htmlspecialchars($receita[1]) . "</h2>";

        $foto = htmlspecialchars($receita[4]);
        echo "<img src='$foto' width='200'>";

        echo "<h3>Ingredientes</h3>";
        echo nl2br(htmlspecialchars($receita[2]));

        echo "<h3>Modo de preparo</h3>";
        echo nl2br(htmlspecialchars($receita[3]));

        echo "<hr>";
    }
} else {
    echo "Nenhuma receita cadastrada!";
}
?>

<a href="receitas.php">Cadastrar receita</a>
<form method="post" enctype="multipart/form-data">
    Nome da receita:
    <input type="text" name="nome" required><br>

    Ingredientes:<br>
    <textarea name="ingredientes" required></textarea><br>

    Modo de preparo:<br>
    <textarea name="preparo" required></textarea><br>

    Foto:
    <input type="file" name="foto" accept="image/*" required><br>

    <input type="submit" value="Salvar">
</form>

<?php
if (isset($_POST["nome"])) {
    $nome = $_POST["nome"];
    $ingredientes = $_POST["ingredientes"];
    $preparo = $_POST["preparo"];

    $tipo = mime_content_type($_FILES["foto"]["tmp_name"]);
    $extensoes = ["image/jpeg" => ".jpg", "image/png" => ".png"];

    if (isset($extensoes[$tipo])) {
        $foto = "imagens/" . uniqid() . $extensoes[$tipo];

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $foto)) {
            $arquivo = fopen("receitas.md", "a");

            fwrite($arquivo, "# $nome\n");
            fwrite($arquivo, "## Ingredientes\n$ingredientes\n");
            fwrite($arquivo, "## Modo de preparo\n$preparo\n");
            fwrite($arquivo, "![Foto]($foto)\n\n");

            fclose($arquivo);

            echo "Receita salva com sucesso!";
        } else {
            echo "Erro ao salvar a foto!";
        }
    } else {
        echo "Selecione uma foto JPG ou PNG!";
    }
}
?>
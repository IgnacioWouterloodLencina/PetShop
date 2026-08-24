<?php

include "../infra/conexção.php";

$id = $_GET["id"];
$sql = "SELECT * FROM CACHORRO WHERE id_cachorro = $id";
$resultado = mysqli_query($conexao, $sql );

$CACHORRO =mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar CACHORRO</title>
    <link rel="stylesheet" href="style/styles.css">
</head>

<body>
    <header>
        <h1>Editar</h1>
    </header>
    <main>
        <h2>Editando o CACHORRO <?php echo $CACHORRO["id_cachorro"]?>!</h2>
        <form action="atualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $CACHORRO["id_cachorro"]?>">

            <label for="nome_cachorro">Nome do CACHORRO:</label>
            <input type="text" name="nome_cachorro" value="<?php echo $CACHORRO["nome_cachorro"]?>">
            <br>

            <label for="usuario">Usuário:</label>
            <input type="number" name="usuario" value="<?php echo $CACHORRO["usuario_id"]?>">
            <br>

            <button type="submit">Atualizar</button>
        </form>

    </main>
    <footer>

    </footer>


</body>

</html>
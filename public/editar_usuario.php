<?php

include "../infra/conexção.php";

$id = $_GET["id"];
$sql = "SELECT * FROM USUARIOS WHERE id_usuario = $id";
$resultado = mysqli_query($conexao, $sql );

$USUARIO =mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario</title>
    <link rel="stylesheet" href="style/styles.css">
</head>

<body>
    <header>
        <h1>Editar</h1>
    </header>
    <main>
        <h2>Editando o usuario <?php echo $USUARIO["id_usuario"]?>!</h2>
        <form action="atualizar_usuario.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $USUARIO["id_usuario"]?>">

            <label for="nome">Nome do usuario:</label>
            <input type="text" name="nome" value="<?php echo $USUARIO["nome"]?>">
            <br>

            <label for="usuario">Usuário:</label>
            <input type="number" name="usuario" value="<?php echo $USUARIO["usuario_id"]?>">
            <br>

            <button type="submit">Atualizar</button>
        </form>

    </main>
    <footer>

    </footer>


</body>

</html>
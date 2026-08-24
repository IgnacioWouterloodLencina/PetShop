<?php

include "../infra/conexção.php";

$nome_cachorro = $_POST["nome_cachorro"];
$usuario_id = $_POST["usuario_id"];

$sql = "INSERT INTO CACHORRO (nome_cachorro,usuario_id) VALUES ('$nome_cachorro','$usuario_id')";

mysqli_query($conexao, $sql);

header("Location: ../index.php");
?>
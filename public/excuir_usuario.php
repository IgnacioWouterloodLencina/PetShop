<?php

include "../infra/conexção.php";

$id_usuario = $_GET["id_usuario"];
$sql = "DELETE FROM USUARIOS WHERE id_usuario=$id_usuario";
mysqli_query($conexao,$sql);
header("Location: ../index.php");
?>
<?php

include "../infra/conexção.php";

$id_cachorro = $_GET["id_cachorro"];
$sql = "DELETE FROM CACHORRO WHERE id_cachorro=$id_cachorro";
mysqli_query($conexao,$sql);
header("Location: ../index.php");
?>
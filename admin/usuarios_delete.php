<?php
include_once '../config/config.php';

if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id_usuario = trim($_GET["id"]);

    $sql = "DELETE FROM usuarios WHERE id_usuario = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_usuario;

        if (mysqli_stmt_execute($stmt)) {
            header("location: usuarios.php");
            exit();
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
        }
    }
    mysqli_stmt_close($stmt);
    mysqli_close($link);
} else {
    echo "Erro: ID do usuário não fornecido.";
    exit();
}
?>

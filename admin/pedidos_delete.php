<?php
include_once '../config/config.php';

if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id_pedido = trim($_GET["id"]);

    $sql = "DELETE FROM pedido_prato WHERE id_pedido = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_pedido;
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    $sql = "DELETE FROM pedidos WHERE id_pedido = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_pedido;

        if (mysqli_stmt_execute($stmt)) {
            header("location: pedidos.php");
            exit();
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
        }
    }
    mysqli_stmt_close($stmt);
    mysqli_close($link);
} else {
    echo "Erro: ID do pedido não fornecido.";
    exit();
}
?>

<?php
include_once '../config/config.php';

if (isset($_GET["id_pedido"]) && !empty(trim($_GET["id_pedido"])) && isset($_GET["id_prato"]) && !empty(trim($_GET["id_prato"]))) {
    $id_pedido = trim($_GET["id_pedido"]);
    $id_prato = trim($_GET["id_prato"]);

    $sql = "DELETE FROM pedido_prato WHERE id_pedido = ? AND id_prato = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "ii", $param_id_pedido, $param_id_prato);
        $param_id_pedido = $id_pedido;
        $param_id_prato = $id_prato;

        if (mysqli_stmt_execute($stmt)) {
            header("location: pedido_prato.php");
            exit();
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
        }
    }
    mysqli_stmt_close($stmt);
    mysqli_close($link);
} else {
    echo "Erro: IDs de pedido ou prato não fornecidos.";
    exit();
}
?>

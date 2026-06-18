<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$id_pedido = $id_prato = $quantidade = '';
$quantidade_err = '';

// Fetch pedidos and pratos for dropdowns
$pedidos_result = mysqli_query($link, "SELECT id_pedido FROM pedidos");
$pratos_result = mysqli_query($link, "SELECT id_prato, nome FROM pratos");

if (isset($_GET["id_pedido"]) && !empty(trim($_GET["id_pedido"])) && isset($_GET["id_prato"]) && !empty(trim($_GET["id_prato"]))) {
    $id_pedido = trim($_GET["id_pedido"]);
    $id_prato = trim($_GET["id_prato"]);

    $sql = "SELECT * FROM pedido_prato WHERE id_pedido = ? AND id_prato = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "ii", $param_id_pedido, $param_id_prato);
        $param_id_pedido = $id_pedido;
        $param_id_prato = $id_prato;

        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $quantidade = $row["quantidade"];
            } else {
                echo "Erro: Item de pedido não encontrado.";
                exit();
            }
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
            exit();
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "Erro: IDs de pedido ou prato não fornecidos.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pedido = $_POST["id_pedido"];
    $id_prato = $_POST["id_prato"];

    // Validate quantidade
    if (empty(trim($_POST["quantidade"]))) {
        $quantidade_err = "Por favor, insira a quantidade.";
    } elseif (!is_numeric($_POST["quantidade"])) {
        $quantidade_err = "Por favor, insira um valor numérico válido para a quantidade.";
    } else {
        $quantidade = trim($_POST["quantidade"]);
    }

    // Check input errors before updating in database
    if (empty($quantidade_err)) {
        $sql = "UPDATE pedido_prato SET quantidade = ? WHERE id_pedido = ? AND id_prato = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "iii", $param_quantidade, $param_id_pedido, $param_id_prato);

            $param_quantidade = $quantidade;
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
    }
    mysqli_close($link);
}
?>

<h2>Editar Item do Pedido</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <input type="hidden" name="id_pedido" value="<?php echo $id_pedido; ?>">
    <input type="hidden" name="id_prato" value="<?php echo $id_prato; ?>">
    <div class="form-group">
        <label>Pedido</label>
        <select name="id_pedido_display" class="form-control" disabled>
            <?php mysqli_data_seek($pedidos_result, 0); // Reset pointer for dropdown ?>
            <?php while($row = mysqli_fetch_assoc($pedidos_result)) { ?>
                <option value="<?php echo $row["id_pedido"]; ?>" <?php echo ($id_pedido == $row["id_pedido"]) ? 'selected' : ''; ?>><?php echo $row["id_pedido"]; ?></option>
            <?php } ?>
        </select>
        <small class="form-text text-muted">O ID do pedido não pode ser alterado.</small>
    </div>
    <div class="form-group">
        <label>Prato</label>
        <select name="id_prato_display" class="form-control" disabled>
            <?php mysqli_data_seek($pratos_result, 0); // Reset pointer for dropdown ?>
            <?php while($row = mysqli_fetch_assoc($pratos_result)) { ?>
                <option value="<?php echo $row["id_prato"]; ?>" <?php echo ($id_prato == $row["id_prato"]) ? 'selected' : ''; ?>><?php echo $row["nome"]; ?></option>
            <?php } ?>
        </select>
        <small class="form-text text-muted">O ID do prato não pode ser alterado.</small>
    </div>
    <div class="form-group">
        <label>Quantidade</label>
        <input type="text" name="quantidade" class="form-control <?php echo (!empty($quantidade_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $quantidade; ?>">
        <span class="invalid-feedback"><?php echo $quantidade_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar Alterações">
    <a href="pedido_prato.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

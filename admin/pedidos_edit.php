<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$id_pedido = $id_cliente = $id_mesa = $id_garcom = $status = $data_pedido = '';
$id_cliente_err = $id_mesa_err = $id_garcom_err = $status_err = $data_pedido_err = '';

// Fetch clients, mesas, and garcons for dropdowns
$clientes_result = mysqli_query($link, "SELECT id_cliente, nome FROM clientes");
$mesas_result = mysqli_query($link, "SELECT id_mesa, numero FROM mesas");
$garcons_result = mysqli_query($link, "SELECT id_garcom, nome FROM garcons");

if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id_pedido = trim($_GET["id"]);

    $sql = "SELECT * FROM pedidos WHERE id_pedido = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_pedido;

        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $id_cliente = $row["id_cliente"];
                $id_mesa = $row["id_mesa"];
                $id_garcom = $row["id_garcom"];
                $status = $row["status"];
                $data_pedido = $row["data_pedido"];
            } else {
                echo "Erro: Pedido não encontrado.";
                exit();
            }
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
            exit();
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "Erro: ID do pedido não fornecido.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pedido = $_POST["id_pedido"];

    // Validate id_cliente
    if (empty(trim($_POST["id_cliente"]))) {
        $id_cliente_err = "Por favor, selecione um cliente.";
    } else {
        $id_cliente = trim($_POST["id_cliente"]);
    }

    // Validate id_mesa
    if (empty(trim($_POST["id_mesa"]))) {
        $id_mesa_err = "Por favor, selecione uma mesa.";
    } else {
        $id_mesa = trim($_POST["id_mesa"]);
    }

    // Validate id_garcom
    if (empty(trim($_POST["id_garcom"]))) {
        $id_garcom_err = "Por favor, selecione um garçom.";
    } else {
        $id_garcom = trim($_POST["id_garcom"]);
    }

    // Validate status
    if (empty(trim($_POST["status"]))) {
        $status_err = "Por favor, insira o status do pedido.";
    } else {
        $status = trim($_POST["status"]);
    }

    // Validate data_pedido
    if (empty(trim($_POST["data_pedido"]))) {
        $data_pedido_err = "Por favor, insira a data do pedido.";
    } else {
        $data_pedido = trim($_POST["data_pedido"]);
    }

    // Check input errors before updating in database
    if (empty($id_cliente_err) && empty($id_mesa_err) && empty($id_garcom_err) && empty($status_err) && empty($data_pedido_err)) {
        $sql = "UPDATE pedidos SET id_cliente = ?, id_mesa = ?, id_garcom = ?, status = ?, data_pedido = ? WHERE id_pedido = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "iiissi", $param_id_cliente, $param_id_mesa, $param_id_garcom, $param_status, $param_data_pedido, $param_id_pedido);

            $param_id_cliente = $id_cliente;
            $param_id_mesa = $id_mesa;
            $param_id_garcom = $id_garcom;
            $param_status = $status;
            $param_data_pedido = $data_pedido;
            $param_id_pedido = $id_pedido;

            if (mysqli_stmt_execute($stmt)) {
                header("location: pedidos.php");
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

<h2>Editar Pedido</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <input type="hidden" name="id_pedido" value="<?php echo $id_pedido; ?>">
    <div class="form-group">
        <label>Cliente</label>
        <select name="id_cliente" class="form-control <?php echo (!empty($id_cliente_err)) ? 'is-invalid' : ''; ?>">
            <option value="">Selecione um cliente</option>
            <?php mysqli_data_seek($clientes_result, 0); // Reset pointer for dropdown ?>
            <?php while($row = mysqli_fetch_assoc($clientes_result)) { ?>
                <option value="<?php echo $row['id_cliente']; ?>" <?php echo ($id_cliente == $row['id_cliente']) ? 'selected' : ''; ?>><?php echo $row['nome']; ?></option>
            <?php } ?>
        </select>
        <span class="invalid-feedback"><?php echo $id_cliente_err; ?></span>
    </div>
    <div class="form-group">
        <label>Mesa</label>
        <select name="id_mesa" class="form-control <?php echo (!empty($id_mesa_err)) ? 'is-invalid' : ''; ?>">
            <option value="">Selecione uma mesa</option>
            <?php mysqli_data_seek($mesas_result, 0); // Reset pointer for dropdown ?>
            <?php while($row = mysqli_fetch_assoc($mesas_result)) { ?>
                <option value="<?php echo $row['id_mesa']; ?>" <?php echo ($id_mesa == $row['id_mesa']) ? 'selected' : ''; ?>><?php echo $row['numero']; ?></option>
            <?php } ?>
        </select>
        <span class="invalid-feedback"><?php echo $id_mesa_err; ?></span>
    </div>
    <div class="form-group">
        <label>Garçom</label>
        <select name="id_garcom" class="form-control <?php echo (!empty($id_garcom_err)) ? 'is-invalid' : ''; ?>">
            <option value="">Selecione um garçom</option>
            <?php mysqli_data_seek($garcons_result, 0); // Reset pointer for dropdown ?>
            <?php while($row = mysqli_fetch_assoc($garcons_result)) { ?>
                <option value="<?php echo $row['id_garcom']; ?>" <?php echo ($id_garcom == $row['id_garcom']) ? 'selected' : ''; ?>><?php echo $row['nome']; ?></option>
            <?php } ?>
        </select>
        <span class="invalid-feedback"><?php echo $id_garcom_err; ?></span>
    </div>
    <div class="form-group">
        <label>Status</label>
        <input type="text" name="status" class="form-control <?php echo (!empty($status_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $status; ?>">
        <span class="invalid-feedback"><?php echo $status_err; ?></span>
    </div>
    <div class="form-group">
        <label>Data do Pedido</label>
        <input type="date" name="data_pedido" class="form-control <?php echo (!empty($data_pedido_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $data_pedido; ?>">
        <span class="invalid-feedback"><?php echo $data_pedido_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar Alterações">
    <a href="pedidos.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

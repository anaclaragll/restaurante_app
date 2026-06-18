<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$id_prato = $quantidade = '';
$quantidade_err = '';

// Fetch pratos for dropdown
$pratos_result = mysqli_query($link, "SELECT id_prato, nome FROM pratos");

if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id_prato = trim($_GET["id"]);

    $sql = "SELECT * FROM estoque WHERE id_prato = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_prato;

        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $quantidade = $row["quantidade"];
            } else {
                echo "Erro: Item de estoque não encontrado.";
                exit();
            }
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
            exit();
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "Erro: ID do prato não fornecido para edição de estoque.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
        $sql = "UPDATE estoque SET quantidade = ? WHERE id_prato = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ii", $param_quantidade, $param_id_prato);

            $param_quantidade = $quantidade;
            $param_id_prato = $id_prato;

            if (mysqli_stmt_execute($stmt)) {
                header("location: estoque.php");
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

<h2>Editar Item do Estoque</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <input type="hidden" name="id_prato" value="<?php echo $id_prato; ?>">
    <div class="form-group">
        <label>Prato</label>
        <select name="id_prato" class="form-control" disabled>
            <?php mysqli_data_seek($pratos_result, 0); // Reset pointer for dropdown ?>
            <?php while($row = mysqli_fetch_assoc($pratos_result)) { ?>
                <option value="<?php echo $row['id_prato']; ?>" <?php echo ($id_prato == $row['id_prato']) ? 'selected' : ''; ?>><?php echo $row['nome']; ?></option>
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
    <a href="estoque.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

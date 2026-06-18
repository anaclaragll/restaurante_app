<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$id_prato = $quantidade = '';
$id_prato_err = $quantidade_err = '';

// Fetch pratos for dropdown
$pratos_result = mysqli_query($link, "SELECT id_prato, nome FROM pratos");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate id_prato
    if (empty(trim($_POST["id_prato"]))) {
        $id_prato_err = "Por favor, selecione um prato.";
    } else {
        $id_prato = trim($_POST["id_prato"]);
    }

    // Validate quantidade
    if (empty(trim($_POST["quantidade"]))) {
        $quantidade_err = "Por favor, insira a quantidade.";
    } elseif (!is_numeric($_POST["quantidade"])) {
        $quantidade_err = "Por favor, insira um valor numérico válido para a quantidade.";
    } else {
        $quantidade = trim($_POST["quantidade"]);
    }

    // Check input errors before inserting in database
    if (empty($id_prato_err) && empty($quantidade_err)) {
        $sql = "INSERT INTO estoque (id_prato, quantidade) VALUES (?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ii", $param_id_prato, $param_quantidade);

            $param_id_prato = $id_prato;
            $param_quantidade = $quantidade;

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

<h2>Adicionar Item ao Estoque</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="form-group">
        <label>Prato</label>
        <select name="id_prato" class="form-control <?php echo (!empty($id_prato_err)) ? 'is-invalid' : ''; ?>">
            <option value="">Selecione um prato</option>
            <?php while($row = mysqli_fetch_assoc($pratos_result)) { ?>
                <option value="<?php echo $row['id_prato']; ?>" <?php echo ($id_prato == $row['id_prato']) ? 'selected' : ''; ?>><?php echo $row['nome']; ?></option>
            <?php } ?>
        </select>
        <span class="invalid-feedback"><?php echo $id_prato_err; ?></span>
    </div>
    <div class="form-group">
        <label>Quantidade</label>
        <input type="text" name="quantidade" class="form-control <?php echo (!empty($quantidade_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $quantidade; ?>">
        <span class="invalid-feedback"><?php echo $quantidade_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar">
    <a href="estoque.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

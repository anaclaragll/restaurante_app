<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$numero = $capacidade = '';
$numero_err = $capacidade_err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Valida numero
    if (empty(trim($_POST["numero"]))) {
        $numero_err = "Por favor, insira o número da mesa.";
    } elseif (!is_numeric($_POST["numero"])) {
        $numero_err = "Por favor, insira um número válido para a mesa.";
    } else {
        $numero = trim($_POST["numero"]);
    }

    // Valida capacidade
    if (empty(trim($_POST["capacidade"]))) {
        $capacidade_err = "Por favor, insira a capacidade da mesa.";
    } elseif (!is_numeric($_POST["capacidade"])) {
        $capacidade_err = "Por favor, insira um número válido para a capacidade.";
    } else {
        $capacidade = trim($_POST["capacidade"]);
    }

    // Verifica erros de entrada antes de inserir no banco de dados
    if (empty($numero_err) && empty($capacidade_err)) {
        $sql = "INSERT INTO mesas (numero, capacidade) VALUES (?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ii", $param_numero, $param_capacidade);

            $param_numero = $numero;
            $param_capacidade = $capacidade;

            if (mysqli_stmt_execute($stmt)) {
                header("location: mesas.php");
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

<h2>Adicionar Nova Mesa</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="form-group">
        <label>Número</label>
        <input type="text" name="numero" class="form-control <?php echo (!empty($numero_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $numero; ?>">
        <span class="invalid-feedback"><?php echo $numero_err; ?></span>
    </div>
    <div class="form-group">
        <label>Capacidade</label>
        <input type="text" name="capacidade" class="form-control <?php echo (!empty($capacidade_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $capacidade; ?>">
        <span class="invalid-feedback"><?php echo $capacidade_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar">
    <a href="mesas.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

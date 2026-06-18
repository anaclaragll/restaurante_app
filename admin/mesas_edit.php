<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$id_mesa = $numero = $capacidade = '';
$numero_err = $capacidade_err = '';

if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id_mesa = trim($_GET["id"]);

    $sql = "SELECT * FROM mesas WHERE id_mesa = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_mesa;

        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $numero = $row["numero"];
                $capacidade = $row["capacidade"];
            } else {
                echo "Erro: Mesa não encontrada.";
                exit();
            }
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
            exit();
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "Erro: ID da mesa não fornecido.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_mesa = $_POST["id_mesa"];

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

    // Verifica erros de entrada antes de atualizar no banco de dados
    if (empty($numero_err) && empty($capacidade_err)) {
        $sql = "UPDATE mesas SET numero = ?, capacidade = ? WHERE id_mesa = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "iii", $param_numero, $param_capacidade, $param_id_mesa);

            $param_numero = $numero;
            $param_capacidade = $capacidade;
            $param_id_mesa = $id_mesa;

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

<h2>Editar Mesa</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <input type="hidden" name="id_mesa" value="<?php echo $id_mesa; ?>">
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
    <input type="submit" class="btn btn-primary" value="Salvar Alterações">
    <a href="mesas.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

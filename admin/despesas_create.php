<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$descricao = $valor = $categoria = $data = '';
$descricao_err = $valor_err = $categoria_err = $data_err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Valida descrição
    if (empty(trim($_POST["descricao"]))) {
        $descricao_err = "Por favor, insira a descrição da despesa.";
    } else {
        $descricao = trim($_POST["descricao"]);
    }

    // Valida valor
    if (empty(trim($_POST["valor"]))) {
        $valor_err = "Por favor, insira o valor da despesa.";
    } elseif (!is_numeric($_POST["valor"])) {
        $valor_err = "Por favor, insira um valor numérico válido.";
    } else {
        $valor = trim($_POST["valor"]);
    }

    // Valida categoria
    if (empty(trim($_POST["categoria"]))) {
        $categoria_err = "Por favor, insira a categoria da despesa.";
    } else {
        $categoria = trim($_POST["categoria"]);
    }

    // Valida data
    if (empty(trim($_POST["data"]))) {
        $data_err = "Por favor, insira a data da despesa.";
    } else {
        $data = trim($_POST["data"]);
    }

    // Verifica erros de entrada antes de inserir no banco de dados
    if (empty($descricao_err) && empty($valor_err) && empty($categoria_err) && empty($data_err)) {
        $sql = "INSERT INTO despesas (descricao, valor, categoria, data) VALUES (?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sdss", $param_descricao, $param_valor, $param_categoria, $param_data);

            $param_descricao = $descricao;
            $param_valor = $valor;
            $param_categoria = $categoria;
            $param_data = $data;

            if (mysqli_stmt_execute($stmt)) {
                header("location: despesas.php");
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

<h2>Adicionar Nova Despesa</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="form-group">
        <label>Descrição</label>
        <input type="text" name="descricao" class="form-control <?php echo (!empty($descricao_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $descricao; ?>">
        <span class="invalid-feedback"><?php echo $descricao_err; ?></span>
    </div>
    <div class="form-group">
        <label>Valor</label>
        <input type="text" name="valor" class="form-control <?php echo (!empty($valor_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $valor; ?>">
        <span class="invalid-feedback"><?php echo $valor_err; ?></span>
    </div>
    <div class="form-group">
        <label>Categoria</label>
        <input type="text" name="categoria" class="form-control <?php echo (!empty($categoria_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $categoria; ?>">
        <span class="invalid-feedback"><?php echo $categoria_err; ?></span>
    </div>
    <div class="form-group">
        <label>Data</label>
        <input type="date" name="data" class="form-control <?php echo (!empty($data_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $data; ?>">
        <span class="invalid-feedback"><?php echo $data_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar">
    <a href="despesas.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

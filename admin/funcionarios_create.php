<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$nome = $cargo = $salario = '';
$nome_err = $cargo_err = $salario_err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Valida nome
    if (empty(trim($_POST["nome"]))) {
        $nome_err = "Por favor, insira o nome do funcionário.";
    } else {
        $nome = trim($_POST["nome"]);
    }

    // Valida cargo
    if (empty(trim($_POST["cargo"]))) {
        $cargo_err = "Por favor, insira o cargo do funcionário.";
    } else {
        $cargo = trim($_POST["cargo"]);
    }

    // Valida salario
    if (empty(trim($_POST["salario"]))) {
        $salario_err = "Por favor, insira o salário do funcionário.";
    } elseif (!is_numeric($_POST["salario"])) {
        $salario_err = "Por favor, insira um valor numérico válido para o salário.";
    } else {
        $salario = trim($_POST["salario"]);
    }

    // Verifica erros de entrada antes de inserir no banco de dados
    if (empty($nome_err) && empty($cargo_err) && empty($salario_err)) {
        $sql = "INSERT INTO funcionarios (nome, cargo, salario) VALUES (?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssd", $param_nome, $param_cargo, $param_salario);

            $param_nome = $nome;
            $param_cargo = $cargo;
            $param_salario = $salario;

            if (mysqli_stmt_execute($stmt)) {
                header("location: funcionarios.php");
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

<h2>Adicionar Novo Funcionário</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="form-group">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control <?php echo (!empty($nome_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nome; ?>">
        <span class="invalid-feedback"><?php echo $nome_err; ?></span>
    </div>
    <div class="form-group">
        <label>Cargo</label>
        <input type="text" name="cargo" class="form-control <?php echo (!empty($cargo_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $cargo; ?>">
        <span class="invalid-feedback"><?php echo $cargo_err; ?></span>
    </div>
    <div class="form-group">
        <label>Salário</label>
        <input type="text" name="salario" class="form-control <?php echo (!empty($salario_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $salario; ?>">
        <span class="invalid-feedback"><?php echo $salario_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar">
    <a href="funcionarios.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

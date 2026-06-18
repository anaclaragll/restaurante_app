<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$id = $nome = $cargo = $salario = '';
$nome_err = $cargo_err = $salario_err = '';

if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id = trim($_GET["id"]);

    $sql = "SELECT * FROM funcionarios WHERE id = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id;

        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $nome = $row["nome"];
                $cargo = $row["cargo"];
                $salario = $row["salario"];
            } else {
                echo "Erro: Funcionário não encontrado.";
                exit();
            }
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
            exit();
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "Erro: ID do funcionário não fornecido.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];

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

    // Verifica erros de entrada antes de atualizar no banco de dados
    if (empty($nome_err) && empty($cargo_err) && empty($salario_err)) {
        $sql = "UPDATE funcionarios SET nome = ?, cargo = ?, salario = ? WHERE id = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssdi", $param_nome, $param_cargo, $param_salario, $param_id);

            $param_nome = $nome;
            $param_cargo = $cargo;
            $param_salario = $salario;
            $param_id = $id;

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

<h2>Editar Funcionário</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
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
    <input type="submit" class="btn btn-primary" value="Salvar Alterações">
    <a href="funcionarios.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

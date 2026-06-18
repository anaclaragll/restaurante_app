<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$nome = $preco = '';
$nome_err = $preco_err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate nome
    if (empty(trim($_POST["nome"]))) {
        $nome_err = "Por favor, insira o nome do prato.";
    } else {
        $nome = trim($_POST["nome"]);
    }

    // Validate preco
    if (empty(trim($_POST["preco"]))) {
        $preco_err = "Por favor, insira o preço do prato.";
    } elseif (!is_numeric($_POST["preco"])) {
        $preco_err = "Por favor, insira um valor numérico válido para o preço.";
    } else {
        $preco = trim($_POST["preco"]);
    }

    // Check input errors before inserting in database
    if (empty($nome_err) && empty($preco_err)) {
        $sql = "INSERT INTO pratos (nome, preco) VALUES (?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sd", $param_nome, $param_preco);

            $param_nome = $nome;
            $param_preco = $preco;

            if (mysqli_stmt_execute($stmt)) {
                header("location: pratos.php");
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

<h2>Adicionar Novo Prato</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="form-group">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control <?php echo (!empty($nome_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nome; ?>">
        <span class="invalid-feedback"><?php echo $nome_err; ?></span>
    </div>
    <div class="form-group">
        <label>Preço</label>
        <input type="text" name="preco" class="form-control <?php echo (!empty($preco_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $preco; ?>">
        <span class="invalid-feedback"><?php echo $preco_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar">
    <a href="pratos.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

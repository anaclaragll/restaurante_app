<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$nome = $telefone = '';
$nome_err = $telefone_err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Valida nome
    if (empty(trim($_POST["nome"]))) {
        $nome_err = "Por favor, insira o nome do cliente.";
    } else {
        $nome = trim($_POST["nome"]);
    }

    // Valida telefone
    if (empty(trim($_POST["telefone"]))) {
        $telefone_err = "Por favor, insira o telefone do cliente.";
    } else {
        $telefone = trim($_POST["telefone"]);
    }

    // Verifica erros de entrada antes de inserir no banco de dados
    if (empty($nome_err) && empty($telefone_err)) {
        $sql = "INSERT INTO clientes (nome, telefone) VALUES (?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $param_nome, $param_telefone);

            $param_nome = $nome;
            $param_telefone = $telefone;

            if (mysqli_stmt_execute($stmt)) {
                header("location: clientes.php");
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

<h2>Adicionar Novo Cliente</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="form-group">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control <?php echo (!empty($nome_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nome; ?>">
        <span class="invalid-feedback"><?php echo $nome_err; ?></span>
    </div>
    <div class="form-group">
        <label>Telefone</label>
        <input type="text" name="telefone" class="form-control <?php echo (!empty($telefone_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $telefone; ?>">
        <span class="invalid-feedback"><?php echo $telefone_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar">
    <a href="clientes.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

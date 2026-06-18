<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$nome = '';
$nome_err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Valida nome
    if (empty(trim($_POST["nome"]))) {
        $nome_err = "Por favor, insira o nome do garçom.";
    } else {
        $nome = trim($_POST["nome"]);
    }

    // Verifica erros de entrada antes de inserir no banco de dados
    if (empty($nome_err)) {
        $sql = "INSERT INTO garcons (nome) VALUES (?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_nome);

            $param_nome = $nome;

            if (mysqli_stmt_execute($stmt)) {
                header("location: garcons.php");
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

<h2>Adicionar Novo Garçom</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="form-group">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control <?php echo (!empty($nome_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nome; ?>">
        <span class="invalid-feedback"><?php echo $nome_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar">
    <a href="garcons.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

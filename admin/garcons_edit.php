<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$id_garcom = $nome = '';
$nome_err = '';

if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id_garcom = trim($_GET["id"]);

    $sql = "SELECT * FROM garcons WHERE id_garcom = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_garcom;

        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $nome = $row["nome"];
            } else {
                echo "Erro: Garçom não encontrado.";
                exit();
            }
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
            exit();
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "Erro: ID do garçom não fornecido.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_garcom = $_POST["id_garcom"];

    // Valida nome
    if (empty(trim($_POST["nome"]))) {
        $nome_err = "Por favor, insira o nome do garçom.";
    } else {
        $nome = trim($_POST["nome"]);
    }

    // Verifica erros de entrada antes de atualizar no banco de dados
    if (empty($nome_err)) {
        $sql = "UPDATE garcons SET nome = ? WHERE id_garcom = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "si", $param_nome, $param_id_garcom);

            $param_nome = $nome;
            $param_id_garcom = $id_garcom;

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

<h2>Editar Garçom</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <input type="hidden" name="id_garcom" value="<?php echo $id_garcom; ?>">
    <div class="form-group">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control <?php echo (!empty($nome_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nome; ?>">
        <span class="invalid-feedback"><?php echo $nome_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar Alterações">
    <a href="garcons.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

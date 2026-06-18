<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$id_cliente = $nome = $telefone = '';
$nome_err = $telefone_err = '';

if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id_cliente = trim($_GET["id"]);

    $sql = "SELECT * FROM clientes WHERE id_cliente = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_cliente;

        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $nome = $row["nome"];
                $telefone = $row["telefone"];
            } else {
                echo "Erro: Cliente não encontrado.";
                exit();
            }
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
            exit();
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "Erro: ID do cliente não fornecido.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cliente = $_POST["id_cliente"];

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

    // Verifica erros de entrada antes de atualizar no banco de dados
    if (empty($nome_err) && empty($telefone_err)) {
        $sql = "UPDATE clientes SET nome = ?, telefone = ? WHERE id_cliente = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssi", $param_nome, $param_telefone, $param_id_cliente);

            $param_nome = $nome;
            $param_telefone = $telefone;
            $param_id_cliente = $id_cliente;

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

<h2>Editar Cliente</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <input type="hidden" name="id_cliente" value="<?php echo $id_cliente; ?>">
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
    <input type="submit" class="btn btn-primary" value="Salvar Alterações">
    <a href="clientes.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

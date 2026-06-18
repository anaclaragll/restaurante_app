<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$id_usuario = $nome = $usuario = $senha = $tipo = '';
$nome_err = $usuario_err = $senha_err = $tipo_err = '';

if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id_usuario = trim($_GET["id"]);

    $sql = "SELECT * FROM usuarios WHERE id_usuario = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $id_usuario;

        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $nome = $row["nome"];
                $usuario = $row["usuario"];
                $tipo = $row["tipo"];
            } else {
                echo "Erro: Usuário não encontrado.";
                exit();
            }
        } else {
            echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
            exit();
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "Erro: ID do usuário não fornecido.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_POST["id_usuario"];

    // Validate nome
    if (empty(trim($_POST["nome"]))) {
        $nome_err = "Por favor, insira o nome do usuário.";
    } else {
        $nome = trim($_POST["nome"]);
    }

    // Validate usuario
    if (empty(trim($_POST["usuario"]))) {
        $usuario_err = "Por favor, insira o nome de usuário.";
    } else {
        $usuario = trim($_POST["usuario"]);
    }

    // Validate senha (optional for edit, only update if provided)
    if (!empty(trim($_POST["senha"]))) {
        $senha = trim($_POST["senha"]);
    }

    // Validate tipo
    if (empty(trim($_POST["tipo"]))) {
        $tipo_err = "Por favor, selecione o tipo de usuário.";
    } else {
        $tipo = trim($_POST["tipo"]);
    }

    // Check input errors before updating in database
    if (empty($nome_err) && empty($usuario_err) && empty($tipo_err)) {
        $sql = "UPDATE usuarios SET nome = ?, usuario = ?, tipo = ?";
        if (!empty($senha)) {
            $sql .= ", senha = ?"; // Add password update if provided
        }
        $sql .= " WHERE id_usuario = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            if (!empty($senha)) {
                mysqli_stmt_bind_param($stmt, "ssssi", $param_nome, $param_usuario, $param_tipo, $param_senha, $param_id_usuario);
                $param_senha = $senha; // In a real application, hash the password
            } else {
                mysqli_stmt_bind_param($stmt, "sssi", $param_nome, $param_usuario, $param_tipo, $param_id_usuario);
            }

            $param_nome = $nome;
            $param_usuario = $usuario;
            $param_tipo = $tipo;
            $param_id_usuario = $id_usuario;

            if (mysqli_stmt_execute($stmt)) {
                header("location: usuarios.php");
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

<h2>Editar Usuário</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <input type="hidden" name="id_usuario" value="<?php echo $id_usuario; ?>">
    <div class="form-group">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control <?php echo (!empty($nome_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nome; ?>">
        <span class="invalid-feedback"><?php echo $nome_err; ?></span>
    </div>
    <div class="form-group">
        <label>Usuário</label>
        <input type="text" name="usuario" class="form-control <?php echo (!empty($usuario_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $usuario; ?>">
        <span class="invalid-feedback"><?php echo $usuario_err; ?></span>
    </div>
    <div class="form-group">
        <label>Senha (deixe em branco para não alterar)</label>
        <input type="password" name="senha" class="form-control <?php echo (!empty($senha_err)) ? 'is-invalid' : ''; ?>">
        <span class="invalid-feedback"><?php echo $senha_err; ?></span>
    </div>
    <div class="form-group">
        <label>Tipo</label>
        <select name="tipo" class="form-control <?php echo (!empty($tipo_err)) ? 'is-invalid' : ''; ?>">
            <option value="">Selecione...</option>
            <option value="admin" <?php echo ($tipo == 'admin') ? 'selected' : ''; ?>>Admin</option>
            <option value="garcom" <?php echo ($tipo == 'garcom') ? 'selected' : ''; ?>>Garçom</option>
        </select>
        <span class="invalid-feedback"><?php echo $tipo_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Salvar Alterações">
    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

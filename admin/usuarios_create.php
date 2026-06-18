<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$nome = $usuario = $senha = $tipo = '';
$nome_err = $usuario_err = $senha_err = $tipo_err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

    // Validate senha
    if (empty(trim($_POST["senha"]))) {
        $senha_err = "Por favor, insira a senha.";
    } else {
        $senha = trim($_POST["senha"]);
    }

    // Validate tipo
    if (empty(trim($_POST["tipo"]))) {
        $tipo_err = "Por favor, selecione o tipo de usuário.";
    } else {
        $tipo = trim($_POST["tipo"]);
    }

    // Check input errors before inserting in database
    if (empty($nome_err) && empty($usuario_err) && empty($senha_err) && empty($tipo_err)) {
        $sql = "INSERT INTO usuarios (nome, usuario, senha, tipo) VALUES (?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssss", $param_nome, $param_usuario, $param_senha, $param_tipo);

            $param_nome = $nome;
            $param_usuario = $usuario;
            $param_senha = $senha; // In a real application, hash the password
            $param_tipo = $tipo;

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

<h2>Adicionar Novo Usuário</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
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
        <label>Senha</label>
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
    <input type="submit" class="btn btn-primary" value="Salvar">
    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include_once '../includes/footer.php';
?>

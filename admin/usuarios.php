<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$sql = "SELECT * FROM usuarios";
$result = mysqli_query($link, $sql);
?>

<h2>Gerenciar Usuários</h2>
<a href="usuarios_create.php" class="btn btn-primary mb-3">Adicionar Novo Usuário</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Usuário</th>
            <th>Tipo</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_usuario'] . "</td>";
                echo "<td>" . $row['nome'] . "</td>";
                echo "<td>" . $row['usuario'] . "</td>";
                echo "<td>" . $row['tipo'] . "</td>";
                echo "<td>";
                echo "<a href=\"usuarios_edit.php?id=" . $row['id_usuario'] . "\" class=\"btn btn-warning btn-sm mr-2\">Editar</a>";
                echo "<a href=\"usuarios_delete.php?id=" . $row['id_usuario'] . "\" class=\"btn btn-danger btn-sm\">Excluir</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan=\"5\">Nenhum usuário encontrado.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
mysqli_close($link);
include_once '../includes/footer.php';
?>

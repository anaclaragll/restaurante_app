<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$sql = "SELECT * FROM clientes";
$result = mysqli_query($link, $sql);
?>

<h2>Gerenciar Clientes</h2>
<a href="clientes_create.php" class="btn btn-primary mb-3">Adicionar Novo Cliente</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_cliente'] . "</td>";
                echo "<td>" . $row['nome'] . "</td>";
                echo "<td>" . $row['telefone'] . "</td>";
                echo "<td>";
                echo "<a href=\"clientes_edit.php?id=" . $row['id_cliente'] . "\" class=\"btn btn-warning btn-sm mr-2\">Editar</a>";
                echo "<a href=\"clientes_delete.php?id=" . $row['id_cliente'] . "\" class=\"btn btn-danger btn-sm\">Excluir</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan=\"4\">Nenhum cliente encontrado.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
mysqli_close($link);
include_once '../includes/footer.php';
?>

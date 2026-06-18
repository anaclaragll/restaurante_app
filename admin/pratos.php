<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$sql = "SELECT * FROM pratos";
$result = mysqli_query($link, $sql);
?>

<h2>Gerenciar Pratos</h2>
<a href="pratos_create.php" class="btn btn-primary mb-3">Adicionar Novo Prato</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_prato'] . "</td>";
                echo "<td>" . $row['nome'] . "</td>";
                echo "<td>" . $row['preco'] . "</td>";
                echo "<td>";
                echo "<a href=\"pratos_edit.php?id=" . $row['id_prato'] . "\" class=\"btn btn-warning btn-sm mr-2\">Editar</a>";
                echo "<a href=\"pratos_delete.php?id=" . $row['id_prato'] . "\" class=\"btn btn-danger btn-sm\">Excluir</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan=\"4\">Nenhum prato encontrado.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
mysqli_close($link);
include_once '../includes/footer.php';
?>

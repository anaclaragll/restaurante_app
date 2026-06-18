<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$sql = "SELECT * FROM garcons";
$result = mysqli_query($link, $sql);
?>

<h2>Gerenciar Garçons</h2>
<a href="garcons_create.php" class="btn btn-primary mb-3">Adicionar Novo Garçom</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_garcom'] . "</td>";
                echo "<td>" . $row['nome'] . "</td>";
                echo "<td>";
                echo "<a href=\"garcons_edit.php?id=" . $row['id_garcom'] . "\" class=\"btn btn-warning btn-sm mr-2\">Editar</a>";
                echo "<a href=\"garcons_delete.php?id=" . $row['id_garcom'] . "\" class=\"btn btn-danger btn-sm\">Excluir</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan=\"3\">Nenhum garçom encontrado.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
mysqli_close($link);
include_once '../includes/footer.php';
?>

<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$sql = "SELECT * FROM mesas";
$result = mysqli_query($link, $sql);
?>

<h2>Gerenciar Mesas</h2>
<a href="mesas_create.php" class="btn btn-primary mb-3">Adicionar Nova Mesa</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Número</th>
            <th>Capacidade</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_mesa'] . "</td>";
                echo "<td>" . $row['numero'] . "</td>";
                echo "<td>" . $row['capacidade'] . "</td>";
                echo "<td>";
                echo "<a href=\"mesas_edit.php?id=" . $row['id_mesa'] . "\" class=\"btn btn-warning btn-sm mr-2\">Editar</a>";
                echo "<a href=\"mesas_delete.php?id=" . $row['id_mesa'] . "\" class=\"btn btn-danger btn-sm\">Excluir</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan=\"4\">Nenhuma mesa encontrada.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
mysqli_close($link);
include_once '../includes/footer.php';
?>

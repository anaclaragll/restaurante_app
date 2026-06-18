<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$sql = "SELECT * FROM despesas";
$result = mysqli_query($link, $sql);
?>

<h2>Gerenciar Despesas</h2>
<a href="despesas_create.php" class="btn btn-primary mb-3">Adicionar Nova Despesa</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Descrição</th>
            <th>Valor</th>
            <th>Categoria</th>
            <th>Data</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['descricao'] . "</td>";
                echo "<td>" . $row['valor'] . "</td>";
                echo "<td>" . $row['categoria'] . "</td>";
                echo "<td>" . $row['data'] . "</td>";
                echo "<td>";
                echo "<a href=\"despesas_edit.php?id=" . $row['id'] . "\" class=\"btn btn-warning btn-sm mr-2\">Editar</a>";
                echo "<a href=\"despesas_delete.php?id=" . $row['id'] . "\" class=\"btn btn-danger btn-sm\">Excluir</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan=\"6\">Nenhuma despesa encontrada.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
mysqli_close($link);
include_once '../includes/footer.php';
?>

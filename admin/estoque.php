<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$sql = "SELECT e.id_prato, p.nome AS prato_nome, e.quantidade FROM estoque e JOIN pratos p ON e.id_prato = p.id_prato";
$result = mysqli_query($link, $sql);
?>

<h2>Gerenciar Estoque</h2>
<a href="estoque_create.php" class="btn btn-primary mb-3">Adicionar Item ao Estoque</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID Prato</th>
            <th>Nome do Prato</th>
            <th>Quantidade</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_prato'] . "</td>";
                echo "<td>" . $row['prato_nome'] . "</td>";
                echo "<td>" . $row['quantidade'] . "</td>";
                echo "<td>";
                echo "<a href=\"estoque_edit.php?id=" . $row['id_prato'] . "\" class=\"btn btn-warning btn-sm mr-2\">Editar</a>";
                echo "<a href=\"estoque_delete.php?id=" . $row['id_prato'] . "\" class=\"btn btn-danger btn-sm\">Excluir</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan=\"4\">Nenhum item no estoque encontrado.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
mysqli_close($link);
include_once '../includes/footer.php';
?>

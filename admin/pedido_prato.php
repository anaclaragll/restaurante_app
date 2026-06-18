<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$sql = "SELECT pp.id_pedido, pp.id_prato, p.nome AS prato_nome, pp.quantidade FROM pedido_prato pp JOIN pratos p ON pp.id_prato = p.id_prato";
$result = mysqli_query($link, $sql);
?>

<h2>Gerenciar Itens de Pedido</h2>
<a href="pedido_prato_create.php" class="btn btn-primary mb-3">Adicionar Item ao Pedido</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID Pedido</th>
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
                echo "<td>" . $row['id_pedido'] . "</td>";
                echo "<td>" . $row['id_prato'] . "</td>";
                echo "<td>" . $row['prato_nome'] . "</td>";
                echo "<td>" . $row['quantidade'] . "</td>";
                echo "<td>";
                echo "<a href=\"pedido_prato_edit.php?id_pedido=" . $row['id_pedido'] . "&id_prato=" . $row['id_prato'] . "\" class=\"btn btn-warning btn-sm mr-2\">Editar</a>";
                echo "<a href=\"pedido_prato_delete.php?id_pedido=" . $row['id_pedido'] . "&id_prato=" . $row['id_prato'] . "\" class=\"btn btn-danger btn-sm\">Excluir</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan=\"5\">Nenhum item de pedido encontrado.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
mysqli_close($link);
include_once '../includes/footer.php';
?>

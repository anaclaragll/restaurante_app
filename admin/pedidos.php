<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$sql = "SELECT p.id_pedido, c.nome AS cliente_nome, m.numero AS mesa_numero, g.nome AS garcom_nome, p.status, p.data_pedido FROM pedidos p LEFT JOIN clientes c ON p.id_cliente = c.id_cliente LEFT JOIN mesas m ON p.id_mesa = m.id_mesa LEFT JOIN garcons g ON p.id_garcom = g.id_garcom";
$result = mysqli_query($link, $sql);
?>

<h2>Gerenciar Pedidos</h2>
<a href="pedidos_create.php" class="btn btn-primary mb-3">Adicionar Novo Pedido</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID Pedido</th>
            <th>Cliente</th>
            <th>Mesa</th>
            <th>Garçom</th>
            <th>Status</th>
            <th>Data Pedido</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_pedido'] . "</td>";
                echo "<td>" . $row['cliente_nome'] . "</td>";
                echo "<td>" . $row['mesa_numero'] . "</td>";
                echo "<td>" . $row['garcom_nome'] . "</td>";
                echo "<td>" . $row['status'] . "</td>";
                echo "<td>" . $row['data_pedido'] . "</td>";
                echo "<td>";
                echo "<a href=\"pedidos_edit.php?id=" . $row['id_pedido'] . "\" class=\"btn btn-warning btn-sm mr-2\">Editar</a>";
                echo "<a href=\"pedidos_delete.php?id=" . $row['id_pedido'] . "\" class=\"btn btn-danger btn-sm\">Excluir</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan=\"7\">Nenhum pedido encontrado.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
mysqli_close($link);
include_once '../includes/footer.php';
?>

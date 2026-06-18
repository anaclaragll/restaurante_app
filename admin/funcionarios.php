<?php
include_once '../config/config.php';
include_once '../includes/header.php';

$sql = "SELECT * FROM funcionarios";
$result = mysqli_query($link, $sql);
?>

<h2>Gerenciar Funcionários</h2>
<a href="funcionarios_create.php" class="btn btn-primary mb-3">Adicionar Novo Funcionário</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Cargo</th>
            <th>Salário</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['nome'] . "</td>";
                echo "<td>" . $row['cargo'] . "</td>";
                echo "<td>" . $row['salario'] . "</td>";
                echo "<td>";
                echo "<a href=\"funcionarios_edit.php?id=" . $row['id'] . "\" class=\"btn btn-warning btn-sm mr-2\">Editar</a>";
                echo "<a href=\"funcionarios_delete.php?id=" . $row['id'] . "\" class=\"btn btn-danger btn-sm\">Excluir</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan=\"5\">Nenhum funcionário encontrado.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
mysqli_close($link);
include_once '../includes/footer.php';
?>

<?php
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
}

include("../partials/header.php");
include("../partials/navbar.php");

$res = $conn->query("
    SELECT movimentos.*, produtos.nome 
    FROM movimentos 
    JOIN produtos ON movimentos.produto_id = produtos.id
    ORDER BY movimentos.data DESC
");

if (!$res) {
    die("Erro SQL: " . $conn->error);
}
?>


<div class="container">
<h2>Histórico</h2>

<table>
<tr><th>Produto</th><th>Qtd</th><th>Tipo</th><th>Data</th></tr>

<?php while ($row = $res->fetch_assoc()): 

    switch($row['tipo']) {
        case "entrada": $tipo = "Entrada"; break;
        case "emprestado": $tipo = "Emprestado"; break;
        case "devolvido": $tipo = "Devolvido"; break;
        case "criado": $tipo = "Produto criado"; break;
        default: $tipo = $row['tipo'];
    }
?>

<tr>
    <td><?= $row['nome'] ?></td>
    <td><?= $row['quantidade'] ?></td>
    <td><?= $tipo ?></td>
    <td><?= $row['data'] ?></td>
</tr>

<?php endwhile; ?>

</table>
</div>
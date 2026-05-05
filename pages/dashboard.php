<?php
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include("../partials/header.php");
include("../partials/navbar.php");
?>

<div class="container">

<h2>Dashboard</h2>

<div class="card">
    <h3>Stock Total</h3>
    <?php
    $res = $conn->query("SELECT SUM(quantidade) as total FROM produtos");
    $total = $res->fetch_assoc()['total'] ?? 0;
    echo "<h1>$total</h1>";
    ?>
</div>

<div class="card">
    <h3>Estado do Stock</h3>

    <table>
        <tr>
            <th>Produto</th>
            <th>Total</th>
            <th>Emprestado</th>
            <th>Disponível</th>
        </tr>

        <?php
        $res = $conn->query("SELECT * FROM produtos");

        while ($prod = $res->fetch_assoc()) {

            $id = $prod['id'];

            //total emprestado
            $r1 = $conn->query("
                SELECT SUM(quantidade) as total 
                FROM movimentos 
                WHERE produto_id=$id AND tipo='emprestado'
            ");
            $emprestado = $r1->fetch_assoc()['total'] ?? 0;

            //total devolvido
            $r2 = $conn->query("
                SELECT SUM(quantidade) as total 
                FROM movimentos 
                WHERE produto_id=$id AND tipo='devolvido'
            ");
            $devolvido = $r2->fetch_assoc()['total'] ?? 0;

            $em_aberto = $emprestado - $devolvido;

            $disponivel = $prod['quantidade'];
            $total = $disponivel + $em_aberto;

            echo "<tr>
                <td>{$prod['nome']}</td>
                <td>$total</td>
                <td style='color:red;'>$em_aberto</td>
                <td style='color:lightgreen;'>$disponivel</td>
            </tr>";
        }
        ?>
    </table>
</div>

<div class="card">
    <h3>Últimos Movimentos</h3>

    <table>
        <tr><th>Produto</th><th>Qtd</th><th>Tipo</th></tr>

        <?php
        $res = $conn->query("
            SELECT movimentos.*, produtos.nome 
            FROM movimentos 
            JOIN produtos ON movimentos.produto_id = produtos.id
            ORDER BY movimentos.data DESC LIMIT 5
        ");

        while ($row = $res->fetch_assoc()) {
            echo "<tr>
                <td>{$row['nome']}</td>
                <td>{$row['quantidade']}</td>
                <td>{$row['tipo']}</td>
            </tr>";
        }
        ?>
    </table>
</div>

</div>
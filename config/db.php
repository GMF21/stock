<?php
$conn = new mysqli("localhost", "root", "", "stock_system");

if ($conn->connect_error) {
    die("Erro na ligação: " . $conn->connect_error);
}

session_start();
?>
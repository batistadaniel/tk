<?php
include "conexao.php";

if (!isset($_GET['id'])) {
    die("ID não informado!");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if ($row) {
    $logs = json_decode($row['logs'], true) ?: [];
    $logs[] = [
        'acao' => 'excluido',
        'data' => date('Y-m-d H:i:s'),
        'conteudo' => $row
    ];
    $logs_json = json_encode($logs);

    $stmt = $conn->prepare("UPDATE usuarios SET logs=? WHERE id=?");
    $stmt->bind_param("si", $logs_json, $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<p style='color:green'>Usuário excluído com sucesso!</p>";
    } else {
        echo "<p style='color:red'>Erro ao excluir: " . $stmt->error . "</p>";
    }
    $stmt->close();
} else {
    echo "<p style='color:red'>Usuário não encontrado!</p>";
}

$conn->close();
?>
<br><a href="index.php">Voltar</a>

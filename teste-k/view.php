<?php
include "conexao.php";
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<h2>Detalhes do Usuário</h2>
<p><b>Nome:</b> <?= htmlspecialchars($row['nome']) ?></p>
<?php if ($row['telefone']) echo "<p><b>Telefone:</b> ".htmlspecialchars($row['telefone'])."</p>"; ?>
<?php if ($row['email']) echo "<p><b>Email:</b> ".htmlspecialchars($row['email'])."</p>"; ?>
<?php if ($row['data_nascimento']) echo "<p><b>Data Nascimento:</b> {$row['data_nascimento']}</p>"; ?>
<?php if ($row['estado_civil']) echo "<p><b>Estado Civil:</b> ".htmlspecialchars($row['estado_civil'])."</p>"; ?>

<?php if ($row['id']) echo "<a href='edit.php?id={$row['id']}'>Editar</a>"; ?>

<?php
$logs = json_decode($row['logs'], true);
if (is_array($logs) && count($logs) > 0):
    rsort($logs);
?>
<h3>Histórico de Alterações</h3>
<table border="1" cellpadding="5">
<tr>
    <th>Ação</th>
    <th>Data</th>
    <th>Alterações</th>
</tr>
<?php
foreach ($logs as $log):
    echo "<tr>";
    echo "<td>".htmlspecialchars($log['acao'])."</td>";
    echo "<td>".htmlspecialchars($log['data'])."</td>";
    echo "<td>";

    // se for criação ou exclusão, mostra tudo
    if ($log['acao'] == 'criado') {
        foreach ($log['conteudo'] as $campo => $valor) {
            echo "<b>$campo:</b> ".htmlspecialchars($valor)."<br>";
        }
    } elseif ($log['acao'] == 'excluido') {
        foreach ($log['conteudo'] as $campo => $valor) {
            echo "<b>$campo:</b> ".htmlspecialchars($valor)."<br>";
        }
    } elseif ($log['acao'] == 'atualizado') {
        foreach ($log['conteudo']['antes'] as $campo => $valor_antes) {
            $valor_depois = $log['conteudo']['depois'][$campo] ?? null;
            if ($valor_antes != $valor_depois) {
                echo "<b>$campo:</b> de '".htmlspecialchars($valor_antes)."' para '".htmlspecialchars($valor_depois)."'<br>";
            }
        }
    }

    echo "</td>";
    echo "</tr>";
endforeach;
?>
</table>
<?php endif; ?>

<br><a href="list.php">Voltar</a>

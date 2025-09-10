<?php include "conexao.php"; ?>

<h2>Lista de Usuários</h2>
<a href="create.php">+ Novo Usuário</a><br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        
        <th>Ações</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM usuarios ORDER BY id DESC");

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nome']}</td>
            
            <td>
                <a href='view.php?id={$row['id']}'>Ver</a> | 
                <a href='edit.php?id={$row['id']}'>Editar</a> | 
                <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Tem certeza que deseja excluir?');\">Excluir</a>
            </td>
          </tr>";
}
?>
</table>

<!-- <?php include "conexao.php"; ?>

<h2>Lista de Usuários</h2>
<a href="create.php">+ Novo Usuário</a><br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Ações</th>
    </tr>

<?php
// PAGINAÇÃO
$itens_por_pagina = 5;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;
$offset = ($pagina - 1) * $itens_por_pagina;

// BUSCAR REGISTROS DA PÁGINA ATUAL
$result = $conn->query("SELECT * FROM usuarios ORDER BY id DESC LIMIT $offset, $itens_por_pagina");

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nome']}</td>
            <td>
                <a href='view.php?id={$row['id']}'>Ver</a> | 
                <a href='edit.php?id={$row['id']}'>Editar</a> | 
                <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Tem certeza que deseja excluir?');\">Excluir</a>
            </td>
          </tr>";
}
?>
</table>

<?php
// LINKS DE PAGINAÇÃO
$total_registros = $conn->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'];
$total_paginas = ceil($total_registros / $itens_por_pagina);

for ($i = 1; $i <= $total_paginas; $i++) {
    if ($i == $pagina) {
        echo "<strong>$i</strong> ";
    } else {
        echo "<a href='?pagina=$i'>$i</a> ";
    }
}
?> -->

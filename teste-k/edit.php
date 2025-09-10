<?php
include "conexao.php";
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<h2>Editar Usuário</h2>
<form method="POST">
    <!-- Nome sempre aparece -->
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= $row['nome'] ?>" required><br><br>

    <?php if (!empty($row['telefone'])): ?>
        <label>Telefone:</label><br>
        <input type="text" name="telefone" value="<?= $row['telefone'] ?>"><br><br>
    <?php endif; ?>

    <?php if (!empty($row['email'])): ?>
        <label>Email:</label><br>
        <input type="email" name="email" value="<?= $row['email'] ?>"><br><br>
    <?php endif; ?>

    <?php if (!empty($row['data_nascimento'])): ?>
        <label>Data de Nascimento:</label><br>
        <input type="date" name="data_nascimento" value="<?= $row['data_nascimento'] ?>"><br><br>
    <?php endif; ?>

    <?php if (!empty($row['estado_civil'])): ?>
        <label>Estado Civil:</label><br>
        <select name="estado_civil">
            <option value="solteiro" <?= ($row['estado_civil']=="solteiro"?"selected":"") ?>>Solteiro(a)</option>
            <option value="casado" <?= ($row['estado_civil']=="casado"?"selected":"") ?>>Casado(a)</option>
            <option value="divorciado" <?= ($row['estado_civil']=="divorciado"?"selected":"") ?>>Divorciado(a)</option>
            <option value="viuvo" <?= ($row['estado_civil']=="viuvo"?"selected":"") ?>>Viúvo(a)</option>
        </select><br><br>
    <?php endif; ?>

    <button type="submit" name="atualizar">Atualizar</button>
</form>

<?php
if (isset($_POST['atualizar'])) {
    $nome = trim($_POST['nome']);
    $telefone = $_POST['telefone'] ?? NULL;
    $email = $_POST['email'] ?? NULL;
    $data_nascimento = $_POST['data_nascimento'] ?? NULL;
    $estado_civil = $_POST['estado_civil'] ?? NULL;

    // Verifica se houve alguma mudança
    $mudou = (
        $nome !== $row['nome'] ||
        $telefone !== $row['telefone'] ||
        $email !== $row['email'] ||
        $data_nascimento !== $row['data_nascimento'] ||
        $estado_civil !== $row['estado_civil']
    );

    if ($mudou) {
        // Só salva se mudou algum campo
        $logs = json_decode($row['logs'], true) ?: [];

        $logs[] = [
            'acao' => 'atualizado',
            'data' => date('Y-m-d H:i:s'),
            'conteudo' => [
                'antes' => [
                    'nome'=>$row['nome'],
                    'telefone'=>$row['telefone'],
                    'email'=>$row['email'],
                    'data_nascimento'=>$row['data_nascimento'],
                    'estado_civil'=>$row['estado_civil']
                ],
                'depois' => [
                    'nome'=>$nome,
                    'telefone'=>$telefone,
                    'email'=>$email,
                    'data_nascimento'=>$data_nascimento,
                    'estado_civil'=>$estado_civil
                ]
            ]
        ];

        $logs_json = json_encode($logs);

        $stmt = $conn->prepare("UPDATE usuarios SET nome=?, telefone=?, email=?, data_nascimento=?, estado_civil=?, logs=? WHERE id=?");
        $stmt->bind_param("ssssssi", $nome, $telefone, $email, $data_nascimento, $estado_civil, $logs_json, $id);

        if ($stmt->execute()) {
            // redireciona para atualizar o formulário
            header("Location: edit.php?id=$id");
            exit;
        } else {
            echo "<p style='color:red'>Erro: " . $stmt->error . "</p>";
        }

    } else {
        // Nenhuma mudança
        echo "<p style='color:orange'>Nenhuma alteração detectada.</p>";
    }
}

?>
<br><a href="list.php">Voltar</a>

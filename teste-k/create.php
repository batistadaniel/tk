<?php 
include "conexao.php"; 
?>

<h2>Cadastrar Usuário</h2>

<form method="POST">
    <label>Nome (obrigatório):</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <label>Data de Nascimento:</label><br>
    <input type="date" name="data_nascimento"><br><br>

    <label>Estado Civil:</label><br>
    <select name="estado_civil">
        <option value="">Selecione...</option>
        <option value="solteiro">Solteiro(a)</option>
        <option value="casado">Casado(a)</option>
        <option value="divorciado">Divorciado(a)</option>
        <option value="viuvo">Viúvo(a)</option>
    </select><br><br>

    <button type="submit" name="salvar">Salvar</button>
</form>

<?php
if (isset($_POST['salvar'])) {
    $nome = trim($_POST['nome']);
    $telefone = !empty($_POST['telefone']) ? $_POST['telefone'] : NULL;
    $email = !empty($_POST['email']) ? $_POST['email'] : NULL;
    $data_nascimento = !empty($_POST['data_nascimento']) ? $_POST['data_nascimento'] : NULL;
    $estado_civil = !empty($_POST['estado_civil']) ? $_POST['estado_civil'] : NULL;

    // Log inicial
    $log_entry = json_encode([
        [
            'acao' => 'criado',
            'data' => date('Y-m-d H:i:s'),
            'conteudo' => [
                'nome'=>$nome,
                'telefone'=>$telefone,
                'email'=>$email,
                'data_nascimento'=>$data_nascimento,
                'estado_civil'=>$estado_civil
            ]
        ]
    ]);

    $stmt = $conn->prepare("INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil, logs) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nome, $telefone, $email, $data_nascimento, $estado_civil, $log_entry);

    if ($stmt->execute()) {
        echo "<p style='color:green'>Usuário cadastrado com sucesso!</p>";
    } else {
        echo "<p style='color:red'>Erro: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>
<br><a href="index.php">Voltar</a>

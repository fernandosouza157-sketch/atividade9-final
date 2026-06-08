<?php

$id = $_GET['id'] ?? 0;

$cliente = ClienteModel::find($pdo, $id);

if (!$cliente) {

    die('Cliente não encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    ClienteModel::update($pdo, $id, [

        'nome' => $_POST['nome'] ?? '',
        'cpf' => $_POST['cpf'] ?? '',
        'email' => $_POST['email'] ?? '',
        'telefone' => $_POST['telefone'] ?? '',
        'endereco' => $_POST['endereco'] ?? ''

    ]);

    header('Location: ?pagina=clientes');

    exit;
}

?>

<h2>Editar Cliente</h2>

<form method="POST">

    <label>Nome</label>

    <input
    type="text"
    name="nome"
    value="<?= htmlspecialchars($cliente['nome']) ?>"
    required
    >

    <label>CPF</label>

    <input
    type="text"
    name="cpf"
    value="<?= htmlspecialchars($cliente['cpf']) ?>"
    required
    >

    <label>E-mail</label>

    <input
    type="email"
    name="email"
    value="<?= htmlspecialchars($cliente['email']) ?>"
    required
    >

    <label>Telefone</label>

    <input
    type="text"
    name="telefone"
    value="<?= htmlspecialchars($cliente['telefone']) ?>"
    >

    <label>Endereço</label>

    <input
    type="text"
    name="endereco"
    value="<?= htmlspecialchars($cliente['endereco']) ?>"
    >

    <button
    class="btn btn-primary"
    type="submit"
    >

    Salvar Alterações

    </button>

</form>
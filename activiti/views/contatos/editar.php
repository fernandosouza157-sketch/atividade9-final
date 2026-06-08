<?php

$id = $_GET['id'] ?? 0;

$contato = ContatoModel::find($pdo, $id);

if (!$contato) {

    die('Contato não encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    ContatoModel::update($pdo, $id, [

        'nome' => $_POST['nome'] ?? '',
        'email' => $_POST['email'] ?? '',
        'telefone' => $_POST['telefone'] ?? ''

    ]);

    header('Location: ?pagina=contatos');

    exit;
}

?>

<h2>Editar Contato</h2>

<form method="POST">

    <label>Nome</label>

    <input
    type="text"
    name="nome"
    value="<?= htmlspecialchars($contato['nome']) ?>"
    required
    >

    <label>E-mail</label>

    <input
    type="email"
    name="email"
    value="<?= htmlspecialchars($contato['email']) ?>"
    required
    >

    <label>Telefone</label>

    <input
    type="text"
    name="telefone"
    value="<?= htmlspecialchars($contato['telefone']) ?>"
    >

    <button
    class="btn btn-primary"
    type="submit"
    >

    Salvar Alterações

    </button>

</form>
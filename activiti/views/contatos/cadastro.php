<?php

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if (
        empty($nome) ||
        empty($email)
    ) {

        $erro = 'Preencha os campos obrigatórios.';

    } else {

        ContatoModel::create($pdo, [

            'nome' => $nome,
            'email' => $email,
            'telefone' => $telefone

        ]);

        header('Location: ?pagina=contatos');

        exit;
    }
}

?>

<h2>Cadastrar Contato</h2>

<?php if($erro): ?>

<div class="erro">

    <?= $erro ?>

</div>

<?php endif; ?>

<form method="POST">

    <label>Nome</label>

    <input
    type="text"
    name="nome"
    required
    >

    <label>E-mail</label>

    <input
    type="email"
    name="email"
    required
    >

    <label>Telefone</label>

    <input
    type="text"
    name="telefone"
    >

    <button
    class="btn btn-success"
    type="submit"
    >

    Salvar Contato

    </button>

</form>
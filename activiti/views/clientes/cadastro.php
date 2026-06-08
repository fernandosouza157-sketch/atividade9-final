<?php

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if (
        empty($nome) ||
        empty($cpf) ||
        empty($email)
    ) {

        $erro = 'Preencha os campos obrigatórios.';

    } else {

        ClienteModel::create($pdo, [

            'nome' => $nome,
            'cpf' => $cpf,
            'email' => $email,
            'telefone' => $telefone,
            'endereco' => $endereco

        ]);

        header('Location: ?pagina=clientes');

        exit;
    }
}

?>

<h2>Cadastrar Cliente</h2>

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

    <label>CPF</label>

    <input
    type="text"
    name="cpf"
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

    <label>Endereço</label>

    <input
    type="text"
    name="endereco"
    >

    <button
    class="btn btn-success"
    type="submit"
    >

    Salvar Cliente

    </button>

</form>
<?php

$id = $_GET['id'] ?? 0;

$contato = ContatoModel::find($pdo, $id);

if (!$contato) {

    die('Contato não encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    ContatoModel::delete($pdo, $id);

    header('Location: ?pagina=contatos');

    exit;
}

?>

<h2>Excluir Contato</h2>

<p>

Deseja realmente excluir este contato?

</p>

<form method="POST">

    <button
    class="btn btn-danger"
    type="submit"
    >

    Confirmar Exclusão

    </button>

    <a
    class="btn btn-primary"
    href="?pagina=contatos"
    >

    Cancelar

    </a>

</form>
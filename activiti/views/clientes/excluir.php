<?php

$id = $_GET['id'] ?? 0;

$cliente = ClienteModel::find($pdo, $id);

if (!$cliente) {

    die('Cliente não encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    ClienteModel::delete($pdo, $id);

    header('Location: ?pagina=clientes');

    exit;
}

?>

<h2>Excluir Cliente</h2>

<p>

Deseja realmente excluir este cliente?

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
    href="?pagina=clientes"
    >

    Cancelar

    </a>

</form>
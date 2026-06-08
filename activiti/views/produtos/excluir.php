<?php

$id = $_GET['id'] ?? 0;

$produto = ProdutoModel::find($pdo, $id);

if (!$produto) {

    die('Produto não encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    ProdutoModel::delete($pdo, $id);

    header('Location: ?pagina=produtos');

    exit;
}

?>

<h2>Excluir Produto</h2>

<p>

Tem certeza que deseja excluir este produto?

</p>

<br>

<ul>

<li>

<strong>Nome:</strong>
<?= $produto['nome'] ?>

</li>

<li>

<strong>Preço:</strong>

R$
<?= number_format(
$produto['preco'],
2,
',',
'.'
) ?>

</li>

</ul>

<br>

<?php if($produto['imagem']): ?>

<img
class="imagem-produto"
src="uploads/<?= $produto['imagem'] ?>"
>

<br><br>

<?php endif; ?>

<form method="POST">

<button
class="btn btn-danger"
type="submit"
>

Confirmar Exclusão

</button>

<a
class="btn btn-primary"
href="?pagina=produtos"
>

Cancelar

</a>

</form>
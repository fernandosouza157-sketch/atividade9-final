<?php

$id = $_GET['id'] ?? 0;

$produto = ProdutoModel::find($pdo, $id);

if (!$produto) {

    die('Produto não encontrado.');
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome']);

    $descricao = trim($_POST['descricao']);

    $preco = $_POST['preco'];

    $estoque = $_POST['estoque'];

    $imagem = $produto['imagem'];

    // NOVA IMAGEM
    if (!empty($_FILES['imagem']['name'])) {

        $ext = strtolower(

            pathinfo(

                $_FILES['imagem']['name'],

                PATHINFO_EXTENSION

            )

        );

        $permitidos = [

            'jpg',
            'jpeg',
            'png',
            'webp'

        ];

        if (in_array($ext, $permitidos)) {

            $imagem =
            uniqid() . '.' . $ext;

            move_uploaded_file(

                $_FILES['imagem']['tmp_name'],

                'uploads/' . $imagem

            );
        }
    }

    ProdutoModel::update($pdo, $id, [

        'nome' => $nome,
        'descricao' => $descricao,
        'preco' => $preco,
        'estoque' => $estoque,
        'imagem' => $imagem

    ]);

    header('Location: ?pagina=produtos');

    exit;
}

?>

<h2>Editar Produto</h2>

<form
method="POST"
enctype="multipart/form-data"
>

<label>Nome</label>

<input
type="text"
name="nome"
value="<?= $produto['nome'] ?>"
required
>

<label>Descrição</label>

<textarea
name="descricao"
><?= $produto['descricao'] ?></textarea>

<label>Preço</label>

<input
type="number"
step="0.01"
name="preco"
value="<?= $produto['preco'] ?>"
required
>

<label>Estoque</label>

<input
type="number"
name="estoque"
value="<?= $produto['estoque'] ?>"
required
>

<label>Imagem Atual</label>

<br><br>

<?php if($produto['imagem']): ?>

<img
class="imagem-produto"
src="uploads/<?= $produto['imagem'] ?>"
>

<?php endif; ?>

<br><br>

<label>Nova Imagem</label>

<input
type="file"
name="imagem"
>

<button
class="btn btn-primary"
type="submit"
>

Salvar Alterações

</button>

</form>
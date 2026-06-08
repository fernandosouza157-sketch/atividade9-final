<?php

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');

    $descricao = trim($_POST['descricao'] ?? '');

    $preco = $_POST['preco'] ?? 0;

    $estoque = $_POST['estoque'] ?? 0;

    $imagem = null;

    if (empty($nome)) {

        $erro = 'Digite o nome do produto.';
    }

    // UPLOAD DA IMAGEM
    if (
        empty($erro) &&
        !empty($_FILES['imagem']['name'])
    ) {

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

        if (!in_array($ext, $permitidos)) {

            $erro = 'Formato de imagem inválido.';

        } else {

            $imagem =
            uniqid() . '.' . $ext;

            move_uploaded_file(

                $_FILES['imagem']['tmp_name'],

                'uploads/' . $imagem

            );
        }
    }

    if (empty($erro)) {

        ProdutoModel::create($pdo, [

            'nome' => $nome,
            'descricao' => $descricao,
            'preco' => $preco,
            'estoque' => $estoque,
            'imagem' => $imagem

        ]);

        header('Location: ?pagina=produtos');

        exit;
    }
}

?>

<h2>Cadastrar Produto</h2>

<?php if($erro): ?>

<div class="erro">

<?= $erro ?>

</div>

<?php endif; ?>

<form
method="POST"
enctype="multipart/form-data"
>

<label>Nome</label>

<input
type="text"
name="nome"
required
>

<label>Descrição</label>

<textarea
name="descricao"
></textarea>

<label>Preço</label>

<input
type="number"
step="0.01"
name="preco"
required
>

<label>Estoque</label>

<input
type="number"
name="estoque"
required
>

<label>Imagem</label>

<input
type="file"
name="imagem"
>

<button
class="btn btn-success"
type="submit"
>

Salvar Produto

</button>

</form>
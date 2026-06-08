<h2>Lista de Produtos</h2>

<a
class="btn btn-success"
href="?pagina=cadastro_produto"
>

Novo Produto

</a>

<br><br>

<table>

<tr>

<th>ID</th>
<th>Nome</th>
<th>Descrição</th>
<th>Preço</th>
<th>Estoque</th>
<th>Imagem</th>
<th>Ações</th>

</tr>

<?php foreach($produtos as $produto): ?>

<tr>

<td><?= $produto['id'] ?></td>

<td><?= $produto['nome'] ?></td>

<td><?= $produto['descricao'] ?></td>

<td>

R$
<?= number_format(
$produto['preco'],
2,
',',
'.'
) ?>

</td>

<td><?= $produto['estoque'] ?></td>

<td>

<?php if($produto['imagem']): ?>

<img
class="imagem-produto"
src="uploads/<?= $produto['imagem'] ?>"
>

<?php else: ?>

Sem imagem

<?php endif; ?>

</td>

<td>

<a
class="btn btn-warning"
href="?pagina=editar_produto&id=<?= $produto['id'] ?>"
>

Editar

</a>

<a
class="btn btn-danger"
href="?pagina=excluir_produto&id=<?= $produto['id'] ?>"
>

Excluir

</a>

</td>

</tr>

<?php endforeach; ?>

</table>
<h2>Lista de Clientes</h2>

<a
class="btn btn-success"
href="?pagina=cadastro_cliente"
>

Novo Cliente

</a>

<br><br>

<table>

<tr>

<th>ID</th>
<th>Nome</th>
<th>CPF</th>
<th>E-mail</th>
<th>Telefone</th>
<th>Endereço</th>
<th>Ações</th>

</tr>

<?php foreach($clientes as $cliente): ?>

<tr>

<td><?= $cliente['id'] ?></td>

<td><?= $cliente['nome'] ?></td>

<td><?= $cliente['cpf'] ?></td>

<td><?= $cliente['email'] ?></td>

<td><?= $cliente['telefone'] ?></td>

<td><?= $cliente['endereco'] ?></td>

<td>

<a
class="btn btn-warning"
href="?pagina=editar_cliente&id=<?= $cliente['id'] ?>"
>

Editar

</a>

<a
class="btn btn-danger"
href="?pagina=excluir_cliente&id=<?= $cliente['id'] ?>"
>

Excluir

</a>

</td>

</tr>

<?php endforeach; ?>

</table>
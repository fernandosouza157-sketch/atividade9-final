<h2>Lista de Contatos</h2>

<a
class="btn btn-success"
href="?pagina=cadastro_contato"
>

Novo Contato

</a>

<br><br>

<table>

<tr>

    <th>ID</th>
    <th>Nome</th>
    <th>E-mail</th>
    <th>Telefone</th>
    <th>Ações</th>

</tr>

<?php foreach($contatos as $contato): ?>

<tr>

    <td><?= $contato['id'] ?></td>

    <td><?= htmlspecialchars($contato['nome']) ?></td>

    <td><?= htmlspecialchars($contato['email']) ?></td>

    <td><?= htmlspecialchars($contato['telefone']) ?></td>

    <td>

        <a
        class="btn btn-warning"
        href="?pagina=editar_contato&id=<?= $contato['id'] ?>"
        >

        Editar

        </a>

        <a
        class="btn btn-danger"
        href="?pagina=excluir_contato&id=<?= $contato['id'] ?>"
        >

        Excluir

        </a>

    </td>

</tr>

<?php endforeach; ?>

</table>
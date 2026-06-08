<?php

class ContatoModel {

    // LISTAR CONTATOS
    public static function findAll(
        PDO $pdo,
        string $busca = '',
        int $pagina = 1,
        int $porPagina = 10
    ): array {

        $offset = ($pagina - 1) * $porPagina;

        $termo = '%' . $busca . '%';

        $stmt = $pdo->prepare(

            'SELECT * FROM contatos
            WHERE nome LIKE ?
            OR email LIKE ?
            ORDER BY id ASC
            LIMIT ? OFFSET ?'

        );

        $stmt->bindValue(1, $termo);
        $stmt->bindValue(2, $termo);
        $stmt->bindValue(3, $porPagina, PDO::PARAM_INT);
        $stmt->bindValue(4, $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    // CONTAR CONTATOS
    public static function count(
        PDO $pdo,
        string $busca = ''
    ): int {

        $termo = '%' . $busca . '%';

        $stmt = $pdo->prepare(

            'SELECT COUNT(*) as total
            FROM contatos
            WHERE nome LIKE ?
            OR email LIKE ?'

        );

        $stmt->execute([$termo, $termo]);

        return $stmt->fetch()['total'];
    }

    // CADASTRAR
    public static function create(
        PDO $pdo,
        array $dados
    ): bool {

        $stmt = $pdo->prepare(

            'INSERT INTO contatos
            (nome,email,telefone)
            VALUES(?,?,?)'

        );

        return $stmt->execute([

            $dados['nome'],
            $dados['email'],
            $dados['telefone']

        ]);
    }

    // BUSCAR POR ID
    public static function find(
        PDO $pdo,
        int $id
    ): array|null {

        $stmt = $pdo->prepare(

            'SELECT * FROM contatos
            WHERE id = ?'

        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    // EDITAR
    public static function update(
        PDO $pdo,
        int $id,
        array $dados
    ): bool {

        $stmt = $pdo->prepare(

            'UPDATE contatos
            SET nome = ?,
            email = ?,
            telefone = ?
            WHERE id = ?'

        );

        return $stmt->execute([

            $dados['nome'],
            $dados['email'],
            $dados['telefone'],
            $id

        ]);
    }

    // EXCLUIR
    public static function delete(
        PDO $pdo,
        int $id
    ): bool {

        $stmt = $pdo->prepare(

            'DELETE FROM contatos
            WHERE id = ?'

        );

        return $stmt->execute([$id]);
    }
}
?>
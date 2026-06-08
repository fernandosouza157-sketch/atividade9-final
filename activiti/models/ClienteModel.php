<?php

class ClienteModel {

    // LISTAR
    public static function findAll(PDO $pdo): array {

        $stmt = $pdo->query(

            'SELECT * FROM clientes
            ORDER BY id ASC'

        );

        return $stmt->fetchAll();
    }

    // CADASTRAR
    public static function create(
        PDO $pdo,
        array $dados
    ): bool {

        $stmt = $pdo->prepare(

            'INSERT INTO clientes
            (nome,cpf,email,telefone,endereco)
            VALUES(?,?,?,?,?)'

        );

        return $stmt->execute([

            $dados['nome'],
            $dados['cpf'],
            $dados['email'],
            $dados['telefone'],
            $dados['endereco']

        ]);
    }

    // BUSCAR
    public static function find(
        PDO $pdo,
        int $id
    ): array|null {

        $stmt = $pdo->prepare(

            'SELECT * FROM clientes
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

            'UPDATE clientes
            SET nome = ?,
            cpf = ?,
            email = ?,
            telefone = ?,
            endereco = ?
            WHERE id = ?'

        );

        return $stmt->execute([

            $dados['nome'],
            $dados['cpf'],
            $dados['email'],
            $dados['telefone'],
            $dados['endereco'],
            $id

        ]);
    }

    // EXCLUIR
    public static function delete(
        PDO $pdo,
        int $id
    ): bool {

        $stmt = $pdo->prepare(

            'DELETE FROM clientes
            WHERE id = ?'

        );

        return $stmt->execute([$id]);
    }
}
?>
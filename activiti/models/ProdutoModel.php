<?php

class ProdutoModel {

    // LISTAR PRODUTOS
    public static function findAll(PDO $pdo): array {

        $stmt = $pdo->query(

            'SELECT * FROM produtos
            ORDER BY id ASC'

        );

        return $stmt->fetchAll();
    }

    // CADASTRAR PRODUTO
    public static function create(
        PDO $pdo,
        array $dados
    ): bool {

        $stmt = $pdo->prepare(

            'INSERT INTO produtos
            (nome,descricao,preco,estoque,imagem)
            VALUES(?,?,?,?,?)'

        );

        return $stmt->execute([

            $dados['nome'],
            $dados['descricao'],
            $dados['preco'],
            $dados['estoque'],
            $dados['imagem']

        ]);
    }

    // BUSCAR PRODUTO
    public static function find(
        PDO $pdo,
        int $id
    ): array|null {

        $stmt = $pdo->prepare(

            'SELECT * FROM produtos
            WHERE id = ?'

        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    // EDITAR PRODUTO
    public static function update(
        PDO $pdo,
        int $id,
        array $dados
    ): bool {

        $stmt = $pdo->prepare(

            'UPDATE produtos
            SET nome = ?,
            descricao = ?,
            preco = ?,
            estoque = ?,
            imagem = ?
            WHERE id = ?'

        );

        return $stmt->execute([

            $dados['nome'],
            $dados['descricao'],
            $dados['preco'],
            $dados['estoque'],
            $dados['imagem'],
            $id

        ]);
    }

    // EXCLUIR PRODUTO
    public static function delete(
        PDO $pdo,
        int $id
    ): bool {

        $stmt = $pdo->prepare(

            'DELETE FROM produtos
            WHERE id = ?'

        );

        return $stmt->execute([$id]);
    }
}

?>
<?php




$pdo = require 'config/database.php';




require_once 'models/ContatoModel.php';

require_once 'models/ClienteModel.php';

require_once 'models/ProdutoModel.php';



$pagina = $_GET['pagina'] ?? 'contatos';



include 'views/cabecalho.php';



switch($pagina){

 

    case 'contatos':

        $busca =
        trim($_GET['busca'] ?? '');

        $paginaAtual =
        (int)($_GET['p'] ?? 1);

        if($paginaAtual < 1){

            $paginaAtual = 1;
        }

        $porPagina = 10;

        $contatos =
        ContatoModel::findAll(

            $pdo,
            $busca,
            $paginaAtual,
            $porPagina

        );

        $total =
        ContatoModel::count(

            $pdo,
            $busca

        );

        $totalPaginas =
        ceil($total / $porPagina);

        include
        'views/contatos/lista.php';

    break;


    case 'cadastro_contato':

        include
        'views/contatos/cadastro.php';

    break;


    case 'editar_contato':

        include
        'views/contatos/editar.php';

    break;


    case 'excluir_contato':

        include
        'views/contatos/excluir.php';

    break;




    case 'clientes':

        $clientes =
        ClienteModel::findAll($pdo);

        include
        'views/clientes/lista.php';

    break;


    case 'cadastro_cliente':

        include
        'views/clientes/cadastro.php';

    break;


    case 'editar_cliente':

        include
        'views/clientes/editar.php';

    break;


    case 'excluir_cliente':

        include
        'views/clientes/excluir.php';

    break;



 

    case 'produtos':

        $produtos =
        ProdutoModel::findAll($pdo);

        include
        'views/produtos/lista.php';

    break;


    case 'cadastro_produto':

        include
        'views/produtos/cadastro.php';

    break;


    case 'editar_produto':

        include
        'views/produtos/editar.php';

    break;


    case 'excluir_produto':

        include
        'views/produtos/excluir.php';

    break;




    default:

        echo '

        <div class="erro">

            Página não encontrada.

        </div>

        ';

    break;
}



include 'views/rodape.php';

?>
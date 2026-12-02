<?php


do {
    echo "\n\n---nome do ngc----\n";
    echo "1- Criar personagem\n";
    echo "2- Listar\n";
    echo "3- Buscar (ID ou nome)\n";
    echo "4- Excluir\n";
    echo "5- Batalhar\n";
    echo "0- Sair\n";

    $opcao = readline("Informe a opção: ");

    switch($opcao) {

        case 1:
            break;

        case 2:
            break;

        case 3:
            break;

        case 4:
            break;

        case 5:
            break;

        case 0:
            echo "Programa encerrado!\n";
            break;

        default:
            echo "Opção inválida!\n";

    }

} while($opcao != 0);

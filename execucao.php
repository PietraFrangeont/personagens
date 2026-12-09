<?php

require_once "util/Conexao.php";
require_once "modelo/PersonagemAgua.php";
require_once "modelo/PersonagemFogo.php";
require_once "modelo/PersonagemLuz.php";
require_once "modelo/PersonagemSombra.php";
require_once "modelo/PersonagemPlanta.php";
require_once "dao/PersonagemDAO.php";


$personagemDAO = new PersonagemDAO();

do {
    echo "\n\n--- persista seus personagens!!!----\n";
    echo "1- Criar personagem\n";
    echo "2- Listar\n";
    echo "3- Buscar\n";
    echo "4- Excluir\n";
    echo "5- Batalhar\n";
    echo "0- Sair\n";

    $opcao = readline("Informe a opção: ");

    switch ($opcao) {

        case 1:
            //inserir personagem
            echo "\n\n Escolha o tipo do personagem\n";
            echo "1- Água\n";
            echo "2- Fogo\n";
            echo "3- Planta\n";
            echo "4- Luz\n";
            echo "5- Sombra\n";

            $tipo = readline("Informe o tipo do personagem: ");

        

            switch ($tipo) {
                case 1:
                   $nome = readline("Informe o nome do personagem: ");

                    $velocidade = readline("Informe a velocidade do personagem(max - 1000): ");
                    if($velocidade > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $vida = readline("Informe a vida do personagem (max - 1000): ");
                    if($vida > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $defesa = readline("Informe a defesa do personagem (max - 1000): ");
                    if($defesa > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $dano = readline("Informe o dano do personagem (max - 1000): ");
                    if($dano > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $personagem = new PersonagemAgua($nome , $velocidade , $vida , $defesa , $dano);

                    $personagemDAO->inserir($personagem);

                    break;

                case 2:


                    $nome = readline("Informe o nome do personagem: ");

                    $velocidade = readline("Informe a velocidade do personagem(max - 1000): ");
                    if($velocidade > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $vida = readline("Informe a vida do personagem (max - 1000): ");
                    if($vida > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $defesa = readline("Informe a defesa do personagem (max - 1000): ");
                    if($defesa > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $dano = readline("Informe o dano do personagem (max - 1000): ");
                    if($dano > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $personagem = new PersonagemFogo($nome , $velocidade , $vida , $defesa , $dano);

                    $personagemDAO->inserir($personagem);

                    break;

                case 3:
                   $nome = readline("Informe o nome do personagem: ");

                    $velocidade = readline("Informe a velocidade do personagem(max - 1000): ");
                    if($velocidade > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $vida = readline("Informe a vida do personagem (max - 1000): ");
                    if($vida > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $defesa = readline("Informe a defesa do personagem (max - 1000): ");
                    if($defesa > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $dano = readline("Informe o dano do personagem (max - 1000): ");
                    if($dano > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $personagem = new PersonagemPlanta($nome , $velocidade , $vida , $defesa , $dano);

                    $personagemDAO->inserir($personagem);

                    break;

                case 4:
                    $nome = readline("Informe o nome do personagem: ");

                    $velocidade = readline("Informe a velocidade do personagem(max - 1000): ");
                    if($velocidade > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $vida = readline("Informe a vida do personagem (max - 1000): ");
                    if($vida > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $defesa = readline("Informe a defesa do personagem (max - 1000): ");
                    if($defesa > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $dano = readline("Informe o dano do personagem (max - 1000): ");
                    if($dano > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $personagem = new PersonagemLuz($nome , $velocidade , $vida , $defesa , $dano);

                    $personagemDAO->inserir($personagem);

                    break;

                case 5:
                    $nome = readline("Informe o nome do personagem: ");

                    $velocidade = readline("Informe a velocidade do personagem(max - 1000): ");
                    if($velocidade > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $vida = readline("Informe a vida do personagem (max - 1000): ");
                    if($vida > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $defesa = readline("Informe a defesa do personagem (max - 1000): ");
                    if($defesa > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $dano = readline("Informe o dano do personagem (max - 1000): ");
                    if($dano > 1000){

                        echo "\n\n o valor informado ultrapassa o limite.";
                        break;
                    }

                    $personagem = new PersonagemSombra($nome , $velocidade , $vida , $defesa , $dano);

                    $personagemDAO->inserir($personagem);

                    break;

                default:
                    echo "Tipo inválido!\n";
                    break;
            }


            break;

        case 2:
            //listar personagens

            $personagens = $personagemDAO->listar();
            if($personagens == null){
                echo "\n não tem nenhum personagem para ser listado. \n";

                break;
            }

            foreach ($personagens as $p) {
                echo "\n" . $p . "\n";
            }

            break;

        case 3:

            //buscar personagem
            $id = readline("Informe o ID do personagem: ");

            $personagem = $personagemDAO->buscarId((int) $id);

            if ($personagem) {
                echo "\n" . $personagem . "\n";
            } else {
                echo "Personagem não encontrado!\n";
            }
            break;

        case 4:
            //excluir personagem
            $id = readline("Informe o ID do personagem: ");
            $personagem = $personagemDAO->buscarId(($id));

            $personagem = $personagemDAO->buscarId($id);
            if($personagem != null) {
              
                $personagemDAO->excluir($id);

                echo "Personagem excluído com sucesso!\n";
            
            } else
                echo "Personagem não econtrado!\n"; 

            break;

        case 5:

            $id = readline("Escolha o primeiro personagem (id) : ");
            $p1 = $personagemDAO->buscarId($id);

            $id = readline("Escolha o segundo personagem (id) : ");
            $p2 = $personagemDAO->buscarId($id);

            if($p1 == null or $p2 == null){
                echo "\n um id que não existe foi informado.\n";
                break;
            } elseif($p1 == $p2){
                echo "\n um personagem não pode batalhar com ele mesmo.\n";
                break;
            }
            
            echo "\npersonagem 1 -> " . $p1 . "\n";

            echo "\npersonagem 2 -> " . $p2 . "\n";

            readline("começar batalha (precione enter)");

            $continuar = true;

            do{

                echo " \nvida:\n";
                echo "\n" . $p1->getNome() . ": " . $p1->getVida() .  "|" ."" . $p2->getNome() . ": " . $p2->getVida() . "\n";

                sleep(3);

                echo "\nturno de " . $p1->getNome() . "\n";

                sleep(2);

                $ataque = rand(1 , 10);

                if($ataque >= 5){
                    $p1->atacar($p2);
                } else{
                    $p1->ataqueElemental($p2);
                }

                if($p2->getVida() <= 0){

                    echo "\n " . $p1->getNome() . " venceu a batalha!";
                    $continuar = false ;

                    $personagemDAO->adicionarVitoria($p1->getId());
                    $personagemDAO->adicionarDerrota($p2->getId());
                    break;
                }
                sleep(2);

                echo "\nturno de " . $p2->getNome() . "\n";

                sleep(2);

                $ataque = rand(1 , 10);

                if($ataque >= 5){
                    $p2->atacar($p1);
                } else{
                    $p2->ataqueElemental($p1);
                }

                if($p1->getVida() <= 0){

                    echo "\n " . $p2->getNome() . " venceu a batalha!";
                    $continuar = false ;
                     $personagemDAO->adicionarVitoria($p2->getId());
                    $personagemDAO->adicionarDerrota($p1->getId());
                    break;
                }
                sleep(2);

            } while($continuar);
            break;

        case 0:
            echo "Programa encerrado!\n";
            break;

        default:
            echo "Opção inválida!\n";
    }
} while ($opcao != 0);
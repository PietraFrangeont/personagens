<?php

require_once("Personagem.php");

class PersonagemLuz extends Personagem {

    public function getTipo() {
        return "luz";
    }

    #[Override]
    public function ataqueElemental(Personagem $alvo)
    {
        $ataque = rand(1 , 20) + $this->velocidade;

        $defesa = rand(1,20) + $alvo->defesa ;

        if($defesa >= $ataque){
            echo "\n\n " . $this->nome . " errou o ataque!!" ;
        }
         elseif($alvo->getTipo() != "sombra"){
             echo "\n\n" . $this->nome . "acertou um ataque elemental em " . $alvo->nome . "dando " . $this->dano . "de dano \n\n"; 

             $alvo->vida -= $this->dano ;
        }
        else{
              echo "\n\n" . $this->nome . "acertou um ataque elemental em " . $alvo->nome . " e foi super efetivo!!! dando " . $this->dano * 2 . "de dano \n\n"; 

              $alvo->vida -= $this->dano * 2 ;
        }
    }
}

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

        $defesa = rand(1,20) + $alvo->getDefesa();

        echo "\n" . $this->nome .  " usou ataque elemental!";

        sleep(2);

        echo "\nataque: " . $ataque . "\n";

        echo "\ndefesa: " . $defesa . "\n";

        sleep(3) ;

        if($defesa >= $ataque){
            echo "\n\n " . $this->nome . " errou o ataque!!" ;
        }
         elseif($alvo->getTipo() != "sombra"){
             echo "\n\n" . $this->nome . " acertou um ataque elemental em " . $alvo->getNome() . " dando " . $this->dano . " de dano \n\n"; 

            $alvo->setVida($alvo->getVida() - $this->dano);
        }
        else{
              echo "\n\n" . $this->nome . " acertou um ataque elemental em " . $alvo->getNome() . " e foi super efetivo!!! dando " . $this->dano * 2 . " de dano \n\n"; 

              $alvo->setVida($alvo->getVida() - ($this->dano * 2));
        }
    }
}

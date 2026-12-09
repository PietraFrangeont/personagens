<?php

abstract class Personagem
{

    //Atributos
    protected int $id;
    protected string $nome;
    protected int $velocidade;
    protected int $vida;
    protected int $defesa;
    protected int $dano;
    protected int $vitorias = 0;
    protected int $derrotas = 0;

    //Métodos
    public abstract function getTipo();


    public function __toString()
    {
        $dados = sprintf(
            "%d | %s | %s | vel:%d | vida:%d | def:%d | dano:%d | vitorias:%d | derrotas:%d",
            $this->id,
            $this->getTipo(),
            $this->nome,
            $this->velocidade,
            $this->vida,
            $this->defesa,
            $this->dano,
            $this->vitorias,
            $this->derrotas
        );
        return $dados;
    }

    public function __construct(
    string $nome,
    int $velocidade,
    int $vida,
    int $defesa,
    int $dano
) {
    $this->nome = $nome;
    $this->velocidade = $velocidade;
    $this->vida = $vida;
    $this->defesa = $defesa;
    $this->dano = $dano;
}

    public function atacar(Personagem $alvo)
    {



        $ataque = rand(1, 20) + $this->velocidade;

        $defesa = rand(1, 20) + $alvo->getDefesa();

        echo "\n" . $this->nome .  " usou ataque normal!";

        sleep(2);

        echo "\nataque: " . $ataque . "\n";

        echo "\ndefesa: " . $defesa . "\n";

        sleep(3);

        if ($ataque > $defesa) {

            $alvo->setVida($alvo->getVida() - $this->dano);

            echo "\n\n" . $this->nome . " acertou " . $alvo->getNome() . " dando " . $this->dano . " de dano \n\n";
        } else {

            echo "\n\n " . $this->nome . " errou o ataque!!";
        }
    }

    public abstract function ataqueElemental(Personagem $alvo);

    //GETs e SETs
    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    public function getVelocidade(): int
    {
        return $this->velocidade;
    }

    public function setVelocidade(int $velocidade): self
    {
        $this->velocidade = $velocidade;

        return $this;
    }

    public function getVida(): int
    {
        return $this->vida;
    }

    public function setVida(int $vida): self
    {
        $this->vida = $vida;

        return $this;
    }

    public function getDefesa(): int
    {
        return $this->defesa;
    }

    public function setDefesa(int $defesa): self
    {
        $this->defesa = $defesa;

        return $this;
    }

    public function getDano(): int
    {
        return $this->dano;
    }

    public function setDano(int $dano): self
    {
        $this->dano = $dano;

        return $this;
    }

    public function getVitorias(): int
    {
        return $this->vitorias;
    }

    public function setVitorias(int $vitorias): self
    {
        $this->vitorias = $vitorias;

        return $this;
    }

    public function getDerrotas(): int
    {
        return $this->derrotas;
    }

    public function setDerrotas(int $derrotas): self
    {
        $this->derrotas = $derrotas;

        return $this;
    }
}

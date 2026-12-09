<?php

require_once("modelo/Personagem.php");
require_once("modelo/PersonagemAgua.php");
require_once("modelo/PersonagemFogo.php");
require_once("modelo/PersonagemLuz.php");
require_once("modelo/PersonagemPlanta.php");
require_once("modelo/PersonagemSombra.php");

class PersonagemDAO
{
    public function inserir(Personagem $personagem)
    {

        $sql = "INSERT INTO 
            personagem (nome, velocidade, vida, defesa, dano, tipo, vitorias, derrotas) 
            VALUES (?, ?, ?, ?, ?, ?, 0 , 0)";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);

        $stm->execute(
            [
                $personagem->getNome(),
                $personagem->getVelocidade(),
                $personagem->getVida(),
                $personagem->getDefesa(),
                $personagem->getDano(),
                $personagem->getTipo(),
            ]
        );
    }

    public function listar(): array
    {
        $sql = "SELECT * FROM personagem";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $personagens = $this->mapear($dados);

        return $personagens;
    }

    public function buscarId($id) : ?Personagem
    {
        $sql = "SELECT * FROM personagem WHERE   id = " . $id;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();

        $dados = $stm->fetchAll();

        if (count($dados) == 0) {
            return null;
        }

        $personagens = $this->mapear($dados);
        return $personagens[0];
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM personagem WHERE id = " . $id;
        $conn = Conexao::getConexao();

        $stm = $conn->prepare($sql);
        $stm->execute();
    }

    public function adicionarVitoria(int $id)
{
    $sql = "UPDATE personagem SET vitorias = vitorias + 1 WHERE id = " .  $id;

    $conexao = Conexao::getConexao();
    $stm = $conexao->prepare($sql);
    $stm->execute();
}

    public function adicionarDerrota(int $id)
{
    $sql = "UPDATE personagem SET derrotas = derrotas + 1 WHERE id =" . $id;

    $conexao = Conexao::getConexao();
    $stm = $conexao->prepare($sql);
    $stm->execute();
}



    private function mapear(array $dados): array
    {

        $personagens = [];

        foreach ($dados as $d) {
            $tipo = $d["tipo"];
            $personagem = null;

            switch ($tipo) {

                case "agua":
                    $personagem = new PersonagemAgua("",0 , 0 , 0 , 0  );

                    $personagem->setId($d["id"]);
                    $personagem->setNome($d["nome"]);
                    $personagem->setVelocidade($d["velocidade"]);
                    $personagem->setVida($d["vida"]);
                    $personagem->setDefesa($d["defesa"]);
                    $personagem->setDano($d["dano"]);
                    $personagem->setVitorias($d["vitorias"]);
                    $personagem->setDerrotas($d["derrotas"]);

                    array_push($personagens, $personagem);

                    break;

                case "fogo":
                    $personagem = new PersonagemFogo("",0 , 0 , 0 , 0  );

                    $personagem->setId($d["id"]);
                    $personagem->setNome($d["nome"]);
                    $personagem->setVelocidade($d["velocidade"]);
                    $personagem->setVida($d["vida"]);
                    $personagem->setDefesa($d["defesa"]);
                    $personagem->setDano($d["dano"]);
                    $personagem->setVitorias($d["vitorias"]);
                    $personagem->setDerrotas($d["derrotas"]);

                    array_push($personagens, $personagem);

                    break;

                case "planta":
                    $personagem = new PersonagemPlanta("",0 , 0 , 0 , 0  );

                    $personagem->setId($d["id"]);
                    $personagem->setNome($d["nome"]);
                    $personagem->setVelocidade($d["velocidade"]);
                    $personagem->setVida($d["vida"]);
                    $personagem->setDefesa($d["defesa"]);
                    $personagem->setDano($d["dano"]);
                    $personagem->setVitorias($d["vitorias"]);
                    $personagem->setDerrotas($d["derrotas"]);

                    array_push($personagens, $personagem);

                    break;

                case "luz":
                    $personagem = new PersonagemLuz("",0 , 0 , 0 , 0  );

                    $personagem->setId($d["id"]);
                    $personagem->setNome($d["nome"]);
                    $personagem->setVelocidade($d["velocidade"]);
                    $personagem->setVida($d["vida"]);
                    $personagem->setDefesa($d["defesa"]);
                    $personagem->setDano($d["dano"]);
                    $personagem->setVitorias($d["vitorias"]);
                    $personagem->setDerrotas($d["derrotas"]);

                    array_push($personagens, $personagem);

                    break;

                case "sombra":
                    $personagem = new PersonagemSombra("",0 , 0 , 0 , 0  );

                    $personagem->setId($d["id"]);
                    $personagem->setNome($d["nome"]);
                    $personagem->setVelocidade($d["velocidade"]);
                    $personagem->setVida($d["vida"]);
                    $personagem->setDefesa($d["defesa"]);
                    $personagem->setDano($d["dano"]);
                    $personagem->setVitorias($d["vitorias"]);
                    $personagem->setDerrotas($d["derrotas"]);

                    array_push($personagens, $personagem);

                    break;

                default:
                    continue;
            }
        }

        return $personagens;
    }
}

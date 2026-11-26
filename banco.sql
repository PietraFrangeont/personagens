CREATE DATABASE jogo;
USE jogo;

CREATE TABLE personagem (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(50) NOT NULL,
    velocidade INT NOT NULL,
    vida       INT NOT NULL,
    defesa     INT NOT NULL,
    dano       INT NOT NULL,
    tipo       ENUM('fogo','agua','planta','luz','sombra') NOT NULL,
    vitorias   INT NOT NULL DEFAULT 0,
    derrotas   INT NOT NULL DEFAULT 0
);

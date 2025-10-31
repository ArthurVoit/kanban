CREATE DATABASE kanban_db;

USE kanban_db;

CREATE TABLE usuario(
    id_usuario INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    nome_usuario VARCHAR(45) NOT NULL,
    email_usuario VARCHAR(45) NOT NULL
);

CREATE TABLE tarefas(
    id_tarefas INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    fk_usuario INT NOT NULL,
    descricao_tarefas VARCHAR(200) NOT NULL,
    nome_setor VARCHAR(45) NOT NULL,
    prioridade ENUM('baixa', 'média', 'alta'),
    cadastro_tarefas DATE NOT NULL,
    status_tarefas ENUM('a fazer', 'fazendo', 'feito')
    FOREIGN KEY (fk_usuario) REFERENCES usuario(id_usuario)
);




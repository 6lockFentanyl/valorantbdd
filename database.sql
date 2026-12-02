
CREATE DATABASE IF NOT EXISTS valorant_database
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE valorant_database;

CREATE TABLE IF NOT EXISTS agentes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL,
    nacionalidade VARCHAR(60) NOT NULL,
    classe VARCHAR(30) NOT NULL,
    habilidade_basica VARCHAR(100) NOT NULL,
    habilidade_assinatura VARCHAR(100) NOT NULL,
    ultimate VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS mapas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL,
    temporada VARCHAR(30) NOT NULL,
    em_rotacao BOOLEAN NOT NULL DEFAULT TRUE
);

INSERT INTO mapas (nome, temporada, em_rotacao)
VALUES
    ('Ascent', '2026', TRUE),
    ('Bind', '2026', TRUE),
    ('Haven', '2026', TRUE),
    ('Split', '2026', TRUE),
    ('Lotus', '2026', FALSE),
    ('Sunset', '2026', FALSE);

INSERT INTO agentes
    (nome, nacionalidade, classe, habilidade_basica,
     habilidade_assinatura, ultimate)
VALUES
    ('Jett', 'Coreia do Sul', 'Duelista',
     'Corrente Ascendente', 'Erupção das Brumas', 'Tormenta de Aço'),

    ('Sage', 'China', 'Sentinela',
     'Orbe de Lentidão', 'Orbe Curativo', 'Ressurreição'),

    ('Omen', 'Desconhecida', 'Controlador',
     'Paranoia', 'Manto Sombrio', 'Salto das Sombras'),

    ('Sova', 'Rússia', 'Iniciador',
     'Drone Coruja', 'Flecha Rastreadora', 'Fúria do Caçador');

-- Tabela usuarios
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  foto VARCHAR(255),
  data_nascimento DATE,
  genero ENUM('feminino','masculino','outro') DEFAULT 'outro',
  data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela posts
CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  conteudo TEXT NOT NULL,
  curtidas INT DEFAULT 0,
  data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP,
  KEY usuario_id (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela curtidas_reais
CREATE TABLE IF NOT EXISTS curtidas_reais (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  post_id INT NOT NULL,
  data_curtida DATETIME DEFAULT CURRENT_TIMESTAMP,
  KEY usuario_id (usuario_id),
  KEY post_id (post_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela seguidores
CREATE TABLE IF NOT EXISTS seguidores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  seguidor_id INT NOT NULL,
  seguido_id INT NOT NULL,
  data_seguindo DATETIME DEFAULT CURRENT_TIMESTAMP,
  KEY seguidor_id (seguidor_id),
  KEY seguido_id (seguido_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela imagens_perfil
CREATE TABLE IF NOT EXISTS imagens_perfil (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  caminho VARCHAR(255) NOT NULL,
  data_upload DATETIME DEFAULT CURRENT_TIMESTAMP,
  KEY usuario_id (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Foreign keys de posts
ALTER TABLE posts
ADD CONSTRAINT posts_ibfk_1
FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
ON DELETE CASCADE ON UPDATE CASCADE;

-- Foreign keys de curtidas_reais
ALTER TABLE curtidas_reais
ADD CONSTRAINT curtidas_reais_ibfk_1
FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
ON DELETE CASCADE;

ALTER TABLE curtidas_reais
ADD CONSTRAINT curtidas_reais_ibfk_2
FOREIGN KEY (post_id) REFERENCES posts(id)
ON DELETE CASCADE;

-- Foreign keys de seguidores
ALTER TABLE seguidores
ADD CONSTRAINT seguidores_ibfk_1
FOREIGN KEY (seguidor_id) REFERENCES usuarios(id)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE seguidores
ADD CONSTRAINT seguidores_ibfk_2
FOREIGN KEY (seguido_id) REFERENCES usuarios(id)
ON DELETE CASCADE ON UPDATE CASCADE;

-- Foreign keys de imagens_perfil
ALTER TABLE imagens_perfil
ADD CONSTRAINT imagens_perfil_ibfk_1
FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
ON DELETE CASCADE;

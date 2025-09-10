CREATE DATABASE db_teste2;

USE db_teste2;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  telefone VARCHAR(20),
  email VARCHAR(100),
  data_nascimento DATE,
  estado_civil VARCHAR(20)
);

INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome1', '119000011', NULL, '1977-07-10', 'solteiro');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome2', NULL, 'email33@exemplo.com', '1991-02-18', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome3', '119000008', 'email35@exemplo.com', '1970-03-05', 'viuvo');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome4', NULL, 'email28@exemplo.com', '1990-04-02', 'solteiro');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome5', NULL, 'email6@exemplo.com', NULL, 'viuvo');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome6', '119000014', 'email7@exemplo.com', '1989-11-14', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome7', '119000007', 'email37@exemplo.com', '1980-02-28', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome8', '119000004', 'email18@exemplo.com', NULL, NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome9', '119000018', 'email32@exemplo.com', NULL, NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome10', '119000028', 'email34@exemplo.com', NULL, 'solteiro');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome11', '119000026', NULL, '2000-11-05', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome12', NULL, 'email18@exemplo.com', '1985-01-24', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome13', '119000032', 'email15@exemplo.com', '1976-12-16', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome14', NULL, 'email14@exemplo.com', '1998-11-25', 'divorciado');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome15', '119000018', NULL, '1987-09-11', 'casado');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome16', '119000019', NULL, NULL, NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome17', '119000005', 'email34@exemplo.com', '2000-03-03', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome18', NULL, 'email18@exemplo.com', '1976-11-23', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome19', '119000024', NULL, NULL, 'divorciado');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome20', NULL, 'email13@exemplo.com', '1973-12-29', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome21', '119000031', 'email28@exemplo.com', '1973-11-30', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome22', '119000039', NULL, '1991-02-03', 'divorciado');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome23', '119000037', 'email39@exemplo.com', '1992-02-13', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome24', NULL, 'email30@exemplo.com', '1996-12-14', 'divorciado');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome25', NULL, 'email12@exemplo.com', NULL, 'divorciado');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome26', NULL, 'email17@exemplo.com', '1990-11-24', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome27', NULL, NULL, '1972-07-16', 'divorciado');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome28', '119000031', 'email8@exemplo.com', '1970-06-20', 'casado');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome29', NULL, 'email15@exemplo.com', '1971-06-02', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome30', '119000006', 'email17@exemplo.com', NULL, NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome31', '119000037', NULL, NULL, NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome32', '119000012', NULL, '1970-03-21', 'divorciado');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome33', '119000003', 'email27@exemplo.com', '1996-04-14', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome34', '119000010', 'email17@exemplo.com', '1975-06-14', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome35', NULL, 'email40@exemplo.com', '1977-09-26', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome36', '119000001', 'email37@exemplo.com', '1997-08-07', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome37', NULL, 'email8@exemplo.com', '1970-02-27', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome38', '119000026', 'email21@exemplo.com', NULL, 'divorciado');
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome39', '119000030', NULL, '1996-08-30', NULL);
INSERT INTO usuarios (nome, telefone, email, data_nascimento, estado_civil) VALUES ('Nome40', '119000038', NULL, NULL, NULL);

ALTER TABLE usuarios ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP, ADD COLUMN updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, ADD COLUMN logs TEXT;
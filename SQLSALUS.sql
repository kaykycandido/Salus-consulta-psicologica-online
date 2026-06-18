CREATE DATABASE SALUS
GO
use SALUS
GO
set dateformat DMY
GO
create table Funcionarios(
idAdm int primary key IDENTITY ,
nome varchar(100),
dataNasc date,
email varchar(50),
senha varchar(60),
fotoF varbinary(max)
)

create table Escola(
idEscola int primary key IDENTITY ,
nome varchar(100),
cnpj varchar(14)
)

create table Aluno(
idAluno int primary key IDENTITY,
idEscola int foreign key references Escola(idEscola),
nomeAluno varchar(100),
sobrenome varchar(20),
nomeSocial varchar(40),
cpf varchar(11),
dataNasc date,
genero varchar(16),
telefone varchar(18),
email varchar(50),
senha varchar(60),
statusAln varchar(2),
fotoPerfil varchar(255),
fotoA varbinary(max)
)
-- A - ATIVO
-- I - INATIVO
-- AN - ANALISE

create table Psicologo(
idPsicologo int primary key IDENTITY,
nome varchar (100),
crp varchar(8),
cpf varchar(11),
telefone varchar(18),
datanasc date,
genero varchar(16),
email varchar(50),
senha varchar(60),
statusPsi varchar(2),
fotoPerfil varchar(255),
fotoP varbinary(max)
)

create table Horarios(
idPsi int foreign key references Psicologo(idPsicologo),
idHorario int primary key identity,
datasDisponiveis date,
hDisponiveis time(0),
sttsHorario varchar(2),
unique(idPsi, datasDisponiveis, hDisponiveis) --IMPEDES QUE UM PSI CADASTRE HORARIOS IGUAIS
)

/*D - Disponivel
  A- Agendado
*/

/*ao inserir o cadastro do aluno e do psicologo, devo inserir nessa tabela tbm*/
create table Consulta( 
idConsulta int primary key IDENTITY ,
idAluno int foreign key references Aluno(idAluno), 
idPsicologo int foreign key references Psicologo(idPsicologo), 
idHorario int foreign key references Horarios(idHorario),
linkConsulta varchar(255),
duracao time(0),
sttsConsulta varchar(2),
unique(idConsulta,idHorario)
)

/*
P - PENDENTE
CF -CONFIRMADA
CC -CONCLUIDA
CL - CANCELADA

*/
create table TipoHumor(
idHumor int primary key identity,
humor varchar(15),
)

create table HumorD(
idAluno int foreign key references Aluno(idAluno),
dataH date,
idHumor int foreign key references tipoHumor(idHumor),
descricao varchar(255)
)

CREATE TABLE Historico
(
    idHistorico INT PRIMARY KEY IDENTITY,
    acao VARCHAR(255),
    dataHora DATETIME
)

SELECT * FROM Funcionarios;
SELECT * FROM Escola;
SELECT * FROM Aluno;
SELECT * FROM Psicologo;
SELECT * FROM Horarios;
SELECT * FROM Consulta;
SELECT * FROM TipoHumor;
SELECT * FROM HumorD;

--DUVIDA: Se será necessario guardar o endereço completo do usuário(bairro, cidade, estado)


INSERT INTO Funcionarios (nome, dataNasc, email, senha)
VALUES (
    'João Silva',
    '2000-05-15',
    'joao@email.com',
    '123456'
);
/* ============================
   ESCOLAS
============================ */

INSERT INTO Escola(nome, cnpj)
VALUES
('ETEC São Paulo', '12345678000199'),
('ETEC Zona Leste', '98765432000188');


/* ============================
   ALUNOS
============================ */

INSERT INTO Aluno(
    idEscola,
    nomeAluno,
    sobrenome,
    nomeSocial,
    cpf,
    dataNasc,
    genero,
    telefone,
    email,
    senha,
    statusAln,
    fotoPerfil,
    fotoA
)
VALUES
(
    1,
    'Lucas',
    'Silva',
    'Luquinhas',
    '12345678901',
    '2005-08-15',
    'M',
    '11999998888',
    'lucas@gmail.com',
    '123456',
    'A',
    NULL,
    NULL
),
(
    1,
    'Maria',
    'Oliveira',
    NULL,
    '98765432100',
    '2006-03-10',
    'F',
    '11977776666',
    'maria@teste.com',
    '123456',
    'A',
    NULL,
    NULL
),
(
    2,
    'Ana',
    'Souza',
    NULL,
    '11122233344',
    '2004-11-20',
    'F',
    '11955554444',
    'ana@gmail.com',
    '123456',
    'A',
    NULL,
    NULL
);


/* ============================
   PSICÓLOGOS
============================ */

INSERT INTO Psicologo(
    nome,
    crp,
    cpf,
    telefone,
    dataNasc,
    genero,
    email,
    senha,
    statusPsi,
    fotoPerfil,
    fotoP
)
VALUES
(
    'Isabella Lima',
    '12345678',
    '11111111111',
    '11988887777',
    '1988-05-20',
    'F',
    'isa@gmail.com',
    '123456',
    'A',
    NULL,
    NULL
),
(
    'Fernanda Lima',
    '87654321',
    '22222222222',
    '11966665555',
    '1990-09-12',
    'F',
    'fernanda@salus.com',
    '123456',
    'A',
    NULL,
    NULL
);


/* ============================
   HORÁRIOS DISPONÍVEIS
============================ */

INSERT INTO Horarios(
    idPsi,
    datasDisponiveis,
    hDisponiveis,
    sttsHorario
)
VALUES
(1, '2026-06-22', '09:00', 'D'),
(1, '2026-06-22', '10:00', 'D'),
(1, '2026-06-25', '14:00', 'D'),
(3, '2026-06-29', '08:00', 'D'),
(2, '2026-06-27', '09:00', 'D'),
(2, '2026-06-28', '15:00', 'D');


/* ============================
   CONSULTAS
============================ */

INSERT INTO Consulta(
    idAluno,
    idPsicologo,
    idHorario,
    linkConsulta,
    duracao,
    sttsConsulta
)
VALUES
(
    1,
    1,
    1,
    'https://exemplo.com/abc-defg-hij',
    '00:50',
    'A'
),
(
    4,
    2,
    4,
    'https://exemplo.com/xyz-abcd-efg',
    '00:50',
    'CC'
);

INSERT INTO tipoHumor VALUES ('Muito Feliz');
INSERT INTO tipoHumor VALUES ('Feliz');
INSERT INTO tipoHumor VALUES ('Normal');
INSERT INTO tipoHumor VALUES ('Triste');
INSERT INTO tipoHumor VALUES ('Muito Triste');

SELECT * FROM Escola;
SELECT * FROM Aluno;
SELECT * FROM Consulta;
SELECT * FROM Horarios;
SELECT * FROM Psicologo;
-------------------------------
SELECT * FROM Funcionarios;
SELECT * FROM TipoHumor;
SELECT * FROM HumorD;
------------------------------------------------------------------
SELECT * 
FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_TYPE = 'BASE TABLE';

------------------------------------------------------------------
update Psicologo set statusPsi='A' where idPsicologo=6

update Horarios set sttsHorario='D' 
select *  from Aluno where cpf=12345678901 OR email= 'kaykycandido0@gmail.com'

drop database SALUS

delete from Consulta where sttsConsulta='CL'

insert into Escola(nome,cnpj) values('E.E.M.Pequenos Brilhantes',11111111111)


select DateDiff(Year,dataNasc,getDate()) as idade from Aluno where sobrenome='Bento'

select count(idPsicologo) as consultas from Consulta where idPsicologo=1

update  Horarios h set h.sttsHorario INNER JOIN Consulta c On h.idPsi=c.idPsicologo where idConsulta=67 and sttsHorario='A';

select p.nome,h.hDisponiveis,datasDisponiveis ,c.linkConsulta,sttsConsulta from Consulta c INNER JOIN Psicologo p ON p.idPsicologo=c.idPsicologo INNER JOIN Horarios h  ON h.idHorario=c.idHorario where idAluno=4

select p.*, h.hDisponiveis,datasDisponiveis from Horarios h INNER JOIN Psicologo p ON h.idPsi=p.idPsicologo where statusPsi='A'


select c.*, h.datasDisponiveis from Consulta c INNER JOIN Horarios h ON c.idHorario=h.idHorario where idAluno=2

select count(sttsConsulta) as nConsultas from Consulta where idAluno=4 and sttsConsulta='CC'

select p.*,DateDiff(Year,dataNasc,getDate()) as idade, h.* from Psicologo p INNER JOIN Horarios h ON p.idPsicologo=h.idPsi where idPsicologo=1 and sttsHorario='D';

update Consulta set linkConsulta=NULL 

select count(sttsConsulta) as consultasCC from Consulta where sttsConsulta='CC' and count(sttsConsulta) as consultasCC from Consulta where sttsConsulta='CC'

EXEC sp_rename 'Funcionarios.idFunc', 'idAdm', 'COLUMN';

select a.nomeAluno as emailAluno, p.nome as emailPsi from Consulta c INNER JOIN Aluno a ON a.idAluno = c.idAluno INNER JOIN Psicologo p ON p.idPsicologo = c.idPsicologo where idConsulta=86
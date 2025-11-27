create database Gymhub;
use Gymhub;

create table usuario(
id_usuario int not null auto_increment primary key,
nome_usuario varchar(100),
peso decimal(10,3),
altura decimal(10,2),
sexo varchar(100),
idade varchar(10),
objetivo VARCHAR(100)
);
 
create table cadastro(
id_cadastro int not null auto_increment primary key,
email_usuario varchar(100),
senha_usuario varchar(50)
);

create table objetivo(
id_objetivo int not null auto_increment primary key,
nome_objetivo varchar(100),
descricao_objetivo varchar(200),
id_usuario int not null,
foreign key (id_usuario) references usuario(id_usuario)
);

create table treino(
id_treino int not null auto_increment primary key,
nome_treino varchar(100),
descricao_treino varchar(200),
id_usuario int not null,
foreign key (id_usuario) references usuario(id_usuario)
);

create table kcal_diaria(
id_kcal_diaria int not null auto_increment primary key,
tipo_alimento varchar(100),
calorias decimal(10,3),
quantidade varchar(100),
hora time,
total_kcal decimal(10,3)
);

create table historico(
id_historico int not null auto_increment primary key,
nome_historico varchar(100),
id_usuario int not null,
nome_usuario varchar(100),
id_objetivo int not null,
nome_objetivo varchar(100),
id_treino int not null,
nome_treino varchar(100),
id_kcal_diaria int not null,
foreign key (id_usuario) references usuario(id_usuario),
foreign key (id_objetivo) references objetivo(id_objetivo),
foreign key (id_treino) references treino(id_treino),
foreign key (id_kcal_diaria) references kcal_diaria(id_kcal_diaria)
);

show tables;
select*from objetivo;
select*from usuario;
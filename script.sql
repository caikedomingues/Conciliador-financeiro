

create database conciliador;

use conciliador;

create table documentos(

	id int primary key auto_increment,
    data_execucao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    caminho_extrato varchar(255) NOT NULL,
    caminho_relatorio varchar(255) NOT NULL,
    status varchar(255) Default "Processando"

)charset='utf8';

delete from documentos;
SELECT * FROM documentos;
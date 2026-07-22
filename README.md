# Conciliador financeiro
automação que ira checar se os dados de vendas presentes em planilhas realmente existem no banco de dados. Basicamente, O departamento financeiro de uma empresa recebe diariamente um extrato bancário (em .csv) e um relatório do sistema interno de vendas (em .xlsx). O sistema deverá cruzar os dados
e checar se todas as vendas que o sistema diz que 
aconteceram realmente cairam no banco.

                    Funcionalidades do sistema: 

-> O sistema deverá ter uma tela de inserção de arquivos csv e xlsx.

-> O sistema deverá verificar se a extensão do arquivo é um csv antes de
inserir o caminho no banco. 

-> O sistema deverá verificar se a extensão do arquivo é xlsx antes de inserir o caminho no banco.

-> O sistema deverá verificar se o registro ja existe no sistema antes de iniciar a inserção.

-> O sistema deverá percorrer os caminhos armazenados no banco com o objetivo de comparar o id de cada relatório com o id de extrato.

-> Após a comparação, o sistema deverá gerar um arquivo xlsx que contém as divergências encontradas 

-> A planilha deve conter o tipo de divergência, sendo:

    critica: Venda registrada no sistema (relatório), mas não há extrato que 
    comprove a transação

    atenção: Ha um extrato de pagamento, mas não há registro dessa venda
    no sistema (relatório) 

    Observação: O que estiver correto não deverá aparecer no arquivo de
    divergências.


-> O sistema deverá atualizar o status do registro no banco de dados com:

    Sucesso: Não há erros no registro

    Erro: Indica que ha divergência no registro

    Observação: Por padrão, o status terá como valor padrão "processando",
    que indica que o registro ainda não foi avaliado pela automação.
    
                    Ferramentas Utilizadas

SQL: Ira criar o banco de dados que contém os caminhos de arquivos

Python: Ira conter o script e as bibliotecas necessárias para a automação

PHP: Ira conter a interface de envio de arquivos e será responsavel por
enviar os arquivos para o banco de dados

                    Bibliotecas utilizadas
openpyxl: Ira criar as planilhas de divergências

pandas: Ira acessar os dados presentes nos extratos e relatorios (csv e xlsx)

os: Biblioteca que ira criar a pasta que contém os relatórios de divergência

dotenv: Biblioteca que irá acessar as variáveis de ambiente que contém as credenciais do
banco de dados.

mysql.connector: Biblioteca que possibilitara que o python acesse e manipule o banco de dados
que contém os caminhos de cada arquivo registrado.

datetime: Biblioteca que utilizamos para coletar a data e a hora da criação dos arquivos de divergência. 
Dessa forma, evitamos conflitos na criação de arquivos, já que não teremos a criação de nomes repetidos.


                    pastas e arquivos do sistema

classes: Ira conter a classe de conexão com o banco de dados (Banco.php) e a
classe de Documentos(Documento.php)

uploads: Ira conter os arquivos escolhidos pelo usuário. Essa pasta será
responsável por conter os arquivos que serão enviados para o banco.

relatórios: Pasta que contem os relatorios que o usuário irá enviar ao
banco

extratos: contém os extratos que o usuário enviará ao banco

index.php: Tela de upload de arquivos

                    Classes do Sistema

Banco.php: Ira conter o método de conexão com o banco de dados

Documento.php: Ira conter os atributos e métodos de manipulação das
planilhas que serão enviadas ao banco.

config.php: Ira conter as credenciais do banco de dados (Esse arquivo será adicionado ao gitignore por motivos de segurança).



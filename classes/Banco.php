
 
<?php

    # Essa classe será responsável por realizar a conexão com o banco de
    # dados

   class Banco{
            
        # Método que irá realizar a conexão
        public function conectar(){

            # Ira importar no código o arquivo que contém as variáveis de
            # ambiente com credenciais.
            require_once 'config.php';

            # Ira conter o host do banco do dados (endereço do servidor).
            $host = $_ENV['HOST'];

            # Irá conter o nome do banco
            $nome_banco = 'conciliador';

            # Ira conter o usuário do banco de dados
            $usuario = 'root';

            # Ira conter a senha de acesso do banco de dados.
            $senha = $_ENV['SENHA'];

            # Irá capturar os possiveis erro de execução do código
            try{

                # Instância da classe PDO que tem como objetivo usar as nossas
                # credenciais para se conectar ao banco de dados. Ela recebe como
                # argumento o link de conexão ao banco
                $conexao = new PDO("mysql:host=$host;dbname=$nome_banco;charset=utf8", $usuario, $senha);

                # Configura a classe PDO para lançar exceções em caso de erros
                # de SQL.
                $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                # Define o modo de busca padrão para array associativo (que permite acessar valores através do nome) que irá facilitar
                # a leitura dos dados futuramente.
                $conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                
                # Retorno da conexão com o banco de dados
                return $conexao;


            }catch(PDOException $erro){

                # Bloco que irá lidar com erros relacionados a conexão com
                # o banco de dados.
                die("Erro ao conectar o banco de dados: ".$erro->getMessage());

            }

        }

   }
?>
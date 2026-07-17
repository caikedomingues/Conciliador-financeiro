

<?php
    
    # Classe que ira conter os métodos e atributos que lidam com o envio
    # de arquivos ao banco de dados 
    class Documento{

        # Variável privada que irá conter a conexão com o banco de dados.  
        private $pdo;

        # Variável que irá conter o caminho do extrato enviado pelo usuário.    
        private string $caminho_extrato;

        # Variável que irá conter o caminho do relatório enviado peli usuário
        private string $caminho_relatorio;

        # Construtor da classe Documento que tem como objetivo inicializar
        # variáveis.
        public function __construct($conexao){

            # Irá receber a nossa conexão com o banco de dados que possibilitara o envio de arquivos ao banco
            $this->pdo = $conexao;
        }

        
        # Encapsulamento: Processo de proteção de acesso a variáveis. Essa
        # etapa é realizada através da criação de métodos que possibilitam
        # que o usuário interaja com as variáveis sem ter um contato direto
        # com elas.

        # setters: Métodos que irão possibilitar que o usuário atribua valores a variáveis

        # getters: Método que irá armazenar os valores atribuidos pelos usuários.
        public function setCaminhoExtrato($caminho_extrato){

            $this->caminho_extrato = $caminho_extrato;

        }

        public function getCaminhoExtrato(){

            return $this->caminho_extrato;
        }

        public function setCaminhoRelatorio($caminho_relatorio){

            $this->caminho_relatorio = $caminho_relatorio;
        }

        public function getCaminhoRelatorio(){

            return $this->caminho_relatorio;
        }


        # Método que irá permitir que o usuário envie arquivos ao sistema. 
        public function enviarArquivos(){

            # Ira conter o arquivo csv (extrato)inserido pelo usuário no index
            $extrato = $this->getCaminhoExtrato();

            # Ira conter o arquivo xlsx (relatório da equipe de vendas) que
            # sera inserido pelo usuário no index.
            $relatorio = $this->getCaminhoRelatorio();

            # Ira capturar possiveis erros de execução do bloco de código.
            try{

                # Nessa etapa, vamos verificar se os dados inseridos já 
                # existem no nosso banco de dados.

                # Ira conter o comando de consulta dos dados que irá verificar se o arquivo inserido ja existe no sistema.
                $consulta = "SELECT id FROM documentos WHERE caminho_extrato = :extrato AND caminho_relatorio = :relatorio";
                
                # Permite que todas as instruções inseridas após a execução
                # do comando sejam interpretadas como texto. Dessa forma, 
                # evitaremos a injeção de SQL com comandos maliciosos
                $busca = $this->pdo->prepare($consulta);

                # Esses bindvalue irão substituir os rótulos definidos no comando pelos valores que serão enviados ao banco
                $busca->bindValue(':extrato', $extrato);

                $busca->bindValue(':relatorio', $relatorio);

                # Ira executar o comando de consulta.
                $busca->execute();

                # Ira usar o rowCount que tem como objetivo contar as linhas
                # encontradas na consulta.
                if($busca->rowCount() > 0){

                    # Caso essa condição seja verdadeira, ou seja, se houver
                    # algum registro no sistema, vamos usar o die que encerra
                    # a execução do sistema e irá imprimir essa mensagem
                    die("Esse registro já existe no sistema");

                }else{

                    try{

                          if(str_ends_with($extrato, '.csv') and str_ends_with($relatorio, '.xlsx')){

                                 move_uploaded_file($_FILES['extrato']['tmp_name'], $extrato);

                                 move_uploaded_file($_FILES['relatorio']['tmp_name'], $relatorio);

                                 $insercao = "INSERT INTO documentos(caminho_extrato, caminho_relatorio) VALUES(:extrato, :relatorio)";

                                 $executa_insercao = $this->pdo->prepare($insercao);

                                $executa_insercao->bindValue(':extrato', $extrato);

                                $executa_insercao->bindValue(':relatorio',$relatorio);

                                $executa_insercao->execute();

                            echo "Arquivos enviados com sucesso";



                       }else{

                           die("Os arquivos devem conter as extensões csv e xlsx");
                       }

                    }catch(PDOException $erro){

                        die("Não foi possivel enviar o arquivo: ".$erro->getMessage());
                    }
                }

            }catch(PDOException $erro){

                die("Falha, não foi possivel verificar a existência do arquivo");
            }


        }
    }
?>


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

        # getters: Método que irá retornar os valores atribuidos pelos usuários.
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
                
                # Permite que todas os valores inseridos após a execução
                # do comando sejam interpretadas como texto. Dessa forma, 
                # evitaremos a injeção de SQL com comandos maliciosos.
                # Basicamente ele ira enviar o comando e depois "trancará" o envio
                # de consultas e so ira inserir os valores da inserção.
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
                    # a execução do sistema e irá imprimir essa mensagem.
                    die("Esse registro já existe no sistema");

                }else{

                    # Caso o registro ainda não exista no banco de dados do
                    # sistema, vamos iniciar o processo de coleta dos dados
                    # passados nos setters (que serão definidos no index.php)
                    # e inseri-los no banco de dados.

                    # O try ira inspecionar o bloco com o objetivo de capturar possiveis erros de execução.
                    try{

                        # Nessa etapa o if irá verificar se o fim do nome do arquivo contém as extensões csv e xlsx.
                        # Dessa forma, poderemos verificar se a extensão do arquivo enviado está correto. Para realizar
                        # essa verificação, vamos usar a função nativa do PHP str_ends_with que tem como objetivo
                        # retornar um valor booleano que indica se uma string possui um determinado caractere no
                        # seu final. Ela recebe como argumento o valor que será verificado (o caminho do nosso arquivo: $extrato e $relatorio)
                        # e o caractere final que esta sendo procurado (as extensões csv e xlsx).
                          if(str_ends_with($extrato, '.csv') and str_ends_with($relatorio, '.xlsx')){
                                # Se essa condição for verdadeira vamos iniciar o processo de transferencia dos arquivos
                                # para a pasta que ira conter os arquivos enviados para o banco.

                                # move_uploaded_file: Função nativa do PHP que tem como objetivo realizar a transferência de arquivos
                                # através de caminhos passados como argumento.

                                # $_FILES[]: Variável global que contém os atributos dos arquivos acessados.

                                # 'extrato'/'relatorio': nome do campo que contém as informações dos arquivos acessados.

                                # tmp_name: Pasta temporaria que representa o caminho que o arquivo enviado esta presente
                                # no momento.

                                # $_FILES['extrato']['tmp_name']: Caminho atual completo que será passado como argumento do move_
                                # uploaded_file. 

                                # $extrato/$relatorio: Caminho de destino da transferência (Pasta uploads que contém os arquivos enviados ao banco).
                                 move_uploaded_file($_FILES['extrato']['tmp_name'], $extrato);

                                 move_uploaded_file($_FILES['relatorio']['tmp_name'], $relatorio);
                                
                                 # Ira conter o comando de inserção dos dados.
                                 $insercao = "INSERT INTO documentos(caminho_extrato, caminho_relatorio) VALUES(:extrato, :relatorio)";
                                
                                 # Ira garantir que tudo que seja executado após o comando seja considerado como texto. 
                                 # Dessa forma, iremos garantir que um hacker não adicione um script malicioso no
                                 # banco de dados.
                                 $executa_insercao = $this->pdo->prepare($insercao);
                                
                                 # Os bindValue irão substituir os rótulos do comando pelos valores que serão
                                 # enviados
                                 $executa_insercao->bindValue(':extrato', $extrato);

                                 $executa_insercao->bindValue(':relatorio',$relatorio);
                                
                                # Irá executar o comando de inserção dos dados.
                                 $executa_insercao->execute();

                            # Mensagem de sucesso.
                            echo "Arquivos enviados com sucesso";



                       }else{

                            # Caso as extensões estejam incorretas, vamos dar um die que encerra a execução do sistema
                            # e imprimi a seguinte mensagem.
                           die("Os arquivos devem conter as extensões csv e xlsx");
                       }

                    }catch(PDOException $erro){

                        # Ira tratar erros relacionados ao envio dos dados.
                        # Caso haja erro, usaremos o die que imprimi a mensagem que explica o erro.
                        die("Não foi possivel enviar o arquivo: ".$erro->getMessage());
                    }
                }

            }catch(PDOException $erro){

                # Ira tratar erros relacionados a consulta dos dados
                die("Falha, não foi possivel verificar a existência do arquivo".$erro->getMessage());
            }


        }
    }
?>
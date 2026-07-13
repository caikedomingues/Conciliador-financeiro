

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

            # 
            $this->pdo = $conexao;
        }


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


        public function enviarArquivos(){

            $extrato = $this->getCaminhoExtrato();

            $relatorio = $this->getCaminhoRelatorio();

            try{

                $consulta = "SELECT id FROM documentos WHERE caminho_extrato = :extrato AND caminho_relatorio = :relatorio";

                $busca = $this->pdo->prepare($consulta);

                $busca->bindValue(':extrato', $extrato);

                $busca->bindValue(':relatorio', $relatorio);

                $busca->execute();

                if($busca->rowCount() > 0){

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
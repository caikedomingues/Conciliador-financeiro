

<?php
     
    class Documento{

        private $pdo;

        private string $caminho_extrato;

        private string $caminho_relatorio;

        public function __construct($conexao){

            $this->pdo = $conexao;
        }


        public function setCaminhoExtrato($caminho_extrato){

            $this->caminho_extrato = $caminho_extrato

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

        public function enviarArquivos(array $caminhos){


            $extrato = getCaminhoExtrato()


        }

    }


?>
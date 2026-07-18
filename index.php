


<?php
    # Nessa etapa, vamos iniciar as instâncias de classe, coleta de 
    # arquivos e processamento do formulário.

    # Ira importar as classes no arquivo.
    require_once 'classes/Banco.php';

    require_once 'classes/Documento.php';

    # Ira verificar se o tipo de requisição enviada ao servidor é do
    # tipo POST (envio de dados), dessa forma evitamos erros que ocorrem
    # quando o PHP resolve processar os valores de um formulário antes 
    # de inserirmos dados.
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        
        # Se essa condição for verdadeira, vamos iniciar o processo de envio de dados.

        # Instância da classe que contém a conexão com o banco de dados.
        $conexao = new Banco();

        # Chamada do método de conexão que usaremos na classe de documento
        # para possibilitar o envio dos dados. Basicamente, vamos utilizar
        # o valor retornado pela conexão como argumento do construtor
        # da classe Documento. 
        $conexao_pronta = $conexao->conectar();

        # Instância da classe Documento que recebera em seu construtor
        # a conexão com o banco de dados. A classe Documento irá conter
        # os metodos de coleta e envio de arquivos.
        $documento = new Documento($conexao_pronta);

        # Pasta que ira conter os arquivos enviados ao banco de dados
        $pasta_destino = "uploads/";

        # Ira conter o caminho dos extratos e relatórios enviados:

        # $_FILES: Dicionário que contém as informações dos arquivos enviados.

        # ['extrato']: Nome do input que contém os valores do arquivo de
        # extrato

        # ['relatorio']: Nome do input que contém os valores do arquivo de
        # relatório.

        # ['name']: Chave que acessa o nome dos arquivos enviados.

        # $pasta_destino.$_FILES['extrato']['name']: Caminho completo
        # do destino do arquivo que concatena o nome da pasta com o
        # nome dos arquivos de extrato

        # $pasta_destino.$_FILES['relatorio']['name']: Caminho completo
        # do destino do arquivo que concatena o nome da pasta com o
        # nome dos arquivos de relatórios.
        $caminho_extrato = $pasta_destino.$_FILES['extrato']['name'];

        $caminho_relatorio = $pasta_destino.$_FILES['relatorio']['name'];

        # Setters que irão inserir valores nas variáveis privadas da
        # classe Documento. Esses valores serão retornados pelos getters
        # da classe Documento.
        $documento->setCaminhoExtrato($caminho_extrato);

        $documento->setCaminhoRelatorio($caminho_relatorio);

        # Ira chamar o método que irá enviar os arquivos ao banco.
        $documento->enviarArquivos();


    }


?>

<!DOCTYPE html>

    <html lang="pt-br">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

            <!--Link de conexão com o framework bootstrap que irá estilizar o nosso sistema.-->
             <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
            <title> Envio de Arquivos</title>
        </head>

        <body class="bg-light">

            <div class="container d-flex justify-content-center align-items-center min-vh-100">
                <div class="card shadow border-0 p-4" style="max-width: 500px; width: 100%;">
                    <div class="card-body">
                        <h3 class="card-title text-center text-primary mb-3">Conciliador Financeiro</h3>
                        <p class="text-muted text-center small mb-4">Insira os arquivos.</p>     
                    </div>
            
            <!--Form que irá conter os arquivos que serão enviados ao banco

            action: Define a ação, ou seja, para onde os dados serão enviados, nesse caso enviaremos para o próprio o arquivo.

            method: define o tipo de requisição que será enviada ao
            servidor, nessa caso sera o metodo POST (envio de dados)

            enctype: Adapta o form para receber e enviar arquivos

            input: Ira armazenar os valores do formulario

            type: Define o tipo de dado que será enviado, nesse caso,
            utilizaremos o tipo file que define o envio de arquivos.

            required: Define que os campos devem ser de preenchimento
            obrigatório.

            accept: Tem como objetivo ocultar arquivos que nao possuem
            a extensão especificada. Nesse caso apresentaremos só arquivos
            de extensões xlsx e csv.
            -->
            <form action = "index.php" method = "POST" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label class="form-label fw-bold" for='extrato'> extrato(arquivo csv)</label>

                    <input type="file" class="form-control"  name = 'extrato' required accept=".csv">
                </div>
                
                <div class="mb-4">
                    <label class = "form-label fw-bold" for='relatorio'> Relatório de vendas (arquivo xlsx)</label>
                    <input class="form-control" type='file' required name='relatorio' accept=".xlsx">
                </div>

                <button class="btn btn-primary w-100 py-2 fw-bold shadow-sm" type="submit" name="enviar"> Enviar Arquivos</button>
            </form>
        </div>
      </div>
    </div>
  </div>
            <!--Javascript que ira lidar com elementos interativos e aimados da página-->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        </body>
</html>



<?php

    require_once 'classes/Banco.php';

    require_once 'classes/Documento.php';

    if($_SERVER['REQUEST_METHOD'] == "POST"){

        $conexao = new Banco();

        $conexao_pronta = $conexao->conectar();

        $documento = new Documento($conexao_pronta);

        $pasta_destino = "uploads/";

        $caminho_extrato = $pasta_destino.$_FILES['extrato']['name'];

        $caminho_relatorio = $pasta_destino.$_FILES['relatorio']['name'];

        $documento->setCaminhoExtrato($caminho_extrato);

        $documento->setCaminhoRelatorio($caminho_relatorio);

        $documento->enviarArquivos();


    }


?>

<!DOCTYPE html>

    <html lang="pt-br">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        </body>
</html>
<h3 class="mt-3 text-primary">
    cliente
</h3>

<div class="card shadow mt-3"><!-- acrescentei um card com sombra aqui tbm -->
    <form method="post" name="formsalvar" id="formSalvar" class="m-3" enctype="multipart/form-data">

        <div class="form-group row">
            <label for="txtnome" class="col-sm-2 col-form-label">
                Nome
            </label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="txtnome" name="txtnome" placeholder="Cliente"
                    value="">
            </div>
        </div>
        <div class="form-group row">
            <label for="txtinformacoes" class="col-sm-2 col-form-label">
                Informações
            </label>
            <div class="col-sm-10">
                <textarea name="txtinformacoes" id="txtinformacoes" rows="3" placeholder="Informações aqui" class="form-control"></textarea>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-sm-10">
                <input type="submit"
                    class="btn btn-primary"
                    name="btnsalvar"
                    value="Cadastrar">
            </div>
            <!-- faltou um link aqui-->
            <a href="?p=clientes" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>

<?php
//verificar se o botão btnsalvar foi acionado
if (filter_input(INPUT_POST, 'btnsalvar')) {
    $nome = (string) filter_input(INPUT_POST, 'txtnome', FILTER_UNSAFE_RAW);
    $info = (string) filter_input(INPUT_POST, 'txtinformacoes', FILTER_UNSAFE_RAW);
    //acesso à classe (em models)
    require_once __DIR__ . '/../../dao/ClienteDAO.php';
    $cat = new Cliente();
    //enviando os dados do form aos atributos da classe
    $cat->setId(NULL);
    $cat->setNome($nome);
    $cat->setInformacoes($info);

    $clienteDAO = new ClienteDAO();
    if ($clienteDAO->salvar($cat)) {
?>
        <div class="alert alert-primary mt-3" role="alert">
            cliente - cadastro efetuado com sucesso.
        </div>
        <meta http-equiv="refresh" content="0.2;URL=?p=clientes">
    <?php
    } else {
    ?>
        <div class="alert alert-danger mt-3" role="alert">
            cliente - erro ao cadastrar.
        </div>
        <meta http-equiv="refresh" content="0.2;URL=?p=clientes">
<?php
    }
}

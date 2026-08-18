    <?php
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id) {
        require_once __DIR__ . '/../../dao/ClienteDAO.php';
        $clienteDAO = new ClienteDAO();

        if ($clienteDAO->excluir($id)) {
    ?>
            <div class="alert alert-primary" role="alert">
                Excluído com sucesso
            </div>
    <?php
        }
    }
    ?>
    <meta http-equiv="refresh" CONTENT="1;URL=?p=clientes">

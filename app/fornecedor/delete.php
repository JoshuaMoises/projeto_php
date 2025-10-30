<?php
require_once "./class/fornecedor.php";
    $fornecedor = new Fornecedor();
    $return = $fornecedor->delete($id);
    if(isset($return['success']) and $return['sucess'] == false) {
?>
    <div class="container">
        <div class="alert alert-danger" role="alert">
            <?= $return['message']?>
        </div>
    </div>

<?php
    }else{
        $_SESSION["mensagem"] = "O fornecedor foi excluído com sucesso";
        header("Location: " . BASEURL . "fornecedor/read");
        exit();
    }
?>
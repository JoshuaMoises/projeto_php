<?php
require_once "./class/produto.php";
    $produto = new Produto();
    $return = $produto->delete($id);
    if(isset($return['success']) and $return['success'] == false) {
?>
    <div class="container">
        <div class="alert alert-danger" role="alert">
            <?= $return['message']?>
        </div>
    </div>

<?php
    }else{
        $_SESSION["mensagem"] = "O produto foi excluíd com sucesso";
        header("Location: " . BASEURL . "produto/read");
        exit();
    }
?>
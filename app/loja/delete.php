<?php
require_once "./class/loja.php";
    $loja = new Loja();
    $return = $loja->delete($id);
    if(isset($return['success']) and $return['success'] == false) {
?>
    <div class="container">
        <div class="alert alert-danger" role="alert">
            <?= $return['message']?>
        </div>
    </div>

<?php
    }else{
        $_SESSION["mensagem"] = "O loja foi excluída com sucesso";
        header("Location: " . BASEURL . "loja/read");
        exit();
    }
?>
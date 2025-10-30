<?php
    if(isset($_POST) and !empty($_POST)){
        //var_dump($_POST);
        $loja = new Loja();
        $novo = $loja->create($_POST);
    }
?>
<h1>Nova Loja</h1>
<form method="POST">
  <div class="mb-3">
    <label for="nome" class="form-label">Nome Completo</label>
    <input type="text" class="form-control" name="nome" required>
  </div>
  <div class="mb-3">
    <label for="cnpj" class="form-label">cnpj</label>
    <input type="text" class="form-control" name="cnpj">
  </div>
  <button type="submit" class="btn btn-primary">Cadastrar</button>
</form>
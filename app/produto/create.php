<?php
    if(isset($_POST) and !empty($_POST)){
        //var_dump($_POST);
        $produto = new Produto();
        $novo = $produto->create($_POST);
    }
?>
<h1>Novo Produto</h1>
<form method="POST">
  <div class="mb-3">
    <label for="nome" class="form-label">Nome Completo</label>
    <input type="text" class="form-control" name="nome" required>
  </div>
  <div class="mb-3">
    <label for="descricao" class="form-label">Decrição</label>
    <input type="text" class="form-control" name="descricao">
  </div>
  <button type="submit" class="btn btn-primary">Cadastrar</button>
</form>
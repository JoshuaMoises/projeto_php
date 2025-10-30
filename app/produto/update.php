<?php
if(isset($_POST)and !empty($_POST)){
    var_dump($_POST);
    $produto = new Produto();
    $novo = $produto->update($_POST);
}
?>

<h1>Editar Produto</h1>
<form action ="" method="POST">
    <input type="text">
<div class="mb-3">
    <label for="id" class="form-label">ID</label>
    <input type="number" class="form-control" name="id">
  </div>
  <div class="mb-3">
    <label for="nome" class="form-label">Nome Completo</label>
    <input type="text" class="form-control" name="nome" required>
  </div>
    <div class="mb-3">
    <label for="descricao" class="form-label">Descrição</label>
    <input type="text" class="form-control" name="descricao" required>
  </div>
  <button type="submit" class="btn btn-primary">Cadastrar</button>
</form>
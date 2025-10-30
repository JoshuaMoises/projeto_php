<?php
if(isset($_POST)and !empty($_POST)){
    var_dump($_POST);
    $venda = new Venda();
    $novo = $venda->update($_POST);
}
?>

<h1>Editar venda</h1>
<form action ="" method="POST">
    <input type="text">
<div class="mb-3">
    <label for="id" class="form-label">ID</label>
    <input type="number" class="form-control" name="id">
  </div>
  <div class="mb-3">
    <label for="nota" class="form-label">Nota Fiscal</label>
    <input type="text" class="form-control" name="nota" required>
  </div>
    <div class="mb-3">
    <label for="data" class="form-label">Data Venda</label>
    <input type="text" class="form-control" name="data" required>
  </div>
  <button type="submit" class="btn btn-primary">Cadastrar</button>
</form>
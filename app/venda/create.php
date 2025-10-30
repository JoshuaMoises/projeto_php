<?php
    if(isset($_POST) and !empty($_POST)){
        //var_dump($_POST);
        $venda = new Venda();
        $novo = $venda->create($_POST);
    }
?>
<h1>Nova Venda</h1>
<form method="POST">
  <div class="mb-3">
    <label for="nota" class="form-label">Nota Fiscal</label>
    <input type="text" class="form-control" name="nota" required>
  </div>
  <div class="mb-3">
    <label for="data" class="form-label">Data Venda</label>
    <input type="text" class="form-control" name="data">
  </div>
  <button type="submit" class="btn btn-primary">Cadastrar</button>
</form>
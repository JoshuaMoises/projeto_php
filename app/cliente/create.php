<?php
    if(isset($_POST) and !empty($_POST)){
        //var_dump($_POST);
        $cliente = new Cliente();
        $novo = $cliente->create($_POST);
    }
?>
<h1>Novo Cliente</h1>
<form method="POST">
  <div class="mb-3">
    <label for="nome" class="form-label">Nome Completo</label>
    <input type="text" class="form-control" name="nome" required>
  </div>
  <div class="mb-3">
    <label for="endereco" class="form-label">Endereço</label>
    <input type="text" class="form-control" name="endereco">
  </div>
  <button type="submit" class="btn btn-primary">Cadastrar</button>
</form>
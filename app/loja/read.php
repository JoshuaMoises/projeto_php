<?php
$loja = new Loja; 
$lista = $loja->read();
?>

<table class="table table-striped table-bordered border dark">
    <thead>
        <tr class="table-dark">
            <th class="col">Id</th>
            <th class="col">Nome</th>
            <th class="col">cnpj</th>
            <th class="col">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($lista as $loja){
            echo "<tr>";
            echo "<td> {$loja->id} </td>";
            echo "<td> {$loja->nome} </td>";
            echo "<td> {$loja->cnpj} </td>";
            echo "<td>  
            <a href=\"" . BASEURL . "loja/update/$loja->id\" class=\"btn btn-primary\">Editar</a>  
            <a href=\"" . BASEURL . "loja/delete/$loja->id\" 
               class=\"btn btn-danger\" 
               onclick=\"return confirm('Tem certeza que deseja excluir esta loja?');\">
               Excluir
            </a>
          </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
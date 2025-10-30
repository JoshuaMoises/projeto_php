<?php
$cliente = new Cliente; 
$lista = $cliente->read();
?>

<table class="table table-striped table-bordered border dark">
    <thead>
        <tr class="table-dark">
            <th class="col">Id</th>
            <th class="col">Nome</th>
            <th class="col">Endereço</th>
            <th class="col">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($lista as $cliente){
            echo "<tr>";
            echo "<td> {$cliente->id} </td>";
            echo "<td> {$cliente->nome} </td>";
            echo "<td> {$cliente->endereco} </td>";
            echo "<td>  
            <a href=\"" . BASEURL . "cliente/update/$cliente->id\" class=\"btn btn-primary\">Editar</a>  
            <a href=\"" . BASEURL . "cliente/delete/$cliente->id\" 
               class=\"btn btn-danger\" 
               onclick=\"return confirm('Tem certeza que deseja excluir este cliente?');\">
               Excluir
            </a>
          </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
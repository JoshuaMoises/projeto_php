<?php
$venda = new Venda; 
$lista = $venda->read();
?>

<table class="table table-striped table-bordered border dark">
    <thead>
        <tr class="table-dark">
            <th class="col">Id</th>
            <th class="col">Nota Fiscal</th>
            <th class="col">Data Venda</th>
            <th class="col">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($lista as $venda){
            echo "<tr>";
            echo "<td> {$venda->id} </td>";
            echo "<td> {$venda->notafiscal} </td>";
            echo "<td> {$venda->datavenda} </td>";
            echo "<td>  
            <a href=\"" . BASEURL . "venda/update/$venda->id\" class=\"btn btn-primary\">Editar</a>  
            <a href=\"" . BASEURL . "venda/delete/$venda->id\" 
               class=\"btn btn-danger\" 
               onclick=\"return confirm('Tem certeza que deseja excluir esta venda?');\">
               Excluir
            </a>
          </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
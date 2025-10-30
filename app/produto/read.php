<?php
$produto = new Produto; 
$lista = $produto->read();
?>

<table class="table table-striped table-bordered border dark">
    <thead>
        <tr class="table-dark">
            <th class="col">Id</th>
            <th class="col">Nome</th>
            <th class="col">Descrição</th>
            <th class="col">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($lista as $produto){
            echo "<tr>";
            echo "<td> {$produto->id} </td>";
            echo "<td> {$produto->nome} </td>";
            echo "<td> {$produto->descricao} </td>";
            echo "<td>  
            <a href=\"" . BASEURL . "produto/update/$produto->id\" class=\"btn btn-primary\">Editar</a>  
            <a href=\"" . BASEURL . "produto/delete/$produto->id\" 
               class=\"btn btn-danger\" 
               onclick=\"return confirm('Tem certeza que deseja excluir este produto?');\">
               Excluir
            </a>
          </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
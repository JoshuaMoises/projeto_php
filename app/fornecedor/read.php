<?php
$fornecedor = new Fornecedor; 
$lista = $fornecedor->read();
?>

<table class="table table-striped table-bordered border dark">
    <thead>
        <tr class="table-dark">
            <th class="col">Id</th>
            <th class="col">Nome</th>
            <th class="col">cnpj</th>
            <th class="col">Endereço</th>
            <th class="col">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($lista as $fornecedor){
            echo "<tr>";
            echo "<td> {$fornecedor->id} </td>";
            echo "<td> {$fornecedor->nome} </td>";
            echo "<td> {$fornecedor->cnpj} </td>";
            echo "<td> {$fornecedor->endereco} </td>";
            echo "<td>  
            <a href=\"" . BASEURL . "fornecedor/update/$fornecedor->id\" class=\"btn btn-primary\">Editar</a>  
            <a href=\"" . BASEURL . "fornecedor/delete/$fornecedor->id\" 
               class=\"btn btn-danger\" 
               onclick=\"return confirm('Tem certeza que deseja excluir este fornecedor?');\">
               Excluir
            </a>
          </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
<?php
    require_once 'config.php';
    require_once 'interface/Crud.php';
    require_once 'class/Cliente.php';
    require_once 'class/Database.php';
    require_once 'class/Fornecedor.php';
    require_once 'class/Loja.php';
    require_once 'class/Produto.php';
    require_once 'class/Venda.php';
    
    include_once HEADER;
    include_once NAV;


    if(isset($_GET['link'])){
        $pagina = $_GET['link'];
    }else{
        $pagina = 'home';
    }
    echo "<h1>$pagina</h1>";
    $partes = explode('/',$pagina);
    //var_dump ($partes);
    if(isset($partes[2])){
        $id = $partes[2];
    }
    if (isset($partes[1])) {
        $pagina = $partes[0] . '/' . $partes[1];
    } else {
        $pagina = $partes[0];
    }
    if($pagina == 'cliente/read'){
        include_once 'app/cliente/read.php';
    }else if($pagina == 'cliente/create'){
        include_once 'app/cliente/create.php';
    }
    if ($pagina == 'cliente/update'){
        $id = 2;
        include_once 'app/cliente/update.php';
    }
    if ($pagina == 'cliente/delete') {
        $id = 2;
        include_once 'app/cliente/delete.php';
    }

     if($pagina == 'fornecedor/read'){
        include_once 'app/fornecedor/read.php';
    }else if($pagina == 'fornecedor/create'){
        include_once 'app/fornecedor/create.php';
    } 
        if ($pagina == 'fornecedor/update'){
        $id = 2;
        include_once 'app/fornecedor/update.php';
    }
    if ($pagina == 'fornecedor/delete') {
        $id = 2;
        include_once 'app/fornecedor/delete.php';
    }
    if($pagina == 'loja/read'){
        include_once 'app/loja/read.php';
    }else if($pagina == 'loja/create'){
        include_once 'app/loja/create.php';
    }
            if ($pagina == 'loja/update'){
        $id = 2;
        include_once 'app/loja/update.php';
    }
    if ($pagina == 'loja/delete') {
        $id = 2;
        include_once 'app/loja/delete.php';
    }
        if($pagina == 'produto/read'){
        include_once 'app/produto/read.php';
    }else if($pagina == 'produto/create'){
        include_once 'app/produto/create.php';
    }
            if ($pagina == 'produto/update'){
        $id = 2;
        include_once 'app/produto/update.php';
    }
    if ($pagina == 'produto/delete') {
        $id = 2;
        include_once 'app/produto/delete.php';
    }
            if($pagina == 'venda/read'){
        include_once 'app/venda/read.php';
    }else if($pagina == 'venda/create'){
        include_once 'app/venda/create.php';
    }
            if ($pagina == 'venda/update'){
        $id = 2;
        include_once 'app/venda/update.php';
    }
    if ($pagina == 'venda/delete') {
        $id = 2;
        include_once 'app/venda/delete.php';
    }    
    include_once FOOTER;
?>
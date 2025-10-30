<header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="#">LOJA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Clientes
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo BASEURL;?>cliente/read">Lista de cliente</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASEURL;?>cliente/create">Novo cliente</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Fornecedor
                        </a>
                        <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo BASEURL;?>fornecedor/read">Lista de fornecedores</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASEURL;?>fornecedor/create">Novo fornecedor</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Lojas
                        </a>
                        <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo BASEURL;?>loja/read">Lista de lojas</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASEURL;?>loja/create">Nova loja</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Produtos
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo BASEURL;?>produto/read">Lista de Produtos</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASEURL;?>produto/create">Novo Produto</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Vendas
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo BASEURL;?>venda/read">Lista de Vendas</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASEURL;?>venda/create">Nova Venda</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
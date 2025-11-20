<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Concessionária Salazar</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: "Trebuchet MS", sans-serif;
        }

        .welcome-header {
            text-align: center;
            margin-top: 2rem;
            margin-bottom: 2.5rem;
            color: #333;
            font-weight: bold;
        }

        .card-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 2.5rem;
            padding: 1rem;
        }

        .main-container {
            font-family: "Trebuchet MS", sans-serif;
            position: relative;
            width: 320px;
            height: 280px;
            border-radius: 1em;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 300ms ease-in;
            background-color: #ffffff;
            border: 1px solid #ddd;
        }

        .main-container:hover {
            transform: rotateZ(1deg) rotateY(10deg) scale(1.05);
            box-shadow: 0 2em 1.5em rgba(0, 0, 0, 0.2);
        }

        .border {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 1em;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                115deg,
                rgba(0, 0, 0, 0.05) 12%,
                rgba(255, 255, 255, 0.1) 27%,
                rgba(255, 255, 255, 0.1) 31%,
                rgba(0, 0, 0, 0.05) 52%
            );
        }

        .border:hover:after {
            position: absolute;
            content: " ";
            height: 50em;
            aspect-ratio: 1.58;
            border-radius: 1em;
            background: linear-gradient(
                115deg,
                rgba(0, 0, 0, 1) 42%,
                rgba(255, 255, 255, 1) 47%,
                rgba(255, 255, 255, 1) 51%,
                rgba(0, 0, 0, 1) 52%
            );
            animation: rotate 4s linear infinite;
            z-index: 1;
            opacity: 0.03;
        }

        .card {
            width: calc(100% - 12px);
            height: calc(100% - 12px);
            border-radius: 1em;
            background-color: #fdfdfd;
            opacity: 0.95;
        }

        .shadow {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 0.85em;
            border: 1px solid #eee;
            box-sizing: border-box;
        }

        .car-content {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 1rem;
            box-sizing: border-box;
            text-align: center;
            z-index: 2;
        }

        .car-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 0.5em;
            margin-bottom: 1.2rem;
            border: 1px solid #eee;
        }

        .car-title {
            font-size: 1.75em;
            color: #222;
            margin: 0;
            font-weight: 600;
        }

        @keyframes rotate {
            0% {
                transform: translate(-25em, -15em);
            }
            20% {
                transform: translate(25em, 15em);
            }
            100% {
                transform: translate(25em, 15em);
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="?page=home">Salazar Clássicos</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="?page=home">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Funcionário
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar-funcionario">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar-funcionario">Listar</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Cliente
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar-cliente">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar-cliente">Listar</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Marca
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar-marca">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar-marca">Listar</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Modelo
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar-modelo">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar-modelo">Listar</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Venda
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=cadastrar-venda">Cadastrar</a></li>
                            <li><a class="dropdown-item" href="?page=listar-venda">Listar</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Buscar..." aria-label="Search"/>
                    <button class="btn btn-outline-success" type="submit">Buscar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        <div class="row">
            <div class="col">
                <?php
                    if (isset($_REQUEST['page'])) {
                        include('config.php');
                    }
                    
                    switch (@$_REQUEST['page']) {
                        case 'cadastrar-funcionario':
                            include('cadastrar-funcionario.php');
                            break;
                        case 'listar-funcionario':
                            include('listar-funcionario.php');
                            break;
                        case 'editar-funcionario':
                            include('editar-funcionario.php');
                            break;
                        case 'salvar-funcionario':
                            include('salvar-funcionario.php');
                            break;
                        case 'cadastrar-cliente':
                            include('cadastrar-cliente.php');
                            break;
                        case 'listar-cliente':
                            include('listar-cliente.php');
                            break;
                        case 'editar-cliente':
                            include('editar-cliente.php');
                            break;
                        case 'salvar-cliente':
                            include('salvar-cliente.php');
                            break;
                        case 'cadastrar-marca':
                            include('cadastrar-marca.php');
                            break;
                        case 'listar-marca':
                            include('listar-marca.php');
                            break;
                        case 'editar-marca':
                            include('editar-marca.php');
                            break;
                        case 'salvar-marca':
                            include('salvar-marca.php');
                            break;
                        case 'cadastrar-modelo':
                            include('cadastrar-modelo.php');
                            break;
                        case 'listar-modelo':
                            include('listar-modelo.php');
                            break;
                        case 'editar-modelo':
                            include('editar-modelo.php');
                            break;
                        case 'salvar-modelo':
                            include('salvar-modelo.php');
                            break;
                        case 'cadastrar-venda':
                            include('cadastrar-venda.php');
                            break;
                        case 'listar-venda':
                            include('listar-venda.php');
                            break;
                        case 'editar-venda':
                            include('editar-venda.php');
                            break;
                        case 'salvar-venda':
                            include('salvar-venda.php');
                            break;
                        case 'home':
                        default:
                        print "<h1 class='welcome-header'>Seja bem-vindo à Salazar Clássicos</h1>";
                        print "<div class='card-grid'>";

                        $carros = [
                            ["nome" => "Chevette", "img" => "chevette.jpg"],
                            ["nome" => "Opala", "img" => "opala.jpg"],
                            ["nome" => "Caravan", "img" => "caravan.jpg"],
                            ["nome" => "C10", "img" => "c10.jpg"],
                            ["nome" => "Veraneio", "img" => "veraneio.jpg"]
                        ];

                        foreach ($carros as $carro) {
                            print "
                            <div class='main-container'>
                                <div class='border'>
                                    <div class='card'>
                                        <div class='shadow'>
                                            <div class='car-content'>
                                                <img src='images/{$carro['img']}' alt='{$carro['nome']}' class='car-image' onerror='this.src=\"https://placehold.co/400x300/555/FFF?text=Imagem+N%C3%A3o+Encontrada\";'>
                                                <h3 class='car-title'>{$carro['nome']}</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            ";
                        }

                        print "</div>";
                    }
                ?>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
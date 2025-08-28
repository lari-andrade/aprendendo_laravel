<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <header class="header">
    <div class="logo">Nutec</div>
    <nav class="menu-underline">
        <a href="/"><i class=""></i>Home</a>
        <a href="/editoras"><i class="editora"></i> Editoras</a>
        <a href="/autores"><i class="autor"></i> Autores</a>
        <a href="/livros"><i class="livro"></i> Livros</a>
        <a href="/generos"><i class="genero"></i> Gêneros</a>
        <div class="underline"></div>
    </nav>
    </header>

    <div class='container'>
        @yield('conteudo')
    </div>

    <style>
        .header {
            display: flex;
            align-items: center;
            gap: 40px; /* espaço entre Nutec e o menu */
            padding: 10px 20px;
            background: #fff; /* opcional */
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #000000;
            white-space: nowrap; /* impede quebra de linha */
        }

        .menu-underline {
            display: flex;
            position: relative; /* underline precisa disso */
        }

        .menu-underline a {
            text-decoration: none;
            color:#3b3b3b;
            text-align: center;
            width: 130px;
            padding:0.5em 0;
            display: inline-block;
            font-weight: bold;
            transition: all .5s ease-in-out;
        }

        .menu-underline .underline {
            width: 130px;
            height:6px;
            border-radius:3px;
            background-color: #6a00b1;
            transition: all .4s ease-in-out;
            position: absolute;
            bottom: 0;
            left: 0;
        }

        /* Hover cores */
        .menu-underline a:nth-child(1):hover { color: #6a00b1; }
        .menu-underline a:nth-child(2):hover { color: #9a36e1; }
        .menu-underline a:nth-child(3):hover { color: #b269e6; }
        .menu-underline a:nth-child(4):hover { color: #dd9df2; }
        .menu-underline a:nth-child(5):hover { color: #f0c3ff; }
        /* Underline movimentos */
        .menu-underline a:nth-child(2):hover ~ .underline {
            transform: translateX(135px);
            background-color: #9a36e1;
        }
        .menu-underline a:nth-child(3):hover ~ .underline {
            transform: translateX(270px);
            background-color: #b269e6;
        }
        .menu-underline a:nth-child(4):hover ~ .underline {
            transform: translateX(405px);
            background-color: #dd9df2;
        }
        .menu-underline a:nth-child(5):hover ~ .underline {
            transform: translateX(540px);
            background-color: #f0c3ff;
        }

    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>

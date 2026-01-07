<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Loja de Motos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Bem-vindo Ã  Loja de Motos</h1>
        <p>Encontre a moto dos seus sonhos</p>
    </header>

    <div class="container">
        <?php
        // Array simulando um banco de dados de motos
        $motos = [
            [
                "nome" => "Honda CB 500F",
                "preco" => "R$ 39.000,00",
                "imagem" => "https://via.placeholder.com/300x200?text=Honda+CB+500F"
            ],
            [
                "nome" => "Yamaha MT-07",
                "preco" => "R$ 45.900,00",
                "imagem" => "https://via.placeholder.com/300x200?text=Yamaha+MT-07"
            ],
            [
                "nome" => "Kawasaki Ninja 400",
                "preco" => "R$ 34.500,00",
                "imagem" => "https://via.placeholder.com/300x200?text=Kawasaki+Ninja+400"
            ],
             [
                "nome" => "Harley-Davidson Iron 883",
                "preco" => "R$ 55.000,00",
                "imagem" => "https://via.placeholder.com/300x200?text=Harley+Iron+883"
            ],
            [
                "nome" => "BMW R 1250 GS",
                "preco" => "R$ 89.000,00",
                "imagem" => "https://via.placeholder.com/300x200?text=BMW+R+1250+GS"
            ]
        ];

        foreach ($motos as $moto) {
            echo '<div class="moto-card">';
            echo '<img src="' . $moto['imagem'] . '" alt="' . $moto['nome'] . '" class="moto-image">';
            echo '<div class="moto-info">';
            echo '<h3 class="moto-name">' . $moto['nome'] . '</h3>';
            echo '<p class="moto-price">' . $moto['preco'] . '</p>';
            echo '<button>Comprar</button>';
            echo '</div>';
            echo '</div>';
        }
        ?>
    </div>

    <script src="script.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Loja de Motos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #222;
            color: #fff;
            padding: 20px 0;
            text-align: center;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        .moto-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 300px;
            text-align: center;
            transition: transform 0.2s;
        }
        .moto-card:hover {
            transform: translateY(-5px);
        }
        .moto-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background-color: #ddd;
        }
        .moto-info {
            padding: 15px;
        }
        .moto-name {
            font-size: 1.25rem;
            margin: 10px 0;
            color: #333;
        }
        .moto-price {
            font-size: 1.1rem;
            color: #d32f2f;
            font-weight: bold;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

    <header>
        <h1>Bem-vindo à Loja de Motos</h1>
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

</body>
</html>
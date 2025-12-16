<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maratona 03</title>
</head>
<body>
    <?php 
        // Define o número para o qual queremos a tabuada
        $numero = 8;
 
        echo "<h1> 🔢 Tabuada de Multiplicação do $numero\n</h1>";
        echo "\n";
 
        // Loop de 1 até 10
        for ($i = 1; $i <= 10; $i++) {
        // Calcula o resultado
        $resultado = $numero * $i;
 
        // Imprime a linha no formato "8 x i = resultado"
        // O '<br>' é útil se você estiver executando em um navegador web
        echo "$numero x $i = $resultado\n";
        // echo "$numero x $i = $resultado<br>"; // Use este se estiver no navegador
        }
 
        echo "\n";
 
        echo"<br>";
 
 
        // ... (código para navegador)
 
        $quantidade_de_numeros = 10;
        $soma = 0;
 
        // Simulação dos 10 números que seriam digitados pelo usuário:
        $numeros = [10, 5, 20, 15, 30, 25, 40, 35, 50, 45]; // Exemplo de 10 números
 
        echo "<h2>🔢 Cálculo da Média de $quantidade_de_numeros Números</h2>";
 
        // Usa o laço FOR para somar os valores do array
        for ($i = 0; $i < $quantidade_de_numeros; $i++) {
        $soma += $numeros[$i];
        }
 
        $media = $soma / $quantidade_de_numeros;
 
        echo "<p>Números Lidos: " . implode(", ", $numeros) . "</p>";
        echo "<p>Soma total: <strong>$soma</strong></p>";
        echo "<h3>Média Aritmética: <strong>$media</strong></h3><br>";
 
        // ...

        //Criado por Marcelo Augusto
        $enunciado01 = "<h1>Exercícios com foreach</h1>01 - Crie um programa que tenha um array de 10 nomes de 10 peças de carro e imprima todos os nomes em uma lista.<br><br>";

        echo $enunciado01;

        $carro = ["Vela de Ignição", "Filtro de Ar", "Amortecedor", "Disco de Freio", "Radiador", "Correia Dentada", "Bateria", "Farol", "Pneu", "Volante"];
        
        echo "Lista com 10 Peças de Carro<br><br>";
        foreach ($carro as $numero => $peca) {
            echo "$numero - $peca <br>";
        };

        echo "<br><br>";

        //Criado por Marcelo Augusto
        $enunciado02 = "02 - Crie um programa que tenha um array assoaciativo com dados de um gato que chegou no petshop, como chave e seu valor. Ultilize o foreach para imprimir os nomes dos dados do gato.<br><br>";

        echo $enunciado02;

        $gato = [
            "Nome" => "Félix",
            "Idade" => "3 anos",
            "Raça" => "Siamês",
            "Cor" => "Preto e Branco"
        ];

        echo "Dados do Gato<br><br>";
        foreach ($gato as $chave => $valor) {
            echo "$chave: $valor <br>";
        }

        echo "<br><br>";

        //Criado por Marcelo Augusto
        $enunciado03 = "<h1>Exercícios com Funções</h1>1 - Crie uma função que receba o valor de uma compra e calcule o desconto de 15%. A função deve retornar o valor com o desconto aplicado.<br><br>";
        
        echo $enunciado03;

        $valorCompra = 450.00;
        
        echo "Valor da Compra em Reais: R$ " . number_format($valorCompra, 2, ",", ".");
        function calcularDesconto($valorCompra) {
            $desconto = $valorCompra * 0.15;
            $compraComDesconto = $valorCompra - $desconto;
            return $compraComDesconto;
        }

        echo "<br>";

        $compraComDesconto = calcularDesconto($valorCompra);
        echo "Valor da Compra com 15% de Desconto: R$ " . number_format($compraComDesconto, 2, ",", ".");

        echo "<br><br><br>";

        //Criado por Marcelo Augusto
        $enunciado04 = "2 - Crie uma função que receba um número e determine se ele é primo ou não.<br><br>";

        echo $enunciado04;

        $numero = 106;

        echo "Número Selecionado: $numero <br>";
        function numeroPrimo($numero) {
            if ($numero <= 1) {
                return false;
            }

            if ($numero == 2) {
                return true;
            }

            if ($numero % 2 == 0) {
                return false;
            }

            $raizQuadrada = sqrt($numero);
            for ($i = 3; $i <= $raizQuadrada; $i += 2) {
                if ($numero % $i ==0) {
                    return false;
                }
            }

            return true;
        }

        if (numeroPrimo($numero)) {
            echo "O Número $numero é Primo.";
        } else {
            echo "O Número $numero não é Primo.";
        }
    ?>  
</body>
</html>
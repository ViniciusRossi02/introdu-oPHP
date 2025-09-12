<?php
    //AQUI VAI CODIGO PHP

    //PARA CRIAR VARIAVEIS USAMOS O $ JUNTO COM O NOME QUE QUEREMOS DAR A VARIAVEL
    //PHP É FRACAMENTE TIPADO, NÃO PRECISAMOS DECLARAR UM TIPO

    $nome = 'Vinicius';


    echo "<h1 style='color:red'>Olá, mundo</h1>";
    echo "Nome: " . $nome; // PONTO FAZ A CONCATENAÇÃO (JUNÇÃO) DE TEXTOS E VARIAVIES

    //PARA VARIAVEIS DE NUMEROS, SÓ NAO COLOCAR ASPAS
    $anoNascimento = 2002;

    // CALCULOS NO PHP FUNCIONAM IGUAL A TODAS AS LIGUAGENS DE PROGRAMAÇÃO
    $idade = 2025 - $anoNascimento;
    echo "<br> Idade: " . $idade;
    
    // O PHP PERMITE INJETAR VARIAVEIS DENTRO DE TEXTOS COM ASPAS DUPLAS 
    echo "<p> Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos. </p>";

    echo gettype($idade); //gettype() mostra o tipo de variavel 
    echo "<br>";

    var_dump($idade);
    echo "<br>";
    var_dump(is_float($idade));
    echo "<br>";
    var_dump(is_int($idade));
    echo "<br>";
    var_dump(is_string($idade));
   
    
    $numeroComoTexto = "1234";
    echo "<br>";
    $numeroConvetido= (float)$numeroComoTexto; // (Float)Ele deveria ter o ter o .0 no final
    echo $numeroConvetido;
?>

<!-- AQUI VAI CODIGO HTML -->


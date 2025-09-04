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
?>

<!-- AQUI VAI CODIGO HTML -->


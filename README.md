# Desafio: Busca Linear em Array com PHP

## Objetivo
Desenvolver uma função em PHP para localizar um número específico dentro de um array gerado aleatoriamente com números de 1 a 31 sem o uso de funções nativas de busca como o 'array_search()'.

## Tecnologias Utilizadas
1. PHP 8.5.7

## Como Executar
1. Clone este repositório ou baixe o arquivo 'desafio-php'.
2. Coloque o arquivo dentro do diretório público do seu servidor local.
3. Inicie o seu servidor local.

## Lógica Implementada
O algoritmo principal utiliza um laço 'foreach' para realizar uma busca linear. O código itera sobre cada elemento do array embaralhado, comparando de forma estrita ('===') com o número buscado. Assim que o valor é encontrado, a função é interrompida ('return') e o índice correspondente é retornado.

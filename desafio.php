<?php

//1. Cria array de 1 a 31 e embaralha

$numeros = range(1,31);
shuffle($numeros);

//2. Função para localizar número no array
function localizarNumero(array $array, int $numeroBuscado) {

    //Validação para manter o requisito
    if($numeroBuscado < 1 || $numeroBuscado > 31){
        return "Número fora do intervalo permitido. Por favor, insira um número entre 1 e 31.";
    }

//3. Busca utilizando estrutura de repetição
foreach ($array as $indice => $valor){
    if($valor === $numeroBuscado){

        //Retorna o índice do número encontrado
        return $indice;
    }    
}

//4. Retorna mensagem caso número não seja encontrado
return "O número {$numeroBuscado} não foi encontrado no array.";
}

//TESTE
//Exibindo o array gerado
echo "Array gerado: [" . implode(", ", $numeros) . "]\n\n";


$numeroBuscado = 28;
$numeroEncontrado = LocalizarNumero($numeros, $numeroBuscado);

//Para exibir o resultado
if (is_int($numeroEncontrado)) {
echo "O número {$numeroBuscado} está armazenado no índice {$numeroEncontrado} do array.\n";
} else {
echo "{$numeroEncontrado}\n";
}

//Para exibir caso não seja encontrado
$resultadoErro = LocalizarNumero($numeros, 45);
echo "{$resultadoErro}\n"; 

?>

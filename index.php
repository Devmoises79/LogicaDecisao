<?php
/*
========================================================
 Intenção do Projeto
--------------------------------------------------------
 Este programa simula, de forma simplificada, a lógica
 de tomada de decisão em um veículo autônomo ou robô.

 Ele recebe sinais de sensores posicionados nos lados
 direito e esquerdo, e a partir disso decide a ação:

   - Sensor direito = 0 e esquerdo = 1 → virar à esquerda
   - Sensor direito = 1 e esquerdo = 0 → virar à direita
   - Qualquer outra combinação → frear o veículo

 O objetivo é treinar lógica condicional em PHP.
========================================================
*/

// Definição dos sinais dos sensores
$sensorDireito = 0;
$sensorEsquerdo = 1;

// Cálculo opcional da diferença entre sensores
$sinais = $sensorDireito - $sensorEsquerdo;

// Estrutura de decisão baseada nos sensores
if (($sensorDireito == 0) && ($sensorEsquerdo == 1)){
    print("Vire para a esquerda!");
} elseif (($sensorDireito == 1) && ($sensorEsquerdo == 0)){
    print("Vire para a direita!");
} else {
    print("Freie o veículo!");
}
?>

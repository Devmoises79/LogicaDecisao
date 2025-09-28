# Controle de Sensores (PHP)

## 📌 Sobre o Projeto
Este projeto é um **exercício de lógica de programação em PHP** que simula a tomada de decisão de um veículo ou robô a partir de sensores posicionados nos lados direito e esquerdo.  

O sistema recebe os sinais desses sensores e define a ação do veículo: virar à esquerda, virar à direita ou frear, de acordo com a combinação de sinais recebida.

## 🛠 Funcionalidades
- Avalia os sinais dos sensores direito e esquerdo.
- Decide a ação do veículo com base nos sinais:
  - **Sensor direito = 0 e esquerdo = 1** → virar à esquerda.
  - **Sensor direito = 1 e esquerdo = 0** → virar à direita.
  - **Outras combinações** → frear o veículo.

## 💻 Tecnologias Utilizadas
- PHP 8+  

## 🚀 Como Executar
1. Clone este repositório ou copie o código.
2. Crie um arquivo chamado `index.php` (ou outro nome de sua preferência).
3. Cole o código PHP dentro do arquivo.
4. Execute no terminal:
   ```bash
   php index.php
   ```

ou coloque o arquivo dentro de um servidor local (XAMPP, WAMP, Laragon) e acesse via navegador:

```arduino

http://localhost/index.php
``` 

# 📖 Exemplo de Saída

```css
Vire para a esquerda!
```

# 🎯 Objetivo
O foco deste projeto é praticar lógica condicional em PHP:

- Uso de variáveis.

- Estruturas condicionais (if, elseif, else).

- Operações básicas com sinais de sensores.

- Saída de dados com print.
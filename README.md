# API de Operacoes Matematicas Simples

Esta API foi desenvolvida como parte do trabalho de Engenharia de Software. Ela oferece 4 endpoints simples para realizar operacoes matematicas basicas e verificacoes logicas.

## Como Usar

URL Base: http://localhost:8000/api.php
https://cct.uenp.edu.br/coleti/es2/marcal/api.php

Para utilizar a API, voce deve fazer requisicoes GET para a URL Base enviando os parametros conforme descrito abaixo.

---

## Metodos Disponiveis

### 1. Somar
- O que faz: Recebe dois numeros e retorna a soma deles.
- URL de Exemplo: http://localhost:8000/api.php?acao=somar&n1=10&n2=5
- Parametros:
    - n1: Primeiro numero.
    - n2: Segundo numero.
- Resposta de Sucesso:
    ```json
    {
      "resultado": 15
    }
    ```

### 2. Subtrair
- O que faz: Subtrai o numero n2 do numero n1.
- URL de Exemplo: http://localhost:8000/api.php?acao=subtrair&n1=10&n2=5
- Parametros:
    - n1: Primeiro numero.
    - n2: Numero a ser subtraido.
- Resposta de Sucesso:
    ```json
    {
      "resultado": 5
    }
    ```

### 3. Verificar Par
- O que faz: Recebe um numero e informa se ele e Par ou Impar.
- URL de Exemplo: http://localhost:8000/api.php?acao=par&n1=12
- Parametros:
    - n1: O numero a ser verificado.
- Resposta de Sucesso:
    ```json
    {
      "resultado": "Par"
    }
    ```

### 4. Quadrado
- O que faz: Recebe um numero e retorna esse numero elevado ao quadrado.
- URL de Exemplo: http://localhost:8000/api.php?acao=quadrado&n1=8
- Parametros:
    - n1: O numero a ser multiplicado por ele mesmo.
- Resposta de Sucesso:
    ```json
    {
      "resultado": 64
    }
    ```

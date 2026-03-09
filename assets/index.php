<?php include('./layouts/header.php'); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signos - Consultar</title>
    <script src="./js/translateSign.js"></script>
    <script src="./js/service.js"></script>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

    <table>
    <thead>
        <tr>
            <th>Símbolo</th>
            <th>Nome do símbolo</th>
            <th>Data</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>♑</td>
            <td>Capricórnio</td>
            <td>22 de Dezembro - 19 de Janeiro</td>
        </tr>
        <tr>
            <td>♒</td>
            <td>Aquário</td>
            <td>20 de Janeiro - 18 de Fevereiro</td>
        </tr>
        <tr>
            <td>♓</td>
            <td>Peixes</td>
            <td>19 de Fevereiro - 20 de Março</td>
        </tr>
        <tr>
            <td>♈</td>
            <td>Áries</td>
            <td>21 de Março – 20 de Abril</td>
        </tr>
        <tr>
            <td>♉</td>
            <td>Touro</td>
            <td>21 de Abril - 20 de Maio</td>
        </tr>
        <tr>
            <td>♊</td>
            <td>Gêmeos</td>
            <td>21 de Maio - 20 de Junho</td>
        </tr>
        <tr>
            <td>♋</td>
            <td>Câncer</td>
            <td>21 de Junho - 22 de Julho</td>
        </tr>
        <tr>
            <td>♌</td>
            <td>Leão</td>
            <td>23 de Julho - 22 de Agosto</td>
        </tr>
        <tr>
            <td>♍</td>
            <td>Virgem</td>
            <td>23 de Agosto - 22 de Setembro</td>
        </tr>
        <tr>
            <td>♎</td>
            <td>Libra</td>
            <td>23 de Setembro - 22 de Outubro</td>
        </tr>
        <tr>
            <td>♏</td>
            <td>Escorpião</td>
            <td>23 de Outubro - 21 de Novembro</td>
        </tr>
        <tr>
            <td>♐</td>
            <td>Sagitário</td>
            <td>22 de Novembro - 21 de Dezembro</td>
        </tr>
        </tbody>
    </table>

    <form id="form">
        <div>
            <h1>Descubra o seu signo</h1>
        </div>
        <div>
            <hr>
        </div>
        <div>
            <hr>
        </div>

        <div>
            <p>Para descobrir o seu signo, acesse o <a href="https://pt.wikipedia.org/wiki/Signo_astrol%C3%B3gico#Tabela_das_datas" target="_blank">site</a></p>
        </div>

        <div>
            <p>Signo</p>
        </div>

        <div>
            <input type="text" name="sign" id="sign" placeholder="Consulte seu signo">
        </div>

        <input type="submit">
    </form>
</body>
</html>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Laboratório 02 - Grade</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Laboratório 02</h2>

<table class="grade">
    <thead>
        <tr>
            <th>Horário</th>
            <th>Segunda</th>
            <th>Terça</th>
            <th>Quarta</th>
            <th>Quinta</th>
            <th>Sexta</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>07:30 - 09:10</td>
            <td class="ocupado aula">Algoritmos<br>Prof. João</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td>09:20 - 11:00</td>
            <td class="livre">Livre</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td>11:10 - 12:50</td>
            <td class="ocupado minicurso">Minicurso: Git Básico</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>

        <tr class="intervalo">
            <td colspan="6">INTERVALO</td>
        </tr>

        <tr>
            <td>13:20 - 15:00</td>
            <td></td>
            <td></td>
            <td class="ocupado aula">Fund. Informática<br>Prof. Mônica</td>
            <td></td>
            <td></td>
        </tr>

        <tr>
            <td>15:10 - 16:50</td>
            <td></td>
            <td></td>
            <td class="livre">Livre</td>
            <td></td>
            <td></td>
        </tr>

        <tr class="intervalo">
            <td colspan="6">INTERVALO</td>
        </tr>

        <tr>
            <td>18:10 - 19:50</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="ocupado aula">Sistemas Operacionais<br>Prof. Ronnaro</td>
        </tr>
    </tbody>
</table>

</body>
</html>

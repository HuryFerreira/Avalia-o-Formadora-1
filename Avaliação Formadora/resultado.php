<?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["Nome_do_Aluno"];
        $matr = $_POST["Matrícula"];        
        $nt1 = $_POST["Nota_1"];
        $nt2 = $_POST["Nota_2"];

        $Nome_do_Aluno = (string)$nome;
        $Matricula = (int)$matr;
        $Nota1 = (float)$nt1;
        $Nota2 = (float)$nt2;
        $media = ($Nota1+$Nota2)/2;

        echo "Nome do Aluno: " . $nome."<br>";
        echo "Matrícula: " . $matr."<br>";
        echo "Media do Aluno: " . $media."<br>";
    }

    if ($media >= 7) {
        $situacao = "Aprovado";
    } elseif ($media >= 4 && $media < 7) {
        $situacao = "Prova Final";
    } else {
        $situacao = "Reprovado";
}

    echo "A situação do aluno é: " . $situacao;

    echo '<br><a href="Formulario.html">Voltar ao Formulário</a>'

?>
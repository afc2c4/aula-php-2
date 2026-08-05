<?php

    declare(strict_types=1);

    $mensagem='';

    if (($_SERVER['REQUEST_METHOD'] ?? '' ) === 'POST'){
        echo "Entrou no POST";
        $nome= $_POST['nome'] ?? '';
        $email= $_POST['email'] ?? '';

        
        $mensagem = 'Cadastro recebido via POST ' . $nome . ' (' . $email . ')';

    }

?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <title> Novo Aluno</title>
    </head>
    <body>
        <h1>Novo Aluno</h1>

        <?php if ($mensagem !==''): ?>
            <p> <?= htmlspecialchars($mensagem) ?> </p>
        <?php endif; ?>

        <form method="post">
            <label>
                Nome: <input type="text" name="nome">
            </label>    
            <br> <br>
             <label>
                Email: <input type="email" name="email">
            </label>  
                        <br> <br>
            <button type="submit"> Enviar </button>
        </form>
    </body> 
</html>

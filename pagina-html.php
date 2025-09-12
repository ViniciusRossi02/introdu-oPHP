<?php 
    $faculdade = "Fatec Jahu"
?>

<!-- JAMAIS REALIZE ECHO ANTES DO <!DOCTYPE html -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML + PHP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" >
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>PHP+HTML</h1>

    <a  href="https://vestibular.fatec.sp.gov.br/home/" target="_blank" class="btn btn-secondary" ><?php echo $faculdade; ?></a>

    <?php 
        $local = "Rua Frei Galvão, s/n - Jaú-SP";
        $foto = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRclitL_OvZgh8zFuEQ9X5697oEWqz4qSkYvQ&s';
        $telefone = "(14) 3624-8000";
        $email = "contato@fatecjahu.edu.br";
        $html = "<div class='alert alert-dark mx-5' role='alert'> $faculdade; </div>";
        echo $html;
    ?>

    <div class="card" style="width: 18rem;">
        <img src="<?= $foto ?>" class="card-img-top" alt="<?php echo $faculdade; ?>">
        <div class="card-body">
            <h5 class="card-title"> <?php echo $faculdade; ?> </h5>
            <p class="card-text">  <?php echo $local; ?> </p>
            <p class="card-text"> Telefone: <a href="tel:<?= $telefone; ?>"><?= $telefone; ?></a></p>
            
            <p class="card-text">Email: <a href="mailto:<?= $email; ?>"><?= $email; ?></a></p>
            
            <a  target="_blank" href="https://vestibular.fatec.sp.gov.br/home/" class="btn btn-primary">IR PARA O SITE</a>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" ></script>
    <script src="js/script.js"></script>
</body>
</html>
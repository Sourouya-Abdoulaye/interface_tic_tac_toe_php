
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Jeu du Morpion</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>

    <main>
        <?php
            require_once 'traitement.php';
        ?>

        <a href="/?recomencer=1">
            <button type="submit" id='recomencer' > <?=$message?> </button>
        </a>
    </main>
   
   
</body>
</html>

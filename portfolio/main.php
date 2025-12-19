<!-- header.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Portfolio IA'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- index.php -->
<?php
$pageTitle = "Accueil - Portfolio IA";
include 'header.php';
?>
    <section id="hero">
    <h1>Bienvenue sur mon Portfolio</h1>
    <p>Découvrez mes projets en IA</p>
    </section>
    <main>
</body>


<?php include 'footer.php'; ?>
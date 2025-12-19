<?php
echo "Hello from PHP!";

//variables
$name = "portfolio";
$year = 2024;

echo "<h1>Bienvenue sur $name</h1>";
echo "<p>Annee: $year</p>";

//tableaux
$technologies = ["HTML","CSS","JavaScript","PHP"];

echo "<ul>";
foreach ($technologies as $tech) {
    echo "<li>$tech</li>";
}
echo "</ul>";

//fonctions
function great($name) {
    return "Bonjour, $name!";
}

echo great("Etudiant");
?>
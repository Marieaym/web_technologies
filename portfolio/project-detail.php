<?php
// project-detail.php
require_once 'config/database.php';

// Récupérer l'ID depuis l'URL
$id = $_GET['id'] ?? 0;

// Préparer la requête
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

// Si le projet n'existe pas
if (!$project) {
    header('Location: projects.php');
    exit;
}

$pageTitle = $project['title'];
include 'header.php';
?>

<section id="project-detail">
    <div class="container">
        <a href="projects.php" class="back-link">← Retour aux projets</a>

        <div class="project-detail-content">
            <img src="/portfolio/assets/images/NLP.jpg"
                 alt="alternative"
                 class="project-detail-image">

            <span class="category-badge">
                <?php echo htmlspecialchars($project['category']); ?>
            </span>

            <h1><?php echo htmlspecialchars($project['title']); ?></h1>

            <p class="project-description">
                <?php echo nl2br(htmlspecialchars($project['description'])); ?>
            </p>

            <h3>Technologies utilisées</h3>
            <div class="project-tags">
                <?php
                $techs = explode(',', $project['technologies']);
                foreach ($techs as $tech) {
                    echo '<span class="tag">' . htmlspecialchars(trim($tech)) . '</span>';
                }
                ?>
            </div>

            <?php if ($project['github_url']): ?>
                <a href="<?php echo htmlspecialchars($project['github_url']); ?>"
                   target="_blank"
                   class="btn btn-github">
                    Voir sur GitHub
                </a>
            <?php endif; ?>

            <?php if ($project['demo_url']): ?>
                <a href="<?php echo htmlspecialchars($project['demo_url']); ?>"
                   target="_blank"
                   class="btn btn-demo">
                    Voir la démo
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
<style>
     /* header et nav */
header {
    background-color: #ffffff;
    border-bottom: 1px solid #e5e5e5;
    padding: 1rem 0;
    position: sticky;
    top: 0;
    z-index: 100;
}

nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 1.5rem;
    font-weight: 600;
    color: #333;
}

.nav-links {
    display: flex;
    list-style: none;
    gap: 2rem;
}

.nav-links a {
    text-decoration: none;
    color: #666;
    font-weight: 400;
    transition: color 0.3s;
}   
/* =============================== */
/* SECTION DÉTAIL DE PROJET        */
/* =============================== */

#project-detail {
    padding: 6rem 0;
    background-color: #f7f9fc; /* Utiliser le même fond que la liste */
}

/* Le conteneur générique est ici ajusté pour le centrage des détails */
.container {
    max-width: 1000px; /* Largeur optimale pour le contenu de détail */
    margin: 0 auto;
    padding: 0 1.5rem;
}

/* Conteneur principal qui enveloppe le contenu détaillé */
.project-detail-content {
    background-color: #ffffff;
    padding: 2.5rem;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
}

.back-link {
    display: inline-block;
    margin-bottom: 2rem;
    color: #5d5e60ff;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    transition: color 0.2s;
}

.back-link:hover {
    color: #2c3e50;
}

.project-detail-image {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 2rem;
}

.project-detail-content h1 {
    font-size: 3rem;
    color: #2c3e50;
    margin-top: 0.5rem;
    margin-bottom: 1.5rem;
    border-bottom: 2px solid #ecf0f1;
    padding-bottom: 0.5rem;
}

.project-description {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #34495e;
    margin-bottom: 2rem;
}

.project-detail-content h3 {
    font-size: 1.5rem;
    color: #2c3e50;
    margin-top: 2.5rem;
    margin-bottom: 1rem;
}

.project-tags {
    margin-bottom: 2.5rem;
}

/* Style des tags/technologies */
.tag {
    display: inline-block;
    background-color: #ecf0f1;
    color: #34495e;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    margin-right: 0.7rem;
    margin-bottom: 0.7rem;
    font-weight: 500;
}

/* Boutons GitHub et Démo */
.btn {
    display: inline-block;
    padding: 0.9rem 2rem;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 700;
    margin-right: 1.5rem;
    margin-top: 1.5rem;
    transition: background-color 0.3s, box-shadow 0.3s, transform 0.2s;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn:active {
    transform: translateY(1px);
}

.btn-github {
    background-color: #24292e; /* Couleur GitHub */
    color: #ffffff;
}

.btn-github:hover {
    background-color: #33383d;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

.btn-demo {
    background-color: #5d5e60ff; /* Votre couleur d'accentuation */
    color: #ffffff;
}

.btn-demo:hover {
    background-color: #4a4b4d;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

/* Média Query pour les petits écrans */
@media (max-width: 768px) {
    .project-detail-content {
        padding: 1.5rem;
    }
    .project-detail-content h1 {
        font-size: 2rem;
    }
    .project-detail-image {
        max-height: 300px;
    }
    /* Les boutons prennent toute la largeur sur mobile */
    .btn {
        display: block;
        width: 100%;
        margin-right: 0;
        margin-bottom: 1rem;
    }
}
</style>
<?php include 'footer.php'; ?>
<?php
// projects.php
require_once 'config/database.php';

// Définition du titre de la page
$pageTitle = "Nos Projets Récents";
include 'header.php';

// 1. Récupération des données depuis la base de données
try {
    // Requête pour sélectionner tous les projets
    $stmt = $pdo->query("SELECT id, title, category, description, image FROM projects ORDER BY id DESC");
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    // Gestion simple des erreurs de base de données
    $errorMessage = "Erreur de base de données : " . $e->getMessage();
    $projects = []; // Assure que la variable projects est définie
}
?>

<section id="projects">
    <div class="container">
        <h1 class="page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>

        <?php if (isset($errorMessage)): ?>
            <p class="error-message"><?php echo $errorMessage; ?></p>
        <?php elseif (empty($projects)): ?>
            <p class="no-projects">Aucun projet n'est disponible pour le moment. Revenez bientôt !</p>
        <?php else: ?>
            
            <div class="projects-grid">
                
                <?php foreach ($projects as $project): ?>
                
                <div class="project-card">
                    <img src="/portfolio/assets/images/NLP.jpg"
                         alt="alternative"
                         class="project-image">
                    
                    <div class="card-content">
                        <span class="category-badge">
                            <?php echo htmlspecialchars($project['category']); ?>
                        </span>

                        <h2>
                            <a href="project-detail.php?id=<?php echo htmlspecialchars($project['id']); ?>">
                                <?php echo htmlspecialchars($project['title']); ?>
                            </a>
                        </h2>

                        <p>
                            <?php
                            $shortDesc = substr(strip_tags($project['description']), 0, 100);
                            echo htmlspecialchars($shortDesc) . (strlen($project['description']) > 100 ? '...' : '');
                            ?>
                        </p>
                        
                        <a href="project-detail.php?id=<?php echo htmlspecialchars($project['id']); ?>"
                           class="btn-detail">
                            Voir le détail →
                        </a>
                    </div>
                </div>
                
                <?php endforeach; ?>
                
            </div>
            
        <?php endif; ?>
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

.nav-links a:hover {
    color: #333;
}
/* =============================== */
/* SECTION PROJECTS                */
/* =============================== */

#projects {
    padding: 6rem 0;
    /* Couleur de fond plus douce, moins de contraste */
    background-color: #f7f9fc; 
}

/* 🎯 Conteneur général (pour s'assurer que le contenu est centré) */
.container {
    max-width: 1200px; /* Augmenter la largeur maximale pour plus de projets */
    margin: 0 auto;
    padding: 0 1.5rem;
}

.page-title {
    text-align: center;
    font-size: 3.2rem; /* Légèrement plus grand */
    font-weight: 800; /* Plus impactant */
    color: #2c3e50; /* Couleur plus profonde */
    margin-bottom: 3.5rem;
    position: relative;
}

/* Ajout d'un trait sous le titre pour l'effet visuel */
.page-title::after {
    content: '';
    display: block;
    width: 60px;
    height: 4px;
    background-color: #5d5e60ff; /* Couleur d'accent (bleu) */
    margin: 10px auto 0;
    border-radius: 2px;
}

/* 🎯 Grille : utilise CSS Grid pour organiser les cartes */
.projects-grid {
    display: grid;
    /* Reste excellent : s'adapte à 300px min */
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); 
    gap: 2rem;
}

/* Style de la carte individuelle */
.project-card {
    background-color: #ffffff;
    border-radius: 10px; /* Légèrement plus arrondi */
    overflow: hidden; 
    /* Ombre plus douce et plus éloignée pour un effet de flottement plus marqué */
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%; 
    display: flex;
    flex-direction: column;
}

.project-card:hover {
    transform: translateY(-8px); /* Flottement accru */
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.project-image {
    width: 100%;
    height: 220px; /* Légèrement plus haut pour l'impact visuel */
    object-fit: cover; 
    /* Légère transition sur l'image au survol */
    transition: transform 0.5s ease;
}

.project-card:hover .project-image {
    transform: scale(1.05); /* Effet zoom doux au survol */
}

.card-content {
    padding: 1.8rem 1.5rem; /* Plus d'espace vertical */
    flex-grow: 1; 
    display: flex;
    flex-direction: column;
}

.card-content h2 {
    font-size: 1.6rem; 
    margin-top: 0.5rem;
    margin-bottom: 0.8rem;
}

.card-content h2 a {
    color: #2c3e50;
    text-decoration: none;
    transition: color 0.2s;
}

.card-content h2 a:hover {
    color: #5d5e60ff; /* Changement de couleur au survol pour l'accent */
}

.card-content p {
    color: #7f8c8d; /* Gris de texte plus doux */
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

/* Bouton / Lien de détail */
.btn-detail {
    display: inline-block;
    margin-top: auto; 
    color: #5d5e60ff; /* Couleur d'accent (bleu) */
    text-decoration: none;
    font-weight: 700; /* Plus d'emphase */
    padding-bottom: 2px; /* Pour simuler un trait d'union plus facile */
    border-bottom: 2px solid transparent;
    transition: border-bottom 0.2s, color 0.2s;
}

.btn-detail:hover {
    color: #5d5e60ff;
    border-bottom: 2px solid #5d5e60ff;
}

/* Réutilisation du style de badge */
.category-badge {
    display: inline-block;
    background-color: #ecf0f1; /* Fond très clair */
    color: #8e44ad; /* Couleur d'accentuation violette ou différente du bleu */
    padding: 0.4rem 0.9rem;
    border-radius: 20px; /* Puces plus rondes */
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

/* Messages d'erreur et d'absence de projets */
.error-message, .no-projects {
    text-align: center;
    font-size: 1.2rem;
    color: #e74c3c; /* Rouge d'erreur plus doux */
    padding: 2rem;
    border: 1px solid #f9dcdc;
    background-color: #ffeaea;
    border-radius: 8px;
    margin: 2rem auto;
    max-width: 700px;
}

/* Media Query pour les petits écrans */
@media (max-width: 768px) {
    .page-title {
        font-size: 2.5rem;
    }
    #projects {
        padding: 4rem 0;
    }
    .projects-grid {
        /* Permet de passer à une seule colonne sur mobile si minmax est trop grand,
           mais votre configuration auto-fit est déjà très bonne. */
        gap: 1.5rem; 
    }
}
</style>
<?php include 'footer.php'; ?>
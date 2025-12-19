
<?php
require 'database.php';
// echo "<h3>Liste des bases de donnees :</h3>";
// $stmt = $pdo->query("SHOW DATABASES");

// $databases = $stmt->fetchALL();

// echo "<pre>";
// print_r($databases);
// echo "</pre>";

// echo "<h3>Tables dans portfolio_db :</h3>";
// $stmt = $pdo->query("SHOW TABLES");
// $tables = $stmt->fetchALL();

// echo "<pre>";
// print_r($tables);
// echo("</pre>");

// echo "<h3>Test SELECT :</h3>";
// $stmt = $pdo->query("SELECT * FROM projects LIMIT 5");
// $projects = $stmt->fetchALL();

// echo "<pre>";
// print_r($projects);
// echo "</pre>";



$pageTitle = "Accueil";
include '../header.php';
require_once 'database.php';

$stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
$projects = $stmt->fetchAll();
?>

<section id="projects">
    <div class="container">
        <h1>Mes Projets</h1>

        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
                <div class="project-card">
                    <img src="assets/images/NLP.jpg"
                         alt="alternative">
                    <div class="project-card-content">
                        <span class="category-badge">
                            <?php echo htmlspecialchars($project['category']); ?>
                        </span>
                        <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p><?php echo htmlspecialchars($project['description']); ?></p>

                        <?php
                        $techs = explode(',', $project['technologies']);
                        echo '<div class="project-tags">';
                        foreach ($techs as $tech) {
                            echo '<span class="tag">' . htmlspecialchars(trim($tech)) . '</span>';
                        }
                        echo '</div>';
                        ?>

                        <a href="project-detail.php?id=<?php echo $project['id']; ?>"
                           class="btn-details">Voir détails</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<style>
/* ================================================= */
/* 1. RESET ET VARIABLES GLOBALES */
/* ================================================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    /* Palette de Couleurs */
    --primary-color: #2563eb; 
    --primary-hover: #1d4ed8;
    --text-dark: #111827;     
    --text-muted: #4b5563;    
    --bg-light: #f9fafb;      
    --bg-card: #ffffff;       
    --border-color: #e5e7eb;  

    /* Typographie */
    --font-weight-bold: 700;
    --font-weight-extra-bold: 800;
    --border-radius-base: 8px;
    --border-radius-large: 12px;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    line-height: 1.65; /* Augmenté pour la lisibilité */
    color: var(--text-dark);
    background-color: var(--bg-light);
}

.container {
    max-width: 1300px; 
    margin: 0 auto;
    padding: 0 25px; 
}


/* 2. HEADER ET NAVIGATION */

header {
    background-color: var(--bg-card);
    border-bottom: 1px solid var(--border-color);
    
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
    padding: 1.25rem 0; 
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
    font-size: 1.75rem;
    font-weight: var(--font-weight-bold);
    color: var(--primary-color);
}

.nav-links {
    display: flex;
    list-style: none;
    gap: 3rem;
}

.nav-links a {
    text-decoration: none;
    color: var(--text-muted);
    font-weight: 500;
    transition: color 0.3s;
}

.nav-links a:hover {
    color: var(--primary-color);
}


/* 3. SECTION HERO */

.hero {
    background-color: var(--bg-card);
    padding: 7rem 0; 
    text-align: center;
    border-bottom: 1px solid var(--border-color); 
}

.hero-content {
    max-width: 900px;
    margin: 0 auto;
}

.hero-label {
    display: inline-block;
    background-color: #eff6ff;
    color: var(--primary-color);
    padding: 0.5rem 1.25rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.hero h1 {
    font-size: 4.25rem; 
    font-weight: var(--font-weight-extra-bold);
    margin-bottom: 1.75rem;
    color: var(--text-dark);
    line-height: 1.1;
}

.text-gradient {
    color: var(--primary-color);
}

.hero p {
    font-size: 1.25rem;
    color: var(--text-muted);
    margin-bottom: 3rem;
    line-height: 1.7;
}

/* Boutons Généralistes */
.btn {
    padding: 1rem 2.5rem;
    text-decoration: none;
    border-radius: var(--border-radius-base);
    font-weight: 600;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 1rem;
}

.btn-primary {
    background-color: var(--primary-color);
    color: #ffffff;
    border: 1px solid var(--primary-color);
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2); 
}

.btn-primary:hover {
    background-color: var(--primary-hover);
    box-shadow: 0 6px 12px rgba(37, 99, 235, 0.3);
    transform: translateY(-2px);
}

.btn-outline {
    background-color: transparent;
    color: var(--text-dark);
    border: 1px solid var(--border-color);
    box-shadow: none;
}

.btn-outline:hover {
    background-color: #f1f5f9;
    border-color: #cbd5e1;
    color: var(--primary-color);
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 5rem;
    margin-top: 4rem;
}

.stat-number {
    font-size: 2.75rem;
    font-weight: var(--font-weight-extra-bold);
    color: var(--primary-color);
}

.stat-label {
    font-size: 0.95rem;
    color: var(--text-muted);
    margin-top: 0.5rem;
}


/* 4. SECTION PROJETS (GRILLE) */

#projets {
    padding: 7rem 0;
    background-color: var(--bg-light);
}

.section-header {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 5rem;
}

.section-title {
    font-size: 3rem;
    font-weight: var(--font-weight-extra-bold);
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.section-description {
    font-size: 1.15rem;
    color: var(--text-muted);
    line-height: 1.8;
}

.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
    gap: 3rem;
    margin-top: 4rem;
}

.project-card {
    background-color: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius-large);
    overflow: hidden;
    /* Ombre par défaut plus subtile */
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}

.project-card:hover {
    transform: translateY(-7px); 
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
}

.project-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.project-content {
    padding: 2rem;
}

.category-badge {
   
    display: inline-block;
    padding: 0.3rem 0.8rem;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 600;
    background-color: #f3f4f6;
    color: var(--text-muted);
    margin-bottom: 0.75rem;
}

.project-content h3 {
    font-size: 1.5rem;
    font-weight: var(--font-weight-bold);
    color: var(--text-dark);
    margin-bottom: 0.8rem;
}

.project-description {
    color: var(--text-muted);
    margin-bottom: 1.5rem;
    line-height: 1.6;
    font-size: 0.95rem;
}

.project-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
    padding-top: 1.25rem;
    border-top: 1px solid #f3f4f6; 
    margin-top: 1.5rem;
}

.tag {
    color: #4b5563;
    padding: 0.35rem 0.75rem;
    font-size: 0.8rem;
    font-weight: 500;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    background-color: #f9fafb;
}


/* 5.(project-detail.php) */

#project-detail {
    padding: 5rem 0;
    background-color: var(--bg-card);
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    color: var(--primary-color);
    font-weight: 500;
    margin-bottom: 3rem;
    transition: color 0.2s;
}

.back-link:hover {
    color: var(--primary-hover);
}

.project-detail-content {
    max-width: 900px;
    margin: 0 auto;
}

.project-detail-image {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
    border-radius: var(--border-radius-large);
    margin-bottom: 2rem;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.project-detail-content h1 {
    font-size: 3rem;
    font-weight: var(--font-weight-extra-bold);
    margin-top: 0.5rem;
    margin-bottom: 1.5rem;
    color: var(--text-dark);
}

.project-detail-content h3 {
    font-size: 1.75rem;
    font-weight: var(--font-weight-bold);
    color: var(--text-dark);
    margin-top: 3rem;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--border-color);
}

/* Boutons GitHub / Démo */
.btn-github {
    
    margin-right: 1rem;
    background-color: var(--text-dark);
    color: #ffffff;
    border: 1px solid var(--text-dark);
    box-shadow: 0 4px 10px rgba(17, 24, 39, 0.2);
}

.btn-github:hover {
    background-color: #374151;
    box-shadow: 0 6px 12px rgba(17, 24, 39, 0.3);
}

.btn-demo {
    /* Utilise le style du bouton primaire */
    background-color: var(--primary-color);
    color: #ffffff;
}

/* ================================================= */
/* 6. RESPONSIVE DESIGN */


@media (max-width: 1024px) {
    .container {
        padding: 0 20px;
    }
    .hero h1 {
        font-size: 3.5rem;
    }
}

@media (max-width: 640px) {
    .container {
        padding: 0 15px;
    }

    .hero h1 {
        font-size: 2.5rem;
    }

    .section-title {
        font-size: 2rem;
    }
    
    .hero-buttons {
        flex-direction: column;
        gap: 1rem;
    }
    
    .nav-links {
        display: none; /* Cache les liens de navigation sur mobile (souvent géré par un menu hamburger en JS) */
    }
}
</style>
 

<?php include '../footer.php'; ?>
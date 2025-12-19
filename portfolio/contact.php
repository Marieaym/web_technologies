<?php
// contact.php
$pageTitle = "Contact";
include 'header.php';
require_once 'config/database.php';

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer et nettoyer les données
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation
    if (empty($name) || strlen($name) < 3) {
        $errors[] = "Le nom doit contenir au moins 3 caractères";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide";
    }

    if (empty($message) || strlen($message) < 10) {
        $errors[] = "Le message doit contenir au moins 10 caractères";
    }

    // Si pas d'erreurs, insérer en base
    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)"
        );

        if ($stmt->execute([$name, $email, $message])) {
            $success = "Message envoyé avec succès !";
            // Réinitialiser les variables
            $name = $email = $message = '';
        } else {
            $errors[] = "Erreur lors de l'envoi du message";
        }
    }
}
?>

<section id="contact">
    <div class="container">
        <h1>Contactez-moi</h1>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" class="contact-form">
            <div class="form-group">
                <label for="name">Nom complet</label>
                <input type="text" id="name" name="name"
                       value="<?php echo htmlspecialchars($name ?? ''); ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?php echo htmlspecialchars($email ?? ''); ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required><?php
                    echo htmlspecialchars($message ?? '');
                ?></textarea>
            </div>

            <button type="submit">Envoyer</button>
        </form>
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
/* STYLES GÉNÉRAUX & CONTENEUR     */
/* =============================== */

/* Le conteneur générique est ici ajusté pour le centrage */
.container {
    max-width: 800px; /* Limite la largeur du contenu principal */
    margin: 0 auto;    /* Centre le conteneur */
    padding: 0 1.5rem; /* Espace sur les côtés sur mobile */
}

/* Section Contact */
#contact {
    padding: 6rem 0;
    background-color: #f8f8f8;
}

#contact h1 {
    text-align: center;
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 3rem;
}

/* =============================== */
/* STYLES DU FORMULAIRE CONTACT    */
/* (Optimisé pour votre HTML)      */
/* =============================== */

.contact-form {
    background-color: #ffffff;
    padding: 2.5rem;
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: box-shadow 0.3s ease;
}

.contact-form:hover {
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #333;
    font-weight: 600;
    font-size: 0.95rem;
}

/* Styles pour tous les champs (input, textarea) */
input[type="text"],
input[type="email"],
textarea {
    width: 100%;
    padding: 1rem; /* Augmentation du padding pour un meilleur toucher */
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    font-family: inherit;
    font-size: 1rem;
    color: #333;
    background-color: #fcfcfc;
    transition: border-color 0.2s, box-shadow 0.2s;
}

input[type="text"]:focus,
input[type="email"]:focus,
textarea:focus {
    outline: none;
    border-color: #5d5e60ff; /* Couleur de focus bleue pour un look moderne */
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
    background-color: #ffffff;
}

textarea {
    resize: vertical;
    min-height: 150px;
}

/* Style du bouton d'envoi */
button[type="submit"] {
    width: 100%;
    background-color: #5d5e60ff; /* Bleu vibrant comme couleur principale */
    color: #ffffff;
    padding: 1rem;
    border: none;
    border-radius: 4px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    transition: background-color 0.3s, transform 0.2s;
}

button[type="submit"]:hover {
    background-color: #5d5e60ff;
    transform: translateY(-2px); /* Effet léger au survol */
}

/* =============================== */
/* MESSAGES D'ALERTE (PHP)         */
/* =============================== */

.alert {
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    border-radius: 4px;
    font-size: 1rem;
    font-weight: 500;
    list-style: none;
}

/* Alerte de Succès (Vert) */
.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

/* Alerte d'Erreur (Rouge) */
.alert-error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-error ul {
    margin: 0;
    padding-left: 1.5rem; /* Ajout d'une indentation pour les points de liste */
    list-style-type: disc;
}
</style>

<?php include 'footer.php'; ?>
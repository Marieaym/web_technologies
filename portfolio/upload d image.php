<?php
// upload.php (sera utilisé en semaine 4 dans l'admin)

function uploadImage($file) {
    $errors = [];
    $maxSize = 5 * 1024 * 1024; // 5 MB
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];

    // Vérifier qu'un fichier a été uploadé
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Erreur lors de l'upload";
        return ['success' => false, 'errors' => $errors];
    }

    // Vérifier la taille
    if ($file['size'] > $maxSize) {
        $errors[] = "Le fichier est trop volumineux (max 5MB)";
    }

    // Vérifier le type
    if (!in_array($file['type'], $allowedTypes)) {
        $errors[] = "Type de fichier non autorisé";
    }

    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }

    // Générer un nom unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $destination = 'uploads/' . $filename;

    // Déplacer le fichier
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $destination];
    }

    return ['success' => false, 'errors' => ['Erreur lors de la sauvegarde']];
}

// Utilisation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $result = uploadImage($_FILES['image']);

    if ($result['success']) {
        $imagePath = $result['filename'];
        // Utiliser $imagePath pour l'insertion en base
    } else {
        $errors = $result['errors'];
    }
}
?>
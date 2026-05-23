<?php
// Fichier à placer à la racine du projet (ex: /projet18/create_admin.php)
// À exécuter une seule fois, puis à SUPPRIMER impérativement.

require_once 'config.php';
require_once 'includes/functions.php';

// --- Paramètres du nouvel administrateur (MODIFIEZ ICI) ---
$email = "monadmin@orientation.cm";      // Nouvel email
$password = "AdminSecure2025!";          // Nouveau mot de passe (min 6 caractères)
$nom = "Admin";
$prenom = "Principal";
// ---------------------------------------------------------

// Vérifier si cet email existe déjà
$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    die("❌ Un utilisateur avec cet email existe déjà. Veuillez choisir un autre email ou supprimer l'existant.");
}

// Hachage du mot de passe
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insertion du nouvel administrateur
$sql = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, actif, date_inscription) 
        VALUES (:nom, :prenom, :email, :mdp, 'admin', 1, NOW())";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':nom' => $nom,
    ':prenom' => $prenom,
    ':email' => $email,
    ':mdp'   => $hash
]);

echo "<h1>✅ Administrateur créé avec succès !</h1>";
echo "<p><strong>Email :</strong> " . htmlspecialchars($email) . "</p>";
echo "<p><strong>Mot de passe :</strong> " . htmlspecialchars($password) . "</p>";
echo "<p><a href='auth/login.php'>Se connecter</a></p>";
echo "<hr><p style='color:red;'>⚠️ <strong>Supprimez immédiatement ce fichier (create_admin.php) pour des raisons de sécurité !</strong></p>";


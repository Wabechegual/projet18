<?php
require_once 'config.php';

echo "<h1>📨 Initialisation des messages automatiques</h1>";

// Créer la table si elle n'existe pas
$sql = "
CREATE TABLE IF NOT EXISTS modeles_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    contenu TEXT NOT NULL,
    actif TINYINT(1) DEFAULT 1
);
";
$pdo->exec($sql);
echo "<p>✅ Table 'modeles_messages' créée</p>";

// Insérer les modèles
$modeles = [
    [1, 'Félicitations - Excellent score', "Félicitations {prenom} ! 🎉\n\nVous avez obtenu un excellent score de {score}% au questionnaire d'orientation. Votre profil correspond parfaitement aux métiers recommandés.\n\n📊 Résultats :\n- Score : {score}%\n- Niveau : {niveau}\n- Bonnes réponses : {bonnes}/{total}\n- Filière : {filiere}\n\nJe vous invite à consulter les ressources suggérées pour approfondir vos connaissances.\n\nN'hésitez pas à me contacter pour un entretien personnalisé.\n\nBravo pour ce travail ! 👏", 1],
    [2, 'Bon score - À renforcer', "Bonjour {prenom},\n\nBon travail ! Vous avez obtenu un score de {score}% au questionnaire. Vous avez de bonnes bases dans votre domaine.\n\n📊 Résultats :\n- Score : {score}%\n- Niveau : {niveau}\n- Bonnes réponses : {bonnes}/{total}\n- Filière : {filiere}\n\nJe vous recommande de consulter les ressources pédagogiques pour renforcer vos compétences.\n\nRestez motivé ! 💪", 1],
    [3, 'Score moyen - Besoin de travail', "Bonjour {prenom},\n\nJ'ai pris connaissance des résultats de votre questionnaire. Votre score de {score}% montre que vous avez besoin de consolider certaines compétences.\n\n📊 Résultats :\n- Score : {score}%\n- Niveau : {niveau}\n- Bonnes réponses : {bonnes}/{total}\n- Filière : {filiere}\n\nNe vous découragez pas ! Je vous conseille vivement de consulter les ressources recommandées.\n\nJe reste disponible pour vous aider. 📚", 1],
    [4, 'Score faible - Accompagnement renforcé', "Bonjour {prenom},\n\nJ'ai pris connaissance des résultats de votre questionnaire. Votre score de {score}% indique que vous auriez besoin d'un accompagnement plus personnalisé.\n\n📊 Résultats :\n- Score : {score}%\n- Niveau : {niveau}\n- Bonnes réponses : {bonnes}/{total}\n- Filière : {filiere}\n\nJe vous propose de prendre rendez-vous avec moi pour discuter de votre parcours et des axes d'amélioration.\n\nEnsemble, nous allons construire votre plan de progression. 🤝", 1]
];

foreach ($modeles as $m) {
    $stmt = $pdo->prepare("INSERT IGNORE INTO modeles_messages (id, titre, contenu, actif) VALUES (?, ?, ?, ?)");
    $stmt->execute([$m[0], $m[1], $m[2], $m[3]]);
}
echo "<p>✅ Modèles de messages insérés</p>";

echo "<h2>🎉 Initialisation terminée !</h2>";
echo "<p><a href='etudiant/dashboard.php'>Aller au tableau de bord</a></p>";
?>
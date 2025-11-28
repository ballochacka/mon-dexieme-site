<?php
// Connexion à la base de données "test2"
$conn = new 
mysqli("localhost","root","","test2");

// Vérifie la connexion
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Récupère les données du formulaire
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$motdepasse = $_POST['motdepasse'];
$date_naissance = $_POST['date_naissance'];
$pays = $_POST['pays'];

// Requête d'insertion
$sql = "INSERT INTO visiteurs (nom, prenom, motdepasse, date_naissance, pays)
        VALUES ('$nom', '$prenom', '$motdepasse', '$date_naissance', '$pays')";

if ($conn->query($sql) === TRUE) {
    echo "Données enregistrées avec succès.";
} else {
    echo "Erreur : " . $conn->error;
}

$conn->close();
?>
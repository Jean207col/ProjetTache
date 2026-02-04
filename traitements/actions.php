<?php
require_once "requete.php";

/* AJOUT */
if (isset($_POST['ajouterTache'])) {
        $titre = $_POST["titre"];
        $description = $_POST["description"];
        $priorite = $_POST["priorite"];
        $date_limite = $_POST["date_limite"];
        $responsable = $_POST["responsable"];
    extract($_POST);
    if (addTache($titre, $description, $priorite, $date_limite, $responsable)) {
        header("http://localhost/groupedeux/Projet/?page=dashboard");
    }
}

/* SUPPRESSION */
if (isset($_GET['supprimer'])) {
    extract($_GET);
    deleteTache($id);
    header("http://localhost/groupedeux/Projet/?page=dashboard");
}

/* CHANGER STATUT */
if (isset($_GET['changerStatut'])) {
    extract($_GET);
    updateStatut($id, $statut);
    header("http://localhost/groupedeux/Projet/?page=dashboard");
}

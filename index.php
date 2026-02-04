<?php
$dossierPublic = "http://localhost/groupedeux/Projet/public/";
    include_once("includes/header.php");
    include_once("includes/navbar.php");
    include_once("includes/sidebar.php");
    include_once("traitements/requete.php");
    $listTaches = getTaches();

    $view = isset($_GET['page']) ? $_GET['page'] : 'accueil';
    if (file_exists("pages/$view.php")) {
        include_once("pages/$view.php");
    }else{
        include_once("pages/error404.php");
    }
    include_once("includes/footer.php");
?>
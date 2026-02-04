<?php
require_once "db.php";

function getTaches() {
    global $pdo;
    $exe = $pdo->query("SELECT * FROM taches ORDER BY date_limite");
    return $exe->fetchAll();
}
function getTachesFiltrees($motcle, $statut, $priorite)
{
    global $pdo;

    $sql = "SELECT * FROM taches WHERE 1=1";

    if ($motcle != '') {
        $sql .= " AND (titre LIKE :motcle OR description LIKE :motcle)";
    }

    if ($statut != '') {
        $sql .= " AND statut = :statut";
    }

    if ($priorite != '') {
        $sql .= " AND priorite = :priorite";
    }

    $stmt = $pdo->prepare($sql);

    if ($motcle != '') {
        $stmt->bindValue(':motcle', "%$motcle%");
    }
    if ($statut != '') {
        $stmt->bindValue(':statut', $statut);
    }
    if ($priorite != '') {
        $stmt->bindValue(':priorite', $priorite);
    }

    $stmt->execute();
    return $stmt->fetchAll();
}

function addTache($titre, $description, $priorite, $date_limite, $responsable) {
    global $pdo;
    $st = $pdo->prepare(
        "INSERT INTO taches 
        (titre, description, priorite, statut, date_creation, date_limite, responsable)
        VALUES (?, ?, ?, 'à faire', CURDATE(), ?, ?)"
    );
    return $st->execute([$titre, $description, $priorite, $date_limite, $responsable]);
}

function deleteTache($id) {
    global $pdo;
    $st = $pdo->prepare("DELETE FROM taches WHERE id=?");
    return $st->execute([$id]);
}

function updateStatut($id, $statut) {
    global $pdo;
    $st = $pdo->prepare("UPDATE taches SET statut=? WHERE id=?");
    return $st->execute([$statut, $id]);
}
?>
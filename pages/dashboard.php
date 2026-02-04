<?php
require_once "traitements/requete.php";
$listTaches = getTaches();
$motcle   = $_GET['motcle'];
$statut   = $_GET['statut'] ;
$priorite = $_GET['priorite'];

$listTaches = getTachesFiltrees($motcle, $statut, $priorite);


$total = count($listTaches);
$terminees = 0;
$retard = 0;

foreach ($listTaches as $T) {
    if ($T['statut'] == 'terminée') $terminees++;
    if ($T['statut'] != 'terminée' && $T['date_limite'] < date('Y-m-d')) $retard++;
}

$pourcentage = ($total > 0) ? round(($terminees*100)/$total) : 0;
?>

<div class="container mt-4">
    <form method="get" class="row g-2 mb-4">
        <input type="hidden" name="page" value="dashboard">

        <div class="col-md-4">
            <input type="text" name="motcle" class="form-control" placeholder="Rechercher (titre ou description)"
                   value="<?= htmlspecialchars($motcle) ?>">
        </div>

        <div class="col-md-3">
            <select name="statut" class="form-control">
                <option value="">-- Statut --</option>
                <option value="à faire" <?= ($statut=="à faire")?'selected':'' ?>>À faire</option>
                <option value="en cours" <?= ($statut=="en cours")?'selected':'' ?>>En cours</option>
                <option value="terminée" <?= ($statut=="terminée")?'selected':'' ?>>Terminée</option>
            </select>
        </div>

        <div class="col-md-3">
            <select name="priorite" class="form-control">
                <option value="">-- Priorité --</option>
                <option value="basse" <?= ($priorite=="basse")?'selected':'' ?>>Basse</option>
                <option value="moyenne" <?= ($priorite=="moyenne")?'selected':'' ?>>Moyenne</option>
                <option value="haute" <?= ($priorite=="haute")?'selected':'' ?>>Haute</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filtrer</button>
        </div>
    </form>


    <div class="row text-center mb-4">
        <div class="col-md-3">
            <div class="alert alert-secondary">Total<br><strong><?= $total ?></strong></div>
        </div>
        <div class="col-md-3">
            <div class="alert alert-success">Terminées<br><strong><?= $terminees ?></strong></div>
        </div>
        <div class="col-md-3">
            <div class="alert alert-info">Avancement<br><strong><?= $pourcentage ?>%</strong></div>
        </div>
        <div class="col-md-3">
            <div class="alert alert-danger">En retard<br><strong><?= $retard ?></strong></div>
        </div>
    </div>


    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Priorité</th>
                <th>Statut</th>
                <th>Date limite</th>
                <th>Responsable</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($listTaches as $key => $T): 
            $enRetard = ($T['statut'] != 'terminée' && $T['date_limite'] < date('Y-m-d'));
        ?>
            <tr class="<?= $enRetard ? 'table-danger' : '' ?>">
                <td><?= $key + 1 ?></td>
                <td><?= htmlspecialchars($T['titre']) ?></td>

                <td>
                    <span class="badge 
                        <?= $T['priorite']=='haute' ? 'bg-danger' : ($T['priorite']=='moyenne' ? 'bg-warning' : 'bg-secondary') ?>">
                        <?= ucfirst($T['priorite']) ?>
                    </span>
                </td>

                <td>
                    <span class="badge 
                        <?= $T['statut']=='terminée' ? 'bg-success' : ($T['statut']=='en cours' ? 'bg-info' : 'bg-secondary') ?>">
                        <?= ucfirst($T['statut']) ?>
                    </span>
                </td>

                <td><?= $T['date_limite'] ?></td>
                <td><?= htmlspecialchars($T['responsable']) ?></td>

                <td>
                    <?php if ($T['statut'] == 'à faire'): ?>
                        <a href="traitements/actions.php?changerStatut=1&id=<?= $T['id'] ?>&statut=en cours"
                           class="btn btn-sm btn-info">En cours</a>
                    <?php elseif ($T['statut'] == 'en cours'): ?>
                        <a href="traitements/actions.php?changerStatut=1&id=<?= $T['id'] ?>&statut=terminée"
                           class="btn btn-sm btn-success">Terminer</a>
                    <?php endif; ?>

                    <a href="traitements/actions.php?supprimer=1&id=<?= $T['id'] ?>"
                       class="btn btn-sm btn-danger">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</div>

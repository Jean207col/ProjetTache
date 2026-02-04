<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

        <div class="card">
            <div class="card-header text-center">
                Nouvelle tâche
            </div>
            <div class="card-body">

                <form action="traitements/actions.php" method="post">

                    <input type="hidden" name="action" value="ajouter">

                    <div class="form-group">
                        <label>Titre</label>
                        <input type="text" name="titre" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Priorité</label>
                        <select name="priorite" class="form-control">
                            <option value="basse">Basse</option>
                            <option value="moyenne">Moyenne</option>
                            <option value="haute">Haute</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Date limite</label>
                        <input type="date" name="date_limite" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Responsable</label>
                        <input type="text" name="responsable" class="form-control" required>
                    </div>

                    <div class="form-group mt-3 text-center">
                        <button type="submit" name="ajouterTache" class="btn btn-primary">
                            Ajouter
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

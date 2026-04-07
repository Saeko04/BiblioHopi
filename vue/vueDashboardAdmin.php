<div class="dashboard-admin-container">
    <h1>Tableau de bord - Bibliothécaire</h1>
    <p class="welcome">Bienvenue, <strong><?= htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']) ?></strong> !</p>
    <a href="#livres-non-rendus" class="btn">Aller aux livres non rendus</a>
    <a href="#statistique" class="btn">Aller aux statistiques</a>
    <h2>Rechercher un livre</h2>
    <form method="GET" action="index.php">
        <!-- Indique l'action pour le contrôleur -->
        <input type="hidden" name="action" value="dashboardAdmin">

        <input type="text" name="titre" placeholder="Titre" value="<?= htmlspecialchars($titre ?? '') ?>">
        <input type="text" name="auteur" placeholder="Auteur" value="<?= htmlspecialchars($auteur ?? '') ?>">

        <select name="cotation">
            <option value="">Toutes les cotations</option>
            <?php foreach ($cotationsDisponibles as $cot) : ?>
                <option value="<?= htmlspecialchars($cot['cotation']) ?>" <?= ($cotation ?? '') == $cot['cotation'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cot['cotation']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Rechercher</button>
    </form>



    <!-- Section ajout de livre -->
    <form method="POST" class="form-ajouter" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= CSRFToken::getToken() ?>">
        <input type="text" name="titre" placeholder="Titre" required>
        <input type="text" name="auteur" placeholder="Auteur" required>
        <input type="date" name="date_sortie" required>
        <input type="text" name="resume" placeholder="Résumé" required>
        <input type="text" name="cotation" placeholder="Cotation">

        <!-- Nouveau champ image -->
        <input type="file" name="image" accept="image/*" required>

        <button type="submit" name="ajouter">Ajouter</button>
    </form>


    <!-- Section liste des livres -->
    <section class="card">
        <h2 id="liste-de-livres">Liste des livres</h2>
        <div class="table-container">
            <table class="table-livres">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Date</th>
                        <th>Résumé</th>
                        <th>Cotation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livres as $livre) : ?>
                        <tr>
                            <td><?= htmlspecialchars($livre['id']) ?></td>
                            <td><?= htmlspecialchars($livre['titre']) ?></td>
                            <td><?= htmlspecialchars($livre['auteur']) ?></td>
                            <td><?= htmlspecialchars($livre['date_sortie']) ?></td>
                            <td class="resume-cell"><?= htmlspecialchars($livre['resume']) ?></td>
                            <td><?= htmlspecialchars($livre['cotation']) ?></td>
                            <td class="actions">
                                <a href="index.php?action=modifier-livre&id=<?= $livre['id'] ?>" class="btn-edit">✏️</a>
                                <form method="POST" onsubmit="return confirm('Supprimer ce livre ?');" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?= CSRFToken::getToken() ?>">
                                    <input type="hidden" name="supprimer" value="<?= $livre['id'] ?>">
                                    <button type="submit" class="btn-delete">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
    <a href="#liste-de-livres" class="btn">Aller à la liste de livres</a>
    <!-- Section livres non rendus -->
    <h2 id="livres-non-rendus">Livres non rendus</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID Emprunt</th>
                    <th>Livre</th>
                    <th>Auteur</th>
                    <th>Emprunteur</th>
                    <th>Date Emprunt</th>
                    <th>Date Limite</th>
                    <th>Jours de retard</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($livresNonRendus)) : ?>
                    <?php foreach ($livresNonRendus as $livre) : ?>
                        <tr>
                            <td><?= htmlspecialchars($livre['id']) ?></td>
                            <td><?= htmlspecialchars($livre['titre']) ?></td>
                            <td><?= htmlspecialchars($livre['auteur']) ?></td>
                            <td><?= htmlspecialchars($livre['prenom'] . ' ' . $livre['nom']) ?></td>
                            <td><?= htmlspecialchars($livre['date_emprunt']) ?></td>
                            <td><?= htmlspecialchars($livre['date_limite']) ?></td>
                            <td>
                                <?php
                                $retard = max(0, intval($livre['jours_depasse']));
                                echo $retard > 0 ? $retard . ' jours' : '-';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">Aucun livre non rendu</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <a href="#liste-de-livres" class="btn">Aller à la liste de livres</a>
    <h2 id="statistique">Statistiques générales</h2>
    <div class="top5-wrapper">
        <div class="top5-container">
            <p><strong>Total de livres :</strong> <?= isset($nbLivres) ? $nbLivres : '0' ?></p>
        </div>
        <div class="top5-container">
            <p><strong>Emprunts en cours :</strong> <?= isset($nbEmpruntsEnCours) ? $nbEmpruntsEnCours : '0' ?></p>
        </div>
        <div class="top5-container">
            <div class="stat-title">Top 5 des livres les plus empruntés</div>
            <div class="top5-list">
                <?php
                $medailles = ['1', '2', '3'];
                $rang = 1;
                foreach ($topLivres as $livre) :
                    $classeRang = $rang <= 3 ? 'top3' : '';
                ?>
                    <div class="top5-item <?= $classeRang ?>">
                        <span class="rang"><?= $rang <= 3 ? $medailles[$rang - 1] : $rang ?></span>
                        <span class="titre"><?= htmlspecialchars($livre['titre']) ?></span>
                        <span class="nb-emprunts"><?= $livre['nb_emprunts'] ?> emprunts</span>
                    </div>
                <?php $rang++;
                endforeach; ?>
            </div>
        </div>

    </div>




</div>
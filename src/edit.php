<?php
require_once __DIR__ . '/config/database.php';


//lire et valier l'id
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

if (!$id) {
       die ("Identifient invalide!");
}
//fetcher l'information depuis l'SQL
$stmt = $pdo->prepare('SELECT * FROM formations WHERE id =:id');
$stmt->execute(['id' => $id]);
$formation = $stmt->fetch();
if (!$formation) {
       die("Formation introuvable!");
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="bg-white p-5 rounded-md mb-5">
  <h2 class="text-xl font-bold mb-3">Modifier la formation</h2>

  <form method="post" action="edit.php?id=<?= (int) $formation['id'] ?>">
    <input type="hidden" name="id" value="<?= htmlspecialchars($formation['id'], ENT_QUOTES, 'UTF-8') ?>">

    <label class="block mt-3 font-bold" for="titre">Intitulé</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border"
           type="text" id="titre" name="titre"
           value="<?= htmlspecialchars($formation['titre'], ENT_QUOTES, 'UTF-8') ?>" required>

    <label class="block mt-3 font-bold" for="description">Description</label>
    <textarea class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border"
              id="description" name="description" rows="4" required><?= htmlspecialchars($formation['description'], ENT_QUOTES, 'UTF-8')?></textarea>

    <label class="block mt-3 font-bold" for="category">Catégorie</label>
    <select class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" id="category" name="category">
      <option value="Developpement Web" <?= $formation['category'] === 'Developpement Web' ? 'selected' : '' ?>>Développement Web</option>
      <option value="Design" <?= $formation['category'] === 'Design' ? 'selected' : '' ?> >Design</option>
      <option value="Marketing Digital" <?= $formation['category'] === 'Marketing Digital' ? 'selected' : '' ?> >Marketing Digital</option>
      <option value="Data"<?= $formation['category'] === 'Data' ? 'selected' : '' ?> >Data</option>
      <option value="Management"<?= $formation['category'] === 'Management' ? 'selected' : '' ?> >Management</option>
    </select>

    <label class="block mt-3 font-bold" for="formateur">Formateur</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border"
           type="text" id="formateur" name="formateur"
           value="<?= htmlspecialchars($formation['formateur'], ENT_QUOTES, 'UTF-8') ?>" required>

    <label class="block mt-3 font-bold" for="niveau">Niveau</label>
    <select class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" id="niveau" name="niveau">
      <option value="Debutant" <?= $formation['niveau'] === 'Debutant' ? 'selected' : '' ?> >Débutant</option>
      <option value="Intermediaire"<?= $formation['niveau'] === 'Intermediaire' ? 'selected' : '' ?> >Intermédiaire</option>
      <option value="Avance" <?= $formation['niveau'] === 'Avance' ? 'selected' : '' ?>>Avancé</option>
    </select>

    <label class="block mt-3 font-bold" for="duree_heures">Durée (heures)</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border"
           type="number" id="duree_heures" name="duree_heures" min="1"
           value="<?= htmlspecialchars($formation['duree_heures'], ENT_QUOTES, 'UTF-8') ?>" required>

    <label class="block mt-3 font-bold" for="prix_DH">Prix (DH)</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border"
           type="number" id="prix_DH" name="prix_DH" min="0" step="0.01"
           value="<?= htmlspecialchars($formation['prix_DH'], ENT_QUOTES, 'UTF-8') ?>" required>

    <label class="block mt-3 font-bold" for="date_debut">Date de début</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border"
           type="date" id="date_debut" name="date_debut"
           value="" required>

    <label class="block mt-3 font-bold" for="places">Nombre de places</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border"
           type="number" id="places" name="places" min="1"
           value="" required>

    <label class="block mt-3 font-bold" for="image_url">Image (URL)</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border"
           type="url" id="image_url" name="image_url" placeholder="https://..."
           value="" required>

    <label class="block mt-3 font-bold" for="statut">Statut</label>
    <select class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" id="statut" name="statut">
      <option value="Disponible" >Disponible</option>
      <option value="Complet" >Complet</option>
      <option value="Annule" >Annulé</option>
    </select>

    <div class="mt-4 flex gap-2">
      <button class="inline-block px-3.5 py-2 rounded bg-[#0f6b63] text-white text-base cursor-pointer" type="submit">Mettre à jour</button>
      <a class="inline-block px-3.5 py-2 rounded bg-[#b3261e] text-white no-underline text-base cursor-pointer" href="index.php">Annuler</a>
    </div>
  </form>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
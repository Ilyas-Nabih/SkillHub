<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre       = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category    = $_POST['category'] ?? '';
    $formateur   = trim($_POST['formateur'] ?? '');
    $niveau      = $_POST['niveau'] ?? '';
    $duree       = $_POST['duree_heures'] ?? '';
    $prix        = $_POST['prix_DH'] ?? '';
    $date_debut  = trim($_POST['date_debut'] ?? '');
    $places      = $_POST['places'] ?? '';
    $image_url   = trim($_POST['image_url'] ?? '');
    $statut      = $_POST['statut'] ?? '';

    $stmt = $pdo->prepare(
        'INSERT INTO formations
        (titre, description, category, formateur, niveau, duree_heures, prix_DH, date_debut, places, image_url, statut)
        VALUES
        (:titre, :description, :category, :formateur, :niveau, :duree_heures, :prix_DH, :date_debut, :places, :image_url, :statut)'
    );

    $stmt->execute([
        'titre'        => $titre,
        'description'  => $description,
        'category'     => $category,
        'formateur'    => $formateur,
        'niveau'       => $niveau,
        'duree_heures' => (int) $duree,
        'prix_DH'      => (float) $prix,
        'date_debut'   => $date_debut,
        'places'       => (int) $places,
        'image_url'    => $image_url,
        'statut'       => $statut,
    ]);

    header('Location: index.php?msg=created');
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="bg-white p-5 rounded-md mb-5">
  <h2 class="text-xl font-bold mb-3">Ajouter une formation</h2>

  <form method="post" action="create.php">

    <label class="block mt-3 font-bold" for="titre">Intitulé</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" type="text" id="titre" name="titre" required>

    <label class="block mt-3 font-bold" for="description">Description</label>
    <textarea class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" id="description" name="description" rows="4" required></textarea>

    <label class="block mt-3 font-bold" for="category">Catégorie</label>
    <select class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" id="category" name="category">
      <option value="Developpement Web">Développement Web</option>
      <option value="Design">Design</option>
      <option value="Marketing Digital">Marketing Digital</option>
      <option value="Data">Data</option>
      <option value="Management">Management</option>
    </select>

    <label class="block mt-3 font-bold" for="formateur">Formateur</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" type="text" id="formateur" name="formateur" required>

    <label class="block mt-3 font-bold" for="niveau">Niveau</label>
    <select class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" id="niveau" name="niveau">
      <option value="Debutant">Débutant</option>
      <option value="Intermediaire">Intermédiaire</option>
      <option value="Avance">Avancé</option>
    </select>

    <label class="block mt-3 font-bold" for="duree_heures">Durée (heures)</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" type="number" id="duree_heures" name="duree_heures" min="1" required>

    <label class="block mt-3 font-bold" for="prix_DH">Prix (DH)</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" type="number" id="prix_DH" name="prix_DH" min="0" step="0.01" required>

    <label class="block mt-3 font-bold" for="date_debut">Date de début</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" type="date" id="date_debut" name="date_debut" required>

    <label class="block mt-3 font-bold" for="places">Nombre de places</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" type="number" id="places" name="places" min="1" required>

    <label class="block mt-3 font-bold" for="image_url">Image (URL)</label>
    <input class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" type="url" id="image_url" name="image_url" placeholder="https://..." required>

    <label class="block mt-3 font-bold" for="statut">Statut</label>
    <select class="w-full p-2 mt-1 text-base border border-gray-300 rounded box-border" id="statut" name="statut">
      <option value="Disponible">Disponible</option>
      <option value="Complet">Complet</option>
      <option value="Annule">Annulé</option>
    </select>

    <div class="mt-4 flex gap-2">
      <button class="inline-block px-3.5 py-2 rounded bg-[#0f6b63] text-white text-base cursor-pointer" type="submit">Enregistrer</button>
      <a class="inline-block px-3.5 py-2 rounded bg-[#b3261e] text-white no-underline text-base cursor-pointer" href="index.php">Annuler</a>
    </div>
  </form>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
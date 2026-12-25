<?php
require_once __DIR__ . '/config/database.php';

$stmt = $pdo->query('SELECT * FROM formations ORDER BY id DESC');
$formations = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- MESSAGES (on les affichera dynamiquement avec PHP plus tard) -->
<!-- <p class="bg-[#dff1e6] text-[#124a28] p-2.5 rounded mb-4">La formation a bien été ajoutée.</p> -->

<section class="bg-white p-5 rounded-md mb-5">
  <h2 class="text-xl font-bold mb-3">Catalogue des formations</h2>

  
  <div class="grid grid-cols-[repeat(auto-fill,minmax(250px,1fr))] gap-4">


  <?php foreach ($formations as $info): ?>
    <article class="border border-[#ddd] rounded-md p-4 bg-[#fafafa]">
      <img class="w-full h-[150px] object-cover rounded bg-[#cfd8d5] block mb-2.5"
           src="<?= htmlspecialchars($info['image_url'], ENT_QUOTES, 'UTF-8') ?>"
           alt="<?= htmlspecialchars($info['titre'], ENT_QUOTES, 'UTF-8') ?>">
      <h3 class="m-0 mb-1.5 text-lg font-bold">
        <?= htmlspecialchars($info['titre'], ENT_QUOTES, 'UTF-8') ?>
      </h3>
      <p class="my-1"><?= htmlspecialchars($info['category'], ENT_QUOTES, 'UTF-8') ?></p>
      <p class="my-1">Niveau : <?= htmlspecialchars($info['niveau'], ENT_QUOTES, 'UTF-8') ?></p>
      <p class="my-1 text-[1.2rem] font-bold">
        <?= htmlspecialchars($info['prix_DH'], ENT_QUOTES, 'UTF-8') ?> DH
      </p>
      <p class="my-1">
        <span class="inline-block px-2.5 py-0.5 rounded-xl text-[0.85rem] bg-[#dff1e6] text-[#124a28]">
          <?= htmlspecialchars($info['statut'], ENT_QUOTES, 'UTF-8') ?>
        </span>
      </p>
      <div class="mt-3 flex flex-wrap gap-1.5">
        <a class="inline-block px-3.5 py-2 rounded bg-[#0f6b63] text-white no-underline text-base cursor-pointer"
           href="edit.php?id=<?= $info['id'] ?>">Modifier</a>

        <form class="inline" method="post" action="delete.php"
              onsubmit="return confirm('Supprimer cette formation ?');">
          <input type="hidden" name="id" value="<?= $info['id'] ?>">
          <button class="inline-block px-3.5 py-2 rounded bg-[#b3261e] text-white text-base cursor-pointer" type="submit">Supprimer</button>
        </form>
      </div>
    </article>
<?php endforeach; ?>

    <!-- <article class="border border-[#ddd] rounded-md p-4 bg-[#fafafa]">
      <img class="w-full h-[150px] object-cover rounded bg-[#cfd8d5] block mb-2.5"
           src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600"
           alt="Image de la formation">
      <h3 class="m-0 mb-1.5 text-lg font-bold">PHP et MySQL</h3>
      <p class="my-1">Développement Web</p>
      <p class="my-1">Niveau : Débutant</p>
      <p class="my-1 text-[1.2rem] font-bold">2500 DH</p>
      <p class="my-1">
        <span class="inline-block px-2.5 py-0.5 rounded-xl text-[0.85rem] bg-[#dff1e6] text-[#124a28]">Disponible</span>
      </p>
      <div class="mt-3 flex flex-wrap gap-1.5">
        <a class="inline-block px-3.5 py-2 rounded bg-[#0f6b63] text-white no-underline text-base cursor-pointer" href="show.php?id=1">Voir</a>
        <a class="inline-block px-3.5 py-2 rounded bg-[#0f6b63] text-white no-underline text-base cursor-pointer" href="edit.php?id=1">Modifier</a>

        <form class="inline" method="post" action="delete.php"
              onsubmit="return confirm('Supprimer cette formation ?');">
          <input type="hidden" name="id" value="1">
          <button class="inline-block px-3.5 py-2 rounded bg-[#b3261e] text-white text-base cursor-pointer" type="submit">Supprimer</button>
        </form>
      </div>
    </article> -->
  </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SkillHub</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans max-w-[960px] mx-auto p-4 bg-[#f4f6f5] text-[#222]">

  <header class="bg-[#0f6b63] text-white p-4 rounded-md mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
      <h1 class="m-0 text-2xl font-bold">SkillHub</h1>
      <p class="mt-1 text-sm opacity-90">Gestion du catalogue de formations</p>
    </div>
    <nav class="flex gap-2">
      <a class="inline-block px-3.5 py-2 rounded bg-white/15 hover:bg-white/25 text-white no-underline text-sm font-medium" href="index.php">Catalogue</a>
      <a class="inline-block px-3.5 py-2 rounded bg-white text-[#0f6b63] hover:bg-gray-100 no-underline text-sm font-bold" href="create.php">+ Ajouter</a>
    </nav>
  </header>

  <main>
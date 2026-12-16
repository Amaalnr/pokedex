<?php
// Étape 5 : le catalogue lit maintenant les Pokémon depuis la base de données via PDO.

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/pokemon.php';

$pageTitle = 'Catalogue';
$pokemons = findAllPokemons(getDb());

require __DIR__ . '/partials/header.php';
?>
<p class="status"><?= count($pokemons) ?> Pokémon</p>
<ul class="grid">
  <?php foreach ($pokemons as $pokemon): ?>
  <li>
    <div class="card">
      <span class="card-number">#<?= sprintf('%03d', $pokemon['id']) ?></span>
      <img class="card-image" src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/<?= $pokemon['id'] ?>.png" alt="<?= htmlspecialchars($pokemon['name'], ENT_QUOTES, 'UTF-8') ?>" width="72" height="72">
      <span class="card-name"><?= htmlspecialchars($pokemon['name'], ENT_QUOTES, 'UTF-8') ?></span>
    </div>
  </li>
  <?php endforeach; ?>
</ul>
<?php require __DIR__ . '/partials/footer.php'; ?>
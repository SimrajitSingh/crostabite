<?php helper(['url', 'form']); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Crostabite') ?></title>
  <meta name="description" content="Handcrafted pizzas made fresh and delivered hot to your door.">
  <meta name="csrf-name" content="<?= esc(csrf_token()) ?>">
  <meta name="csrf-hash" content="<?= esc(csrf_hash()) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
</head>
<body class="min-h-screen bg-[#FFF8F0] text-[#171717] page-<?= esc($page ?? '') ?>">
  <?= view('components/header', ['page' => $page ?? '', 'cartCount' => $cartCount ?? 0]) ?>
  <main><?= $this->renderSection('content') ?></main>
  <?php if (($page ?? '') !== 'confirmation'): ?><?= view('components/footer') ?><?php endif; ?>
  <?= view('components/product_modal') ?>

  <script>
    window.CROSTABITE = <?= json_encode([
      'baseUrl' => base_url('/'),
      'products' => $clientProducts ?? [],
      'pizzas' => $pizzas ?? [],
      'sizes' => isset($catalog) ? $catalog->sizes() : [],
      'sizeInches' => isset($catalog) ? $catalog->sizeInches() : [],
      'sizeAdd' => isset($catalog) ? $catalog->sizeAdd() : [],
      'crusts' => isset($catalog) ? $catalog->crusts() : [],
      'crustAdd' => isset($catalog) ? $catalog->crustAdd() : [],
      'toppings' => isset($catalog) ? $catalog->toppings() : [],
      'toppingPrice' => \App\Libraries\PizzaCatalog::TOPPING_PRICE,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  </script>
  <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
  <script src="<?= base_url('assets/js/site.js?v=5') ?>"></script>
</body>
</html>

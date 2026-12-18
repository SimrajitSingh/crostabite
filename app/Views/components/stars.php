<?php $rounded = (int) round((float) $rating); ?>
<div class="flex items-center gap-0.5" aria-label="<?= esc((string) $rating) ?> out of 5 stars">
  <?php for ($i = 1; $i <= 5; $i++): ?>
    <i data-lucide="star" class="w-3.5 h-3.5 <?= $i <= $rounded ? 'fill-yellow-400 text-yellow-400' : 'fill-gray-200 text-gray-200' ?>"></i>
  <?php endfor; ?>
</div>

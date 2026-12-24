<?php
$photos = array_merge([
    ['path' => $room['image_path'], 'alt' => $room['image_alt'], 'caption' => $room['name']],
], $room['gallery']);
?>
<div class="room-gallery" role="region" aria-label="<?= e($room['name']) ?> photo gallery" tabindex="0" data-gallery>
  <div class="gallery-frame">
    <div class="gallery-track">
      <?php foreach ($photos as $index => $photo): ?>
        <figure class="gallery-slide" role="group" aria-label="<?= e(($index + 1) . ' of ' . count($photos)) ?>">
          <img src="<?= e($photo['path']) ?>" alt="<?= e($photo['alt']) ?>" width="768" height="512" <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
        </figure>
      <?php endforeach; ?>
    </div>
    <?php if (count($photos) > 1): ?>
      <button type="button" class="gallery-arrow gallery-previous" aria-label="Previous photo" data-gallery-previous hidden><span aria-hidden="true"></span></button>
      <button type="button" class="gallery-arrow gallery-next" aria-label="Next photo" data-gallery-next hidden><span aria-hidden="true"></span></button>
      <p class="gallery-position" aria-live="polite" aria-atomic="true" data-gallery-position hidden></p>
    <?php endif; ?>
  </div>
  <?php if (count($photos) > 1): ?>
    <div class="gallery-thumbnails" role="group" aria-label="Choose a photo" data-gallery-thumbnails hidden>
      <?php foreach ($photos as $index => $photo): ?>
        <button type="button" class="gallery-thumbnail" aria-label="<?= e('Show photo ' . ($index + 1) . ': ' . $photo['alt']) ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>" data-gallery-index="<?= e($index) ?>"><img src="<?= e($photo['path']) ?>" alt="" width="96" height="64" loading="lazy"></button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

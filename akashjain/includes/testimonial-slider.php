<?php
/**
 * Latest 4 active testimonials slider.
 * Used by index.php and about.php so both pages share the same markup/design.
 * Only data is dynamic - the HTML structure/classes are unchanged, so no CSS changes are needed.
 */
require_once __DIR__ . '/../admin/includes/config.php';
require_once __DIR__ . '/../admin/includes/database.php';

$latestTestimonials = [];

try {
    $stmt = db()->prepare(
        "SELECT name, designation, rating, content
           FROM testimonials
          WHERE status = 'active'
          ORDER BY created_at DESC, id DESC
          LIMIT 4"
    );
    $stmt->execute();
    $latestTestimonials = $stmt->fetchAll();
} catch (Throwable $e) {
    error_log('testimonial-slider.php error: ' . $e->getMessage());
}
?>
<!-- Testimonial Slider Start -->
<div class="testimonial-slider">
    <div class="swiper">
        <div class="swiper-wrapper" data-cursor-text="Drag">

            <?php foreach ($latestTestimonials as $t): ?>
                <?php $rating = max(1, min(5, (int) ($t['rating'] ?? 5))); ?>
                <!-- Testimonial Slide Start -->
                <div class="swiper-slide">
                    <!-- Testimonial Item Start -->
                    <div class="testimonial-item">
                        <div class="testimonial-item-rating">
                            <?php for ($i = 0; $i < $rating; $i++): ?>
                                <i class="fa fa-solid fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="testimonial-item-body">
                            <div class="testimonial-item-content">
                                <p>“ <?= htmlspecialchars($t['content'] ?? '', ENT_QUOTES, 'UTF-8') ?> ”</p>
                            </div>
                            <div class="testimonial-item-author">
                                <h2><?= htmlspecialchars($t['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
                                <p><?= htmlspecialchars($t['designation'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial Item End -->
                </div>
                <!-- Testimonial Slide End -->
            <?php endforeach; ?>

        </div>
        <div class="testimonial-btn">
            <div class="testimonial-button-prev"></div>
            <div class="testimonial-button-next"></div>
        </div>
    </div>
</div>
<!-- Testimonial Slider End -->

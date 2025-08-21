<div class="container">
   <div class="section-header text-left" data-aos="fade-up">
    <h2 class="section-title">Success Stories at Christiana Bedell</h2>
   <p>
    Christiana Bedell's success shines through our students' achievements. Parents, students, and alumni share how our vocational-academic 
    program prepares graduates for careers and higher education - transforming lives through practical learning.
    </p>
</div>
    
    <div class="testimonials-carousel owl-carousel">
        <?php if (!empty($latest_testimonials) && is_array($latest_testimonials)): ?>
            <?php foreach ($latest_testimonials as $testimonial): ?>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p class="testimonial-quote">
                            <?= esc($testimonial['customer_testimoney'] ?? '') ?>
                        </p>
                    </div>
                    <div class="testimonial-author">
                        <img src="public_assets/img/testimonials/<?= esc($testimonial['customer_pic'] ?? '/public_assets/img/default-avatar.jpg') ?>" alt="Testimonial from <?= esc($testimonial['customer_name'] ?? 'a Caleb Children Center family') ?>" class="author-image">
                        <div class="author-info">
                            <h5><?= esc($testimonial['customer_name'] ?? '') ?></h5>
                            <span><?= esc($testimonial['customer_title'] ?? '') ?><?= esc($testimonial['customer_title']) ?></span>
                            <div class="rating">
                                <?php
                                    $rating = isset($testimonial['rating']) ? (int)$testimonial['rating'] : 5;
                                    $half = (isset($testimonial['half_star']) && $testimonial['half_star']) ? true : false;
                                    for ($i = 0; $i < $rating; $i++): ?>
                                        <i class="bi bi-star-fill"></i>
                                <?php endfor; ?>
                                <?php if ($half): ?>
                                    <i class="bi bi-star-half"></i>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-heart-fill"></i> We're collecting new stories from our wonderful families. Check back soon!
            </div>
        <?php endif; ?>
    </div>
</div>
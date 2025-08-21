<div class="container">
    <div class="section-header" data-aos="fade-up">
    <h2 class="section-title">School News & Announcements</h2>
    <p>
        Stay informed about Christiana Bedell's latest developments - from vocational program achievements to academic milestones and campus events. 
        Discover how we're continuing our mission to educate Liberia's future leaders through practical, skills-based learning.
    </p>
    </div>
    
    <div class="news-carousel owl-carousel" data-aos="fade-up">
        <?php if (!empty($latest_news) && is_array($latest_news)): ?>
            <?php foreach ($latest_news as $news): ?>
                <div class="news-card">
                    <div class="news-image">
                        <img src="/public_assets/img/blog/<?= esc($news['featureImg'] ?? '/public_assets/img/news-default.jpg') ?>" alt="Caleb Children Center News" class="img-fluid">
                        <?php if (!empty($news['createdAt'])): 
                            $date = date_create($news['createdAt']);
                        ?>
                            <div class="news-date">
                                <span><?= date_format($date, 'd') ?></span>
                                <span><?= date_format($date, 'M') ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="news-content">
                        <h4>
                            <a href="<?= base_url('news/' . $news['id']) ?>" class="text-decoration-none">
                                <?= esc($news['title'] ?? 'School Update') ?>
                            </a>
                        </h4>
                        <p><?= strip_tags(substr($news['postBody'] ?? '', 0, 100)) ?>...</p>
                        <a href="<?= base_url('news/' . $news['id']) ?>" class="read-more">
                            Read More <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="news-card">
                <div class="news-content">
                    <h4>No news updates at the moment</h4>
                    <p>Check back soon for exciting school announcements!</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="text-center mt-4" data-aos="fade-up">
        <a href="/news" class="btn btn-primary">See All News</a>
    </div>
</div>
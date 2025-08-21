<?php $this->extend('public/partials/layout')?>

<?=$this->section('main')?>

<!-- News Hero Section -->
<section class="news-hero py-5" 
style="background: linear-gradient(rgba(42, 75, 124, 0.85), rgba(26, 54, 95, 0.65)), url('<?=base_url('public_assets/img/gallery.PNG')?>') no-repeat center center/cover;">
    <div class="container text-center text-white">
        <h1 class="display-4 fw-bold mb-4 text-white">Latest News & Announcements</h1>
        <p class="lead mb-4" style="max-width: 750px; margin: 0 auto;">
            Stay informed about Christiana Bedell's academic milestones, vocational program successes, and upcoming events that shape our students' futures.
        </p>
        <a href="/about" class="btn btn-primary btn-lg px-4 me-2">Our History</a>
        <a href="/extra_curriculum" class="btn btn-outline-light rounded-pill btn-lg px-4">Our Programs</a>
    </div>
</section>

<div class="container mt-3">
    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8 mt-4">
        <?php if (isset($news_list) && !empty($news_list)): ?>
            <div class="row">
                <?php foreach ($news_list as $index => $news): ?>
                    <div class="col-md-6" data-aos="fade-up"<?= $index > 0 ? ' data-aos-delay="'.($index*100).'"' : '' ?>>
                    <div class="news-card">
                        <div class="news-image">
                            <img src="/public_assets/img/blog/<?= esc($news['featureImg'] ?? '/public_assets/img/5a21cadc60c1fbd93de2d2f5791d144e.jpg') ?>" alt="Caleb Children Center News" class="img-fluid">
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
                                <a href="/news/<?= esc($news['id'] ?? '') ?>" class="text-decoration-none text-dark">
                                    <?= esc($news['title'] ?? 'School Update') ?>
                                </a>
                            </h4>
                            <p><?= esc($news['postBody'] ?? '') ?></p>
                            <a href="/news/<?= esc($news['id'] ?? '') ?>" class="read-more">
                                Read More <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                  <!-- Pagination -->
        <div class="mt-5 d-flex justify-content-center">
            <?= $pager->links() ?>
        </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No news updates at the moment. Please check back later for school announcements.
            </div>
        <?php endif; ?>

        <!-- Upcoming Events Section -->
        <section class="my-5 ">
            <?php include('partials/home_page_sections/upcoming_events_carousel.php'); ?>
        </section>
    
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4 sidebar">

            <div class="card mb-4">
                <div class="card-body rounded-0">
                    <h5 class="card-title mt-3 mb-5">News Categories</h5>
                    <?php if(isset($news_count_by_categories) && !empty($news_count_by_categories)): ?>
                        <ul class="list-group">
                            <?php foreach($news_count_by_categories as $category): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center list-group-flush">
                                    <?= esc($category['category']) ?>
                                    <span class="badge bg-primary rounded-pill"><?= esc($category['count']) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted">No categories available yet</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Featured Activities --> 
            <?php if (isset($feature_courses) && !empty($feature_courses)): ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title mt-3 mb-4">Featured Activities</h5>
                        <?php foreach ($feature_courses as $course): ?>
                            <div class="mb-3">
                                <div class="d-flex align-items-center">
                                    <img src="/public_assets/img/cource/<?= esc($course['courseImage'] ?? '/public_assets/img/course-default.jpg') ?>" alt="School Activity" class="me-3 rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    <div>
                                        <h6 class="mb-1">
                                            <a class="text-primary rounded-pill" href="<?= base_url('extra_curriculum/' . esc($course['courseId'])) ?>">
                                                <?= esc($course['courseTitle']) ?>
                                            </a>
                                        </h6>
                                        <small class="text-muted"><?= esc($course['category'] ?? '') ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
             
        </div>
    </div>          
</div>
<?=$this->endSection()?>
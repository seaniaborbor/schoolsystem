<?php $this->extend('public/partials/layout')?>

<?=$this->section('main')?>
<!-- Clean Hero Section with Typing Effect -->
<section class="hero-section" 
style="background: linear-gradient(rgba(46, 125, 50, 0.71), rgba(27, 94, 32, 0.71)), url('<?= base_url('public_assets/img/cource/' . esc($course['courseImage'])) ?>') no-repeat center center/cover;">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="hero-title text-white"><?= esc($course['courseTitle']) ?></h1>
        </div>
    </div>
</section>

<div class="container mt-3">
    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8">
          <!-- course  detail -->
           <div class="card border-0 mt-2">
            <img src="<?=base_url('public_assets/img/cource/' . $course['courseImage'])?>" 
     alt="<?= esc($course['courseTitle'] ?? 'Course image') ?>" 
     class="card-img card-md-top d-none d-md-block">
               <div class="card-body">
                <p class="card-text"><?=$course['aboutCourse']?></p>
            </div>
           </div>

           <!-- related courses  carousel -->
            <?php if (isset($related_courses) && !empty($related_courses)): ?>
            <!-- Related Courses Carousel -->
            <section class="programs-section">
                <div class="container">
                    <div class="section-header" data-aos="fade-up">
                        <h2 class="section-title">Related Activities</h2>
                        <p>Explore related "<?= esc($course['courseTitle']) ?>". Don't be told, choose to be a participant</p>
                    </div>
                    <div class="programs-carousel owl-carousel" data-aos="fade-up">
                        <?php foreach ($related_courses as $related): ?>
                            <div class="program-card">
                                <div class="program-image">
                                    <img src="<?= base_url('public_assets/img/cource/' . esc($related['courseImage'])) ?>" alt="<?= esc($related['courseTitle']) ?>">
                                </div>
                                <div class="program-content">
                                    <h4><?= esc($related['courseTitle']) ?></h4>
                                    <a href="<?= base_url('extra_curriculum/' . $related['courseId']) ?>" class="btn btn-sm btn-outline-primary">Learn More</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-4" data-aos="fade-up">
                        <a href="<?= base_url('extra_curriculum') ?>" class="btn btn-primary">View All Courses</a>
                    </div>
                </div>
            </section>
            <?php else: ?>
                <div class="alert alert-info mt-4">No related courses found.</div>
            <?php endif; ?>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4 sidebar">


            <div class="card mb-4">
                <div class="card-body rounded-0">
                    <h5 class="card-title mt-3 mb-5">Categories of Activities </h5>
                    <?php if(isset($courses_count_by_categories) && !empty($courses_count_by_categories)): ?>
                        <ul class="list-group">
                            <?php foreach($courses_count_by_categories as $category): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center list-group-flush">
                                    <?= esc($category['courseCategory']) ?>
                                    <span class="badge bg-primary rounded-pill"><?= esc($category['count']) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted">No Activities Found </p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Additional sidebar widgets can be added here -->
            <?php if (isset($latest_news) && !empty($latest_news)): ?>
                <div class="card mb-4 ">
                    <div class="card-body ">
                        <h5 class="card-title mt-3 mb-4">Latest News</h5>
                            <?php foreach ($latest_news as $news): ?>
                                <div class="card mb-3 shadow-sm">
                                    <div class="card-body row">
                                        <div class="col-4">
                                            <img src="/public_assets/img/blog/<?=$news['featureImg']?>" class="img-fluid" alt="">
                                        </div>
                                       <div class="col-8">
                                         <a href="<?= base_url('news/' . $news['id']) ?>" class="text-decoration-none">
                                            <h6><?= esc($news['title']) ?></h6>
                                        </a>
                                        <br>
                                        <small class="text-muted"><?= date('M d, Y', strtotime($news['createdAt'])) ?></small>
                                       </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="card mb-4">
                    <div class="card-body rounded-0">
                        <h5 class="card-title mt-3 mb-4">Latest News</h5>
                        <p class="text-muted">No news available</p>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>          
</div>
<?=$this->endSection()?>
<?php $this->extend('public/partials/layout')?>

<?=$this->section('main')?>
<!-- Clean Hero Section -->
<!-- Vocational Courses Hero Section -->
<section class="py-5" 
style="background: linear-gradient(rgba(42, 75, 124, 0.85), rgba(26, 54, 95, 0.65)), url('<?=base_url('/public_assets/img/program-engineering.jpg')?>')  no-repeat center center/cover;">
    <div class="hero-content container text-center">
      <h1 class="hero-title text-white">Our Vocational Courses</h1>
      <p class="hero-subtitle text-white" style="max-width: 700px; margin: 0 auto;">
          At Christiana Bedell, we bridge classroom learning with real-world skills. Our hands-on vocational programs prepare students for technical careers and entrepreneurship through specialized training in high-demand fields.
      </p>
      <a href="/admission" class="btn btn-primary mt-4">admission</a>
    </div>
</section>

<div class="container mt-3">
    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8">
            <div class="row">
                <?php if (!empty($aall_courses)): ?>
                    <?php foreach ($aall_courses as $course): ?>
                        <div class="col-md-6 mb-4" data-aos="fade-up">
                            <div class="program-card h-100">
                                <div class="program-image">
                                    <img src="<?= base_url('public_assets/img/cource/' . $course['courseImage']) ?>" 
                                        alt="<?= esc($course['courseTitle']) ?>" 
                                        class="img-fluid">
                                </div>
                                <div class="program-content">
                                    <h4><?= esc($course['courseTitle']) ?></h4>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary"><?= esc($course['courseCategory']) ?></span>
                                    </div>
                                    <p><?= substr(strip_tags($course['aboutCourse']),0,150) ?></p>
                                    <a href="<?= base_url('extra_curriculum/' . $course['courseId']) ?>" class="btn btn-sm btn-outline-primary">Learn More</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center" data-aos="fade-up">
                            Our extracurricular programs are being updated. Check back soon to see our exciting activities!
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Pagination -->
            <div class="mt-4" data-aos="fade-up">
                <?= $pager->links() ?>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4 sidebar">

            <div class="card mb-4">
                <div class="card-body rounded-0">
                    <h5 class="card-title mt-3 mb-5">Activity Categories</h5>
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
                        <p class="text-muted">Categories coming soon</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Latest News Section -->
            <?php if (isset($latest_news) && !empty($latest_news)): ?>
                <div class="card mb-4 ">
                    <div class="card-body ">
                        <h5 class="card-title mt-3 mb-4">School News</h5>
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
                        <h5 class="card-title mt-3 mb-4">School News</h5>
                        <p class="text-muted">No news updates currently</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>          
</div>
<?=$this->endSection()?>
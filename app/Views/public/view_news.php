<?php $this->extend('public/partials/layout')?>

<?=$this->section('main')?>

<section class="hero-section" 
style="background: linear-gradient(rgba(46, 125, 50, 0.71), rgba(27, 94, 32, 0.71)), url('<?=base_url('/public_assets/img/gallery.PNG')?>') no-repeat center center/cover;">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="hero-title text-white"><?= esc($news['title']) ?></h1>
        </div>
    </div>
</section>


<div class="container mt-3">
    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8">
          <!-- course  detail -->
           <div class="card border-0 mt-2">
            <img src="<?=base_url('public_assets/img/blog/' . $news['featureImg'])?>" alt="" class="card-img card-md-top d-none d-md-block">
               <div class="card-body">
                <p class="card-text"><?=$news['postbody'] ?></p>
            </div>
           </div>

               <!-- News Section -->
    <section class="news-section">
       <?php include('partials/home_page_sections/latest_news_carousel.php'); ?>
    </section>

        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4 sidebar">



             <div class="card mb-4">
                <div class="card-body rounded-0">
                    <h5 class="card-title mt-3 mb-5">News Categories </h5>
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
                        <p class="text-muted">No categories available</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>          
</div>
<?=$this->endSection()?>
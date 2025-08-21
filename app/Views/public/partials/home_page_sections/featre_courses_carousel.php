<div class="container">
     <div class="section-header" data-aos="fade-up">
       <h2 class="section-title">Our Vocational Training Programs</h2>
        <p>
            At Christiana Bedell Preparatory School, we equip students with practical skills for future success through our comprehensive vocational curriculum. 
            Our hands-on programs combine technical training with real-world applications, preparing students for both employment and entrepreneurship.
        </p>
    </div>
    
    <div class="programs-carousel owl-carousel" data-aos="fade-up">
        <?php if (!empty($feature_courses) && is_array($feature_courses)): ?>
            <?php foreach ($feature_courses as $course): ?>
                <div class="program-card h-100" style="height:100%">
                    <div class="program-image">
                        <img 
                            src="/public_assets/img/cource/<?= $course['courseImage'] ?>" 
                            alt="<?= esc($course['courseTitle'] ?? 'Children\'s activity') ?>">
                    </div>
                    <div class="program-content">
                        <h4><?= esc(substr($course['courseTitle'],0,20) ?? 'Fun Activity') ?></h4>
                        <p><?= strip_tags(substr($course['aboutCourse'], 0, 100) ?? 'Activity description coming soon.') ?>...</p>
                        <a href="/extra_curriculum/<?=$course['courseId']?>" class="btn btn-sm btn-outline-primary">See Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="program-card">
                <div class="program-content">
                    <h4>New activities coming soon!</h4>
                    <p>We're preparing exciting programs for our students.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="text-center mt-4" data-aos="fade-up">
        <a href="/extra_curriculum" class="btn btn-primary">See All Activities</a>
    </div>
</div>
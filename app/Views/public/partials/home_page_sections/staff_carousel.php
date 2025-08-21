<div class="container">
    <div class="section-header" data-aos="fade-up">
        <h2 class="section-title">Meet Our Dynamic Staff</h2>
        <p>
            At Christiana Bedell Preparatory School, our dedicated staff are committed to providing the highest quality education and guidance for our students. 
            Get to know the amazing professionals who make our school a thriving learning community.
        </p>
    </div>

    <div class="staff-carousel owl-carousel" data-aos="fade-up">
        <?php if (!empty($staff) && is_array($staff)): ?>
            <?php foreach ($staff as $member): ?>
                <div class="staff-card h-100" style="height:100%">
                    <div class="staff-image text-center">
                       <center>
                         <img 
                            src="/public_assets/img/staff/<?= esc($member['profileImg']) ?>" 
                            alt="<?= esc($member['fullName'] ?? 'Staff Member') ?>"
                            class="img-fluid rounded-circle"
                            style="width:150px; height:150px; object-fit:cover;">
                       </center>
                    </div>
                    <div class="staff-content text-center mt-3">
                        <h4><?= esc($member['fullName']) ?></h4>
                        <p><strong><?= esc($member['position']) ?></strong></p>
                        <p><?= esc(substr($member['profileSummary'], 0, 150)) ?>...</p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="staff-card text-center">
                <div class="staff-content">
                    <h4>Staff details coming soon!</h4>
                    <p>We are preparing the list of our amazing staff members.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="text-center mt-4 py-4" data-aos="fade-up">
        <a href="/staff" class="btn btn-primary">See All Staff</a>
    </div>
</div>

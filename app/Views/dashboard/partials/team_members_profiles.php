<div class="row">
    <?php if (isset($all_team)) : ?>
        <?php foreach ($all_team as $tm) : ?>
            <div class="col-md-3 mt-4">
                <div class="card h-100 shadow-sm  rounded-3 overflow-hidden">
                    <!-- Profile Image -->
                    <div class="ratio ratio-1x1">
                        <img src="<?= base_url('public_assets/img/team/' . $tm['profileImg']) ?>" 
                             class="card-img-top object-fit-cover" 
                             alt="<?= esc($tm['fullName']) ?>">
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <h5 class="card-title mb-1">
                            <i class="bi bi-person-fill text-primary me-2"></i>
                            <?= esc($tm['fullName']) ?>
                        </h5>
                        <p class="card-text text-muted small mb-2">
                            <i class="bi bi-briefcase-fill me-2"></i>
                            <?= esc($tm['position']) ?>
                        </p>
                        
                        <div class="d-flex flex-column gap-2 mt-3">
                            <?php if (!empty($tm['email'])) : ?>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-envelope-fill text-secondary me-2"></i>
                                    <small class="text-truncate"><?= esc($tm['email']) ?></small>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($tm['phone'])) : ?>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-telephone-fill text-success me-2"></i>
                                    <small><?= esc($tm['phone']) ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <div class="btn-group">
                           <?php if (!empty($tm['phone'])) : ?>
                                <a href="https://wa.me/<?= esc($tm['phone']) ?>" target="_blank" class="btn btn-sm btn-success ">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                            <?php endif; ?>
                            <a href="<?= base_url('/dashboard/team/edit/' . $tm['id']) ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="col-12">
            <div class="alert alert-info py-4 text-center">
                <i class="bi bi-people-fill fs-4 d-block mb-2"></i>
                No team members found
            </div>
        </div>
    <?php endif; ?>
    
</div>
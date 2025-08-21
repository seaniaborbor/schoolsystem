<?php $this->extend('dashboard/partials/layout') ?>

<?=$this->section('main')?>
<div class="container-fluid h-100 mt-3">
    <div class="row h-100">
        <div class="col-md-12">
            <div class="card mt-4 border-0 shadow-sm rounded-3">
                <div class="card-header text-primary d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-table me-2"></i> Team Members</h5>
                    <?php if ($userData['userRole'] == "SUDO"): ?>
                        <a href="#" class="btn btn-sm btn-primary px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#addTeamModal">
                            <i class="fas fa-plus me-1"></i> Add Team Member
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php include("partials/team_members_profiles.php") ?>
                </div>
                <div class="d-flex card-footer justify-content-center">
                    <?=$pager->links()?>
                </div>
            </div>
        </div>

        <!-- Add Team Member Modal -->
        <?php if ($userData['userRole'] == "SUDO"): ?>
            <?php include('partials/forms/add_team_member_form.php')?>
        <?php endif; ?>
    </div>
</div>
<?=$this->endSection()?>
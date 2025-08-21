<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Check if there are validation errors
    const hasErrors = document.querySelector('.alert.alert-danger') !== null;
    
    // If errors exist and the modal exists, open it
    if (hasErrors) {
        const addTeamModal = new bootstrap.Modal(document.getElementById('addTeamModal'));
        addTeamModal.show();
        
        // Focus on the first field with error
        const firstErrorField = document.querySelector('.is-invalid');
        if (firstErrorField) {
            firstErrorField.focus();
        }
    }
});
</script>
<div class="modal fade" id="addTeamModal" tabindex="-1" aria-labelledby="addTeamModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="addTeamModalLabel">
                    <i class="fas fa-user-plus me-2"></i> Add Team Member
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('/dashboard/team') ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />                    
                    <!-- General Error Messages -->
                    <?php if (session('errors')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php if (is_array(session('errors'))): ?>
                                <ul class="mb-0">
                                    <?php foreach (session('errors') as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach ?>
                                </ul>
                            <?php else: ?>
                                <?= esc(session('errors')) ?>
                            <?php endif; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div class="row g-3">
                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label for="teamName" class="form-label fw-semibold">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-user"></i></span>
                                <input type="text" name="fullName" id="teamName" class="form-control rounded-end-3 <?= session('errors.fullName') ? 'is-invalid' : '' ?>" value="<?= esc(old('fullName')) ?>" required>
                            </div>
                            <?php if (session('errors.fullName')): ?>
                                <div class="invalid-feedback"><?= esc(session('errors.fullName')) ?></div>
                            <?php endif; ?>
                        </div>
                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="teamEmail" class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" id="teamEmail" class="form-control rounded-end-3 <?= session('errors.email') ? 'is-invalid' : '' ?>" value="<?= esc(old('email')) ?>" required>
                            </div>
                            <?php if (session('errors.email')): ?>
                                <div class="invalid-feedback"><?= esc(session('errors.email')) ?></div>
                            <?php endif; ?>
                        </div>
                        <!-- Position -->
                        <div class="col-md-6">
                            <label for="teamPosition" class="form-label fw-semibold">Position</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-briefcase"></i></span>
                                <input type="text" name="position" id="teamPosition" class="form-control rounded-end-3 <?= session('errors.position') ? 'is-invalid' : '' ?>" value="<?= esc(old('position')) ?>" required>
                            </div>
                            <?php if (session('errors.position')): ?>
                                <div class="invalid-feedback"><?= esc(session('errors.position')) ?></div>
                            <?php endif; ?>
                        </div>
                        <!-- User Role -->
                        <div class="col-md-6">
                            <label for="userRole" class="form-label fw-semibold">Account Type</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-user-cog"></i></span>
                                <select name="userRole" id="userRole" class="form-select rounded-end-3 <?= session('errors.userRole') ? 'is-invalid' : '' ?>" required>
                                    <option value="">Choose Role</option>
                                    <option value="SUDO" <?= old('userRole') === 'SUDO' ? 'selected' : '' ?>>Super User</option>
                                    <option value="REG" <?= old('userRole') === 'REG' ? 'selected' : '' ?>>Registrar</option>
                                    <option value="MED" <?= old('userRole') === 'MED' ? 'selected' : '' ?>>Web-Admin</option>
                                </select>
                            </div>
                            <?php if (session('errors.userRole')): ?>
                                <div class="invalid-feedback"><?= esc(session('errors.userRole')) ?></div>
                            <?php endif; ?>
                        </div>
                        <!-- Profile Image -->
                        <div class="col-md-6">
                            <label for="teamPhoto" class="form-label fw-semibold">Profile Image</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-image"></i></span>
                                <input type="file" name="profileImg" id="teamPhoto" class="form-control rounded-end-3 <?= session('errors.profileImg') ? 'is-invalid' : '' ?>" accept="image/*" required>
                            </div>
                            <?php if (session('errors.profileImg')): ?>
                                <div class="invalid-feedback"><?= esc(session('errors.profileImg')) ?></div>
                            <?php endif; ?>
                        </div>
                        <!-- Phone -->
                        <div class="col-md-6">
                            <label for="teamPhone" class="form-label fw-semibold">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-phone"></i></span>
                                <input type="tel" name="phone" id="teamPhone" class="form-control rounded-end-3 <?= session('errors.phone') ? 'is-invalid' : '' ?>" value="<?= esc(old('phone')) ?>" required>
                            </div>
                            <?php if (session('errors.phone')): ?>
                                <div class="invalid-feedback"><?= esc(session('errors.phone')) ?></div>
                            <?php endif; ?>
                        </div>
                        <!-- Account Status -->
                        <div class="col-md-6">
                            <label for="accountStatus" class="form-label fw-semibold">Account Status</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-user-lock"></i></span>
                                <select name="accountStatus" id="accountStatus" class="form-select rounded-end-3 <?= session('errors.accountStatus') ? 'is-invalid' : '' ?>" required>
                                    <option value="">Choose Status</option>
                                    <option value="1" <?= old('accountStatus') === '1' ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= old('accountStatus') === '0' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                            <?php if (session('errors.accountStatus')): ?>
                                <div class="invalid-feedback"><?= esc(session('errors.accountStatus')) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="text-end btn-group mt-4">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Add Team Member
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
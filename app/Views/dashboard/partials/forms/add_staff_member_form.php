<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white" id="addStaffModalLabel">
                    <i class="fas fa-user-plus me-2"></i> Add Staff Member
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('dashboard/staff') ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <!-- General Error Messages -->
                    <?php if (session()->has('errors') && !is_array(session('errors'))): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= esc(session('errors')) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div class="row g-3">
                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label for="staffName" class="form-label fw-semibold">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-user"></i></span>
                                <input type="text" name="fullName" id="staffName" class="form-control rounded-end-3 <?= validation_show_error('fullName') ? 'is-invalid' : '' ?>" value="<?= old('fullName') ?>" required>
                            </div>
                            <?php if (validation_show_error('fullName')): ?>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('fullName') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="staffEmail" class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" id="staffEmail" class="form-control rounded-end-3 <?= validation_show_error('email') ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" required>
                            </div>
                            <?php if (validation_show_error('email')): ?>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('email') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- Phone -->
                        <div class="col-md-6">
                            <label for="staffPhone" class="form-label fw-semibold">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-phone"></i></span>
                                <input type="text" name="staff_phone" id="staffPhone" class="form-control rounded-end-3 <?= validation_show_error('staff_phone') ? 'is-invalid' : '' ?>" value="<?= old('staff_phone') ?>">
                            </div>
                            <?php if (validation_show_error('staff_phone')): ?>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('staff_phone') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- Role -->
                        <div class="col-md-6">
                            <label for="staffRole" class="form-label fw-semibold">Role / Position</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-briefcase"></i></span>
                                <input type="text" name="position" id="staffRole" class="form-control rounded-end-3 <?= validation_show_error('position') ? 'is-invalid' : '' ?>" value="<?= old('position') ?>" required>
                            </div>
                            <?php if (validation_show_error('position')): ?>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('position') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- Position Category -->
                        <div class="col-md-6">
                            <label for="staffPositionCategory" class="form-label fw-semibold">Category</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-layer-group"></i></span>
                                <select name="posCategory" id="staffPositionCategory" class="form-select rounded-end-3 <?= validation_show_error('posCategory') ? 'is-invalid' : '' ?>" required>
                                    <option value="">Select Category</option>
                                    <option value="Teaching" <?= old('posCategory') == 'Teaching' ? 'selected' : '' ?>>Teaching</option>
                                    <option value="Administrative" <?= old('posCategory') == 'Administrative' ? 'selected' : '' ?>>Administrative</option>
                                    <option value="Support-Staff" <?= old('posCategory') == 'Support-Staff' ? 'selected' : '' ?>>Support Staff</option>
                                </select>
                            </div>
                            <?php if (validation_show_error('posCategory')): ?>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('posCategory') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- Status -->
                        <div class="col-md-6">
                            <label for="staffStatus" class="form-label fw-semibold">Status</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-toggle-on"></i></span>
                                <select name="staffStatus" id="staffStatus" class="form-select rounded-end-3 <?= validation_show_error('staffStatus') ? 'is-invalid' : '' ?>" required>
                                    <option value="Active" <?= old('staffStatus') == 'Active' ? 'selected' : '' ?>>Active</option>
                                    <option value="Dismissed" <?= old('staffStatus') == 'Dismissed' ? 'selected' : '' ?>>Dismissed</option>
                                </select>
                            </div>
                            <?php if (validation_show_error('staffStatus')): ?>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('staffStatus') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- Qualification -->
                        <div class="col-md-12">
                            <label for="staffQualification" class="form-label fw-semibold">Qualification</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-graduation-cap"></i></span>
                                <input type="text" name="qualification" id="staffQualification" class="form-control rounded-end-3 <?= validation_show_error('qualification') ? 'is-invalid' : '' ?>" value="<?= old('qualification') ?>">
                            </div>
                            <?php if (validation_show_error('qualification')): ?>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('qualification') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- Profile Summary -->
                        <div class="col-md-12">
                            <label for="staffSummary" class="form-label fw-semibold">Profile Summary</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-align-left"></i></span>
                                <textarea name="profileSummary" id="staffSummary" rows="3" class="form-control rounded-end-3 <?= validation_show_error('profileSummary') ? 'is-invalid' : '' ?>" required><?= old('profileSummary') ?></textarea>
                            </div>
                            <?php if (validation_show_error('profileSummary')): ?>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('profileSummary') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- Profile Photo -->
                        <div class="col-md-12">
                            <label for="staffPhoto" class="form-label fw-semibold">Profile Photo</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-image"></i></span>
                                <input type="file" name="profileImg" id="staffPhoto" class="form-control rounded-end-3 <?= validation_show_error('profileImg') ? 'is-invalid' : '' ?>" accept="image/*" required>
                            </div>
                            <?php if (validation_show_error('profileImg')): ?>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('profileImg') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- Actions -->
                    <div class="text-end mt-4">
                        <button type="button" class="btn btn-info rounded-3 me-2" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary rounded-3">
                            <i class="fas fa-save me-1"></i> Save Staff
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
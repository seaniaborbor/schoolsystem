<form action="<?= base_url('/dashboard/team/edit/'.$team_data['id']) ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
    
    <!-- Success Message -->
    <?php if (session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- General Error Messages -->
    <?php if (session('errors') && is_array(session('errors'))): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (session('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session('errors')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <!-- Full Name -->
        <div class="col-md-6">
            <label for="fullName" class="form-label fw-semibold">Full Name</label>
            <div class="input-group">
                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-user"></i></span>
                <input type="text" 
                       name="fullName" 
                       id="fullName" 
                       class="form-control rounded-end-3 <?= session('errors.fullName') ? 'is-invalid' : '' ?>" 
                       value="<?= esc(old('fullName', $team_data['fullName'])) ?>" required>
            </div>
            <?php if (session('errors.fullName')): ?>
                <div class="invalid-feedback"><?= esc(session('errors.fullName')) ?></div>
            <?php endif; ?>
        </div>
        
        <!-- Email -->
        <div class="col-md-6">
            <label for="email" class="form-label fw-semibold">Email Address</label>
            <div class="input-group">
                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-envelope"></i></span>
                <input type="email" 
                       name="email" 
                       id="email" 
                       class="form-control rounded-end-3 <?= session('errors.email') ? 'is-invalid' : '' ?>" 
                       value="<?= esc(old('email', $team_data['email'])) ?>" required>
            </div>
            <?php if (session('errors.email')): ?>
                <div class="invalid-feedback"><?= esc(session('errors.email')) ?></div>
            <?php endif; ?>
        </div>
        
        <!-- Position -->
        <div class="col-md-6">
            <label for="position" class="form-label fw-semibold">Position</label>
            <div class="input-group">
                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-briefcase"></i></span>
                <input type="text" 
                       name="position" 
                       id="position" 
                       class="form-control rounded-end-3 <?= session('errors.position') ? 'is-invalid' : '' ?>" 
                       value="<?= esc(old('position', $team_data['position'])) ?>" required>
            </div>
            <?php if (session('errors.position')): ?>
                <div class="invalid-feedback"><?= esc(session('errors.position')) ?></div>
            <?php endif; ?>
        </div>
        
        <!-- User Role (only for SUDO users) -->
        <?php if ($userData['userRole'] === 'SUDO'): ?>
        <div class="col-md-6">
            <label for="userRole" class="form-label fw-semibold">Account Type</label>
            <div class="input-group">
                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-user-cog"></i></span>
                <select name="userRole" 
                        id="userRole" 
                        class="form-select rounded-end-3 <?= session('errors.userRole') ? 'is-invalid' : '' ?>" required>
                    <option value="SUDO" <?= old('userRole', $team_data['userRole']) === 'SUDO' ? 'selected' : '' ?>>Super User</option>
                    <option value="REG" <?= old('userRole', $team_data['userRole']) === 'REG' ? 'selected' : '' ?>>Registrar</option>
                    <option value="MED" <?= old('userRole', $team_data['userRole']) === 'MED' ? 'selected' : '' ?>>Web-Admin</option>
                </select>
            </div>
            <?php if (session('errors.userRole')): ?>
                <div class="invalid-feedback"><?= esc(session('errors.userRole')) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- Profile Image -->
        <div class="col-md-6">
            <label for="profileImg" class="form-label fw-semibold">Profile Image</label>
            <div class="input-group">
                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-image"></i></span>
                <input type="file" 
                       name="profileImg" 
                       id="profileImg" 
                       class="form-control rounded-end-3 <?= session('errors.profileImg') ? 'is-invalid' : '' ?>" 
                       accept="image/*">
            </div>
            <?php if (session('errors.profileImg')): ?>
                <div class="invalid-feedback"><?= esc(session('errors.profileImg')) ?></div>
            <?php endif; ?>
            <?php if ($team_data['profileImg']): ?>
                <div class="mt-2">
                    <small>Current Image:</small>
                    <img src="<?= base_url('public_assets/img/team/'.esc($team_data['profileImg'])) ?>" 
                         alt="Profile Image" 
                         class="img-thumbnail mt-1" 
                         style="max-width: 100px;">
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Phone -->
        <div class="col-md-6">
            <label for="phone" class="form-label fw-semibold">Phone Number</label>
            <div class="input-group">
                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-phone"></i></span>
                <input type="tel" 
                       name="phone" 
                       id="phone" 
                       class="form-control rounded-end-3 <?= session('errors.phone') ? 'is-invalid' : '' ?>" 
                       value="<?= esc(old('phone', $team_data['phone'])) ?>" required>
            </div>
            <?php if (session('errors.phone')): ?>
                <div class="invalid-feedback"><?= esc(session('errors.phone')) ?></div>
            <?php endif; ?>
        </div>
        
        <!-- Account Status (only for SUDO users) -->
        <?php if ($userData['userRole'] === 'SUDO'): ?>
        <div class="col-md-6">
            <label for="accountStatus" class="form-label fw-semibold">Account Status</label>
            <div class="input-group">
                <span class="input-group-text bg-light rounded-start-3"><i class="fas fa-user-lock"></i></span>
                <select name="accountStatus" 
                        id="accountStatus" 
                        class="form-select rounded-end-3 <?= session('errors.accountStatus') ? 'is-invalid' : '' ?>" required>
                    <option value="1" <?= old('accountStatus', $team_data['accountStatus']) == '1' ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= old('accountStatus', $team_data['accountStatus']) == '0' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <?php if (session('errors.accountStatus')): ?>
                <div class="invalid-feedback"><?= esc(session('errors.accountStatus')) ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- Password Change Section -->
        <div class="col-12 mt-3">
            <div class="card border-light shadow-sm">
                <div class="card-header bg-light bg-opacity-10 fw-semibold">
                    <i class="fas fa-key me-2"></i>Change Password (leave blank to keep current)
                </div>
                <div class="card-body">
                    <!-- Old Password -->
                    <div class="mb-3">
                        <label for="passwdOld" class="form-label">Current Password</label>
                        <input type="password" 
                               name="passwdOld" 
                               id="passwdOld" 
                               class="form-control <?= session('errors.passwdOld') ? 'is-invalid' : '' ?>">
                        <?php if (session('errors.passwdOld')): ?>
                            <div class="invalid-feedback"><?= esc(session('errors.passwdOld')) ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- New Password -->
                    <div class="mb-3">
                        <label for="passwd" class="form-label">New Password</label>
                        <input type="password" 
                               name="passwd" 
                               id="passwd" 
                               class="form-control <?= session('errors.passwd') ? 'is-invalid' : '' ?>">
                        <?php if (session('errors.passwd')): ?>
                            <div class="invalid-feedback"><?= esc(session('errors.passwd')) ?></div>
                        <?php endif; ?>
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="text-end btn-group mt-4">
        <button type="submit" class="btn btn-info">
            <i class="fas fa-save"></i> Save Changes
        </button>
        <a href="<?= base_url('/dashboard/team') ?>" class="btn btn-warning">
            <i class="fas fa-times"></i> Cancel
        </a>
         <a href="<?= base_url('/dashboard/team/delete/'.$team_data['id']) ?>" class="btn btn-primary">
            <i class="fas fa-trash"></i> Delete
        </a>
    </div>
</form>
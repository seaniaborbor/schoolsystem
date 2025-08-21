<!-- Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header bg-info text-primary">
                <h5 class="modal-title text-primary" id="editStudentModalLabel">
                    <i class="bi bi-pencil-square me-2"></i> Edit Student: <?= esc($student['studentName']) ?>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-5">
                <?php $errors = session('errors') ?? []; ?>
                <form method="post" action="/dashboard/students/update_stud/<?=$student['studentId']?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="post">

                    <div class="row g-3">
                        <!-- Row 1 -->
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-person-fill"></i> Full Name</label>
                            <input type="text" name="studentName" class="form-control <?= isset($errors['studentName']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studentName']) ?>">
                            <div class="invalid-feedback"><?= $errors['studentName'] ?? '' ?></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-gender-ambiguous"></i> Gender</label>
                            <select name="studentGender" class="form-select <?= isset($errors['studentGender']) ? 'is-invalid' : '' ?>">
                                <option value="">Select</option>
                                <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                                    <option value="<?= $gender ?>" <?= $student['studentGender'] === $gender ? 'selected' : '' ?>><?= $gender ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= $errors['studentGender'] ?? '' ?></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-calendar-date-fill"></i> Date of Birth</label>
                            <input type="date" name="studentDob" class="form-control <?= isset($errors['studentDob']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studentDob']) ?>">
                            <div class="invalid-feedback"><?= $errors['studentDob'] ?? '' ?></div>
                        </div>

                        <!-- Row 2 -->
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-geo-fill"></i> Nationality</label>
                            <input type="text" name="studNationality" class="form-control <?= isset($errors['studNationality']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studNationality']) ?>">
                            <div class="invalid-feedback"><?= $errors['studNationality'] ?? '' ?></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-geo-alt-fill"></i> County</label>
                            <input type="text" name="studCountyOfOrign" class="form-control <?= isset($errors['studCountyOfOrign']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studCountyOfOrign']) ?>">
                            <div class="invalid-feedback"><?= $errors['studCountyOfOrign'] ?? '' ?></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-people-fill"></i> Tribe</label>
                            <input type="text" name="studTribe" class="form-control <?= isset($errors['studTribe']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studTribe']) ?>">
                            <div class="invalid-feedback"><?= $errors['studTribe'] ?? '' ?></div>
                        </div>

                        <!-- Row 3 - Address full width -->
                        <div class="col-md-12">
                            <label class="form-label"><i class="bi bi-house-door-fill"></i> Current Address</label>
                            <input type="text" name="studCurrentAddress" class="form-control <?= isset($errors['studCurrentAddress']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studCurrentAddress']) ?>">
                            <div class="invalid-feedback"><?= $errors['studCurrentAddress'] ?? '' ?></div>
                        </div>

                        <!-- Row 4 -->
                        <?php if($totalAmountAlreadyPaidLRD == 0 || $totalAmountAlreadyPaidUSD == 0): ?>
                            <div class="col-md-4">
                                <label class="form-label"><i class="bi bi-building"></i> Class</label>
                                <select name="studClass" class="form-select <?= isset($errors['studClass']) ? 'is-invalid' : '' ?>">
                                    <option value="">Select</option>
                                    <?php foreach ($classes as $class): ?>
                                        <option value="<?= $class['classId'] ?>" <?= $class['classId'] == $student['studClass'] ? 'selected' : '' ?>>
                                            <?= esc($class['className']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback"><?= $errors['studClass'] ?? '' ?></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label"><i class="bi bi-calendar-range-fill"></i> Academic Year</label>
                                <select name="studAcademicYear" class="form-select <?= isset($errors['studAcademicYear']) ? 'is-invalid' : '' ?>">
                                    <option value="">Select</option>
                                    <?php foreach ($academicYear as $year): ?>
                                        <option value="<?= $year['academicYearId'] ?>" <?= $year['academicYearId'] == $student['studAcademicYear'] ? 'selected' : '' ?>>
                                            <?= esc($year['academicYear']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback"><?= $errors['studAcademicYear'] ?? '' ?></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Student Type</label>
                                <select name="studEnrolCategory" class="form-select <?= isset($errors['studEnrolCategory']) ? 'is-invalid' : '' ?>">
                                    <option value="">Choose</option>
                                    <option value="New" <?= old('studEnrolCategory', $student['studEnrolCategory'] ?? '') == 'New' ? 'selected' : '' ?>>New Student</option>
                                    <option value="Old" <?= old('studEnrolCategory', $student['studEnrolCategory'] ?? '') == 'Old' ? 'selected' : '' ?>>Old Student</option>
                                </select>
                                <div class="invalid-feedback"><?= $errors['studEnrolCategory'] ?? '' ?></div>
                            </div>
                        <?php else: ?>
                            <div class="col-md-12">
                                <div class="alert alert-danger">
                                    <p class="text-sm">You cannot edit the class, academic year, nor change the student category once payments have started.</p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Row 5 -->
                        <div class="col-md-6">
                            <label class="form-label"><i class="bi bi-person-lines-fill"></i> Parent/Guardian Name</label>
                            <input type="text" name="studParentGuardName" class="form-control <?= isset($errors['studParentGuardName']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studParentGuardName']) ?>">
                            <div class="invalid-feedback"><?= $errors['studParentGuardName'] ?? '' ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="bi bi-telephone-fill"></i> Parent Phone</label>
                            <input type="text" name="studParentGuardPhone" class="form-control <?= isset($errors['studParentGuardPhone']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studParentGuardPhone']) ?>">
                            <div class="invalid-feedback"><?= $errors['studParentGuardPhone'] ?? '' ?></div>
                        </div>

                        <!-- Row 6 -->
                        <div class="col-md-12">
                            <label class="form-label"><i class="bi bi-envelope-at-fill"></i> Parent Email</label>
                            <input type="email" name="studParentGuardEmail" class="form-control <?= isset($errors['studParentGuardEmail']) ? 'is-invalid' : '' ?>" value="<?= esc($student['studParentGuardEmail']) ?>">
                            <div class="invalid-feedback"><?= $errors['studParentGuardEmail'] ?? '' ?></div>
                        </div>

                        <!-- Row 7 -->
                        <div class="col-md-12">
                            <label class="form-label"><i class="bi bi-award-fill"></i> Activity Choice</label>
                            <select name="studActivityChoice" class="form-select <?= isset($errors['studActivityChoice']) ? 'is-invalid' : '' ?>">
                                <option value="">Select Activity</option>
                                <?php foreach ($activities_courses as $activity): ?>
                                    <option value="<?= esc($activity['courseTitle']) ?>" <?= $activity['courseTitle'] == $student['studActivityChoice'] ? 'selected' : '' ?>>
                                        <?= esc($activity['courseTitle']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= $errors['studActivityChoice'] ?? '' ?></div>
                        </div>

                        <!-- Row 8 -->
                        <div class="col-md-6">
                            <label class="form-label"><i class="bi bi-image"></i> Profile Picture</label>
                            <input type="file" name="studentProfilePic" class="form-control <?= isset($errors['studentProfilePic']) ? 'is-invalid' : '' ?>">
                            <div class="invalid-feedback"><?= $errors['studentProfilePic'] ?? '' ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="bi bi-file-earmark-text-fill"></i> Application File (PDF)</label>
                            <input type="file" name="studentApplicationFile" class="form-control <?= isset($errors['studentApplicationFile']) ? 'is-invalid' : '' ?>">
                            <div class="invalid-feedback"><?= $errors['studentApplicationFile'] ?? '' ?></div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <div class="btn-group">
                            <button type="submit" class="btn btn-info">
                                <i class="bi bi-save2-fill me-2"></i> Update Student
                            </button>
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle me-2"></i> Close
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

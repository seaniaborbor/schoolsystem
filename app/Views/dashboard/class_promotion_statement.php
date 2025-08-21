<?php $this->extend('dashboard/partials/layout') ?>
<?= $this->section('main') ?>

<div class="container-fluid mt-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="fw-bold text-dark">
                    <i class="fas fa-user-graduate me-2 text-primary"></i> Student Promotion Statements
                </h3>
                <div>
                    <a href="/dashboard/classes/<?=$classes_detail['classId']?>/<?=$academic_year['academicYearId']?>" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
            <div class="d-flex align-items-center mt-2">
                <span class="badge bg-light text-dark border me-2 p-2">
                    <i class="fas fa-calendar me-1"></i> <?php echo esc($academic_year['academicYear'] ?? 'N/A'); ?>
                </span>
                <span class="badge bg-light text-dark border me-2 p-2">
                    <i class="fas fa-chalkboard me-1"></i> <?php echo esc($classes_detail['className'] ?? 'N/A'); ?>
                </span>
                <span class="badge bg-light text-dark border p-2">
                    <i class="fas fa-users me-1"></i> <?php echo count($promotion_list ?? []); ?> Students
                </span>
            </div>
            <hr class="mt-3">
        </div>
    </div>

    <!-- Filter and Search Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" class="form-control border-0 bg-light" placeholder="Search students..." id="searchStudents">
                                <button class="btn btn-outline-secondary">Search</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select border-0 bg-light" id="filterPromotion">
                                <option value="all">All Students</option>
                                <option value="promoted">Promoted</option>
                                <option value="repeat">Repeating</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Profile Cards -->
    <div class="row g-4" id="studentCards">
        <?php if (!empty($promotion_list)): ?>
            <?php foreach ($promotion_list as $student): ?>
                <div class="col-xl-3 col-lg-3 col-md-4 student-card" 
                     data-promo-type="<?php echo $student['studPromoStmt'] == 'Promoted to next class' ? 'promoted' : 'repeat'; ?>">
                    <div class="card shadow-sm border-0 rounded-3 h-100">
                        <!-- Card Header -->
                        <div class="card-header bg-white pb-0 border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge <?php echo $student['studPromoStmt'] == 'Promoted to next class' ? 'bg-primary' : 'bg-secondary'; ?>">
                                    <?php echo esc($student['studPromoStmt']); ?>
                                </span>
                                <div class="btn-group">
                                    <a href="/dashboard/team/edit/<?=$student['studPromotedBy']?>" class="btn btn-sm  shadow-lg btn-primary ">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="/dashboard/promotion/delete/<?=$student['studPromoId']?>" class="btn btn-sm  shadow-lg btn-info">
                                    <i class="fa fa-trash"></i>
                                </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Card Body -->
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="avatar avatar-xl position-relative">
                                        <img src="<?php echo $student['studentProfilePic'] ? base_url('public_assets/img/students/profiles/' . esc($student['studentProfilePic'])) : 'https://ui-avatars.com/api/?name=' . urlencode($student['studentName']) . '&background=6c757d&color=fff&size=64'; ?>" 
                                             class="rounded-circle" alt="Student Image" style="width: 64px; height: 64px; object-fit: cover;">
                                        <span class="position-absolute bottom-0 end-0 bg-secondary rounded-circle p-1 border border-2 border-white">
                                            <i class="fas <?php echo $student['studentGender'] == 'Male' ? 'fa-mars' : 'fa-venus'; ?> text-white" style="font-size: 10px;"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="card-title mb-0"><?php echo esc($student['studentName']); ?></h6>
                                    <p class="text-muted mb-0">ID: <?php echo esc($student['studIdRefId']); ?></p>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-birthday-cake me-1"></i> 
                                        <?php echo isset($student['studentDob']) ? date('M j, Y', strtotime($student['studentDob'])) : 'N/A'; ?>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-6">
                                    <div class="border rounded p-2 text-center">
                                        <h6 class="mb-0 fw-bold"><?php echo esc($student['studAvrge']); ?>%</h6>
                                        <small class="text-muted">Average Score</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border rounded p-2 text-center">
                                        <h6 class="mb-0 fw-bold"><?php echo esc($student['studConduct']); ?></h6>
                                        <small class="text-muted">Conduct</small>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No student records found</h5>
                    <p class="text-muted">There are no student promotion records for this class.</p>
                    <button class="btn btn-outline-secondary mt-2">
                        <i class="fas fa-plus me-1"></i> Add Students
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Statistics Section -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-0">
                    <h5 class="card-title mb-0 text-dark">Promotion Summary</h5>
                </div>
                <div class="card-body">
                    <?php
                    $promoted = 0;
                    $repeat = 0;
                    if (!empty($promotion_list)) {
                        foreach ($promotion_list as $student) {
                            if ($student['studPromoStmt'] == 'Promoted to next class') {
                                $promoted++;
                            } else {
                                $repeat++;
                            }
                        }
                    }
                    ?>
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="border-end">
                                <h2 class="fw-bold text-dark"><?php echo count($promotion_list); ?></h2>
                                <span class="text-muted">Total Students</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-end">
                                <h2 class="fw-bold text-primary"><?php echo $promoted; ?></h2>
                                <span class="text-muted">Promoted</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-end">
                                <h2 class="fw-bold text-secondary"><?php echo $repeat; ?></h2>
                                <span class="text-muted">Repeating</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <h2 class="fw-bold text-dark"><?php echo count($promotion_list) > 0 ? round(($promoted / count($promotion_list)) * 100, 2) : 0; ?>%</h2>
                            <span class="text-muted">Promotion Rate</span>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h6 class="mb-3 text-dark">Performance Distribution</h6>
                        <div class="progress mb-2" style="height: 20px;">
                            <div class="progress-bar bg-primary" 
                                 role="progressbar" 
                                 style="width: <?php echo count($promotion_list) > 0 ? ($promoted / count($promotion_list)) * 100 : 0; ?>%" 
                                 aria-valuenow="<?php echo $promoted; ?>" 
                                 aria-valuemin="0" 
                                 aria-valuemax="<?php echo count($promotion_list); ?>">
                                <span class="px-2 fw-bold"><?php echo $promoted; ?> Promoted</span>
                            </div>
                            <div class="progress-bar bg-secondary" 
                                 role="progressbar" 
                                 style="width: <?php echo count($promotion_list) > 0 ? ($repeat / count($promotion_list)) * 100 : 0; ?>%" 
                                 aria-valuenow="<?php echo $repeat; ?>" 
                                 aria-valuemin="0" 
                                 aria-valuemax="<?php echo count($promotion_list); ?>">
                                <span class="px-2 fw-bold"><?php echo $repeat; ?> Repeating</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar {
        position: relative;
        display: inline-block;
    }
    .card {
        border: none;
        border-radius: 0.85rem;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1) !important;
    }
    .progress {
        border-radius: 10px;
        background-color: #e9ecef;
    }
    .progress-bar {
        border-radius: 10px;
    }
    .student-card {
        transition: all 0.3s ease;
    }
    .dropdown-toggle::after {
        display: none;
    }
    .btn-outline-secondary {
        border-color: #6c757d;
        color: #6c757d;
    }
    .btn-outline-secondary:hover {
        background-color: #6c757d;
        color: #fff;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter functionality
        const filterSelect = document.getElementById('filterPromotion');
        const studentCards = document.querySelectorAll('.student-card');
        
        filterSelect.addEventListener('change', function() {
            const filterValue = this.value;
            studentCards.forEach(card => {
                if (filterValue === 'all') {
                    card.style.display = 'block';
                } else if (card.getAttribute('data-promo-type') === filterValue) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
        
        // Search functionality
        const searchInput = document.getElementById('searchStudents');
        searchInput.addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            studentCards.forEach(card => {
                const studentName = card.querySelector('.card-title').textContent.toLowerCase();
                const studentId = card.querySelector('.text-muted').textContent.toLowerCase();
                if (studentName.includes(searchText) || studentId.includes(searchText)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
</script>

<?= $this->endSection() ?>
<?php $this->extend('dashboard/partials/layout')?>

<?=$this->section('main')?>
    <div class="container-fluid mt-5 h-100">
        
        <div class="row">
            <div class="col-md-8">
                <?php
                    // Count documents by accessibility status
                    $publicCount = 0;
                    $privateCount = 0;
                    foreach ($documents as $doc) {
                        if ($doc['docAccessbility'] == 1) {
                            $publicCount++;
                        } else {
                            $privateCount++;
                        }
                    }
                ?>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card text-white alert alert-primary shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0 text-dark">Public Documents</h6>
                                    <h4 class="fw-bold"><?= $publicCount ?></h4>
                                </div>
                                <i class="bi bi-unlock-fill text-dark fs-1"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card text-white alert alert-info shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0 text-info ">Private Documents</h6>
                                    <h4 class="fw-bold"><?= $privateCount ?></h4>
                                </div>
                                <i class="bi bi-lock-fill text-info fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>


                <?php if (empty($documents)): ?>
                    <div class="alert alert-info">No documents found.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="myTable">
                            <thead class="table-light" >
                                <tr>
                                  
                                    <th>Document Title</th>
                                    <th>Upload Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                        <?php foreach ($documents as $doc): ?>
                                        <tr>
                                            
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-file-pdf text-danger me-2"></i>
                                                    <?= esc($doc['docTitle']) ?>
                                                </div>
                                            </td>
                                            <td><?= date('M d, Y', strtotime($doc['docCreatedAt'])) ?></td>
                                            <td class="bg-light">                                                    
                                                <?= $doc['docAccessbility'] == 1 ? 'Public' : 'Private' ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="<?= base_url('/dashboard/documents/view/'.$doc['docId']) ?>" 
                                                    class="btn btn-info"
                                                    title="Preview">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="<?= base_url('public_assets/documents/'.$doc['docFile']) ?>" 
                                                    class="btn btn-primary"
                                                    title="Download" download>
                                                        <i class="fas fa-file-download"></i>
                                                    </a>
                                                    <a href="<?= base_url('/dashboard/documents/accessibility/'.$doc['docId']) ?>" 
                                                    class="btn btn-danger"
                                                    title="change accessbility">
                                                        <i class="bi bi-<?= $doc['docAccessbility'] == 1 ? 'unlock-fill' : 'lock' ?>"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                    <!-- Pagination Links -->
                    <div class="mt-4">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="col-md-4">
                <div class="card bg-white shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="text-primary">Upload New Document</h4>
                    </div>
                    <div class="card-body">
                        <form action="/dashboard/documents/upload" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            
                            <div class="mb-3">
                                <label for="docTitle" class="form-label">Document Title</label>
                                <input type="text" class="form-control " id="docTitle" name="docTitle" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="docDescription" class="form-label">Description</label>
                                <textarea class="form-control " id="docDescription" name="docDescription" rows="3"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="document" class="form-label">PDF File (Max 5MB)</label>
                                <input type="file" class="form-control " id="document" name="document" accept=".pdf" required>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="docAccessibility" name="docAccessibility" value="1" checked>
                                    <label class="form-check-label" for="docAccessibility">Make document public</label>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-upload me-2"></i> Upload Document
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?=$this->endSection()?>
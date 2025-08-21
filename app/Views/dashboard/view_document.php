<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>
<div class="container-fluid mt-3">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="text-primary mb-0"><?= esc($document['docTitle']) ?></h4>
                        <small class="text-muted">Uploaded by: <?= esc($document['docUploadedBy']) ?></small>
                    </div>
                    <div class="btn-group">
                        <a href="<?= $filePath ?>" class="btn btn-sm btn-outline-primary" download>
                            <i class="fas fa-download me-1"></i> Download
                        </a>
                        <a href="<?= base_url('dashboard/documents') ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <p><strong>File Type:</strong> <?= strtoupper($fileInfo['type'] ?? 'N/A') ?> Document</p>
                            <p><strong>File Size:</strong> <?= esc($fileInfo['size']) ?> KB</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Upload Date:</strong> <?= date('M j, Y', strtotime($fileInfo['uploadDate'] ?? '')) ?></p>
                        </div>
                        <div class="col-md-4">
                             <p><strong>Accessibility:</strong> <?= ($document['docAccessbility'] == 1) ? 'Public' : 'Private' ?></p>
                        </div>
                    </div>

                    <?php if (!empty($document['docDescription'])): ?>
                        <div class="mb-4 p-3 bg-light rounded">
                            <h5 class="text-primary">Description</h5>
                            <p><?= nl2br(esc($document['docDescription'])) ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="document-viewer border rounded p-2">
                        <?php if (($fileInfo['type'] ?? '') == 'pdf'): ?>
                            <iframe src="<?= $filePath ?>#toolbar=0&navpanes=0" 
                                    class="w-100" 
                                    style="height: 70vh; border: none;"></iframe>
                        <?php else: ?>
                            <div class="alert alert-info text-center py-5">
                                <i class="fas fa-file-alt fa-4x mb-3"></i>
                                <h5>Document Preview Not Available</h5>
                                <p>Please download the file to view its contents</p>
                                <a href="<?= $filePath ?>" class="btn btn-primary mt-2" download>
                                    <i class="fas fa-download me-1"></i> Download File
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end">
                    <div class="btn-group">
                        <a href="<?= base_url('dashboard/documents/delete/' . $document['docId']) ?>" 
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Are you sure you want to delete this document?')">
                            <i class="fas fa-trash me-1"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-md-4">
            <!-- Document Details Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="text-primary mb-0">Document Details</h5>
                </div>
                <div class="card-body">
                    <!-- Share Link -->
                    <div class="mt-4">
                        <h6>Share Document</h6>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" value="<?= $filePath ?>" id="shareLink" readonly>
                            <button class="btn btn-outline-secondary" onclick="copyShareLink()" title="Copy to clipboard">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                        <small class="text-muted">
                            <?= ($document['docAccessbility'] == 1) ? 
                                'This document is publicly accessible' : 
                                'Only authorized users can access this document' ?>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Recent Documents -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h5 class="text-primary mb-0">Recent Documents</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (isset($otherDocument) && !empty($otherDocument)) : ?>
                            <?php foreach ($otherDocument as $doc): ?>
                                <a href="<?= base_url('dashboard/documents/view/' . $doc['docId']) ?>" 
                                   class="list-group-item list-group-item-action">
                                    <?= esc($doc['docTitle']) ?>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-warning">There's no recent documents</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyShareLink() {
    const copyText = document.getElementById("shareLink").value;
    navigator.clipboard.writeText(copyText).then(() => {
        alert("Link copied to clipboard: " + copyText);
    }).catch(err => {
        alert("Failed to copy link: " + err);
    });
}
</script>

<style>
.document-viewer {
    background-color: #f8f9fa;
    min-height: 500px;
}
</style>

<?= $this->endSection() ?>

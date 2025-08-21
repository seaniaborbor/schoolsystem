<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>

<div class="container-fluid px-4 h-100">
    <h4 class="mb-4">Inbox </h4>

    <div class="card shadow-sm border-0 rounded">
        <div class="card-body p-0">
            <?php if (!empty($messages)): ?>
                <ul class="list-group list-group-flush" id="messageList">
                    <?php foreach ($messages as $index => $msg): ?>
                        <li class="list-group-item p-3 <?= !$msg['is_viewed'] ? 'bg-light fw-bold' : '' ?>">
                            <!-- Header clickable to toggle collapse -->
                            <div class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#msg<?= $index ?>" style="cursor:pointer">
                                <div class="d-flex align-items-start">
                                    <i class="fa fa-envelope me-3 text-primary mt-1"></i>
                                    <div>
                                        <div>
                                            <span class="text-dark"><?= esc($msg['name']) ?></span>
                                            <span class="text-muted">- <?= esc($msg['subject']) ?></span>
                                        </div>
                                        <small class="text-muted"><?= date('M d, Y h:i A', strtotime($msg['created_at'])) ?></small>
                                    </div>
                                </div>
                                    <a href="/dashboard/messages/delete/<?= esc($msg['id']) ?>">
                                        <i class="fa fa-trash"></i>
                                    </a>
                            </div>

                            <!-- Collapsible message body -->
                            <div id="msg<?= $index ?>" class="collapse bg-white mt-3">
                                <hr>
                               <div class="alert bg-white rounded shadow-sm p-3" style="border-radus: 10px;">
                                 <p class="mb-1"><?= esc($msg['message'] ?? 'No message content.') ?></p>
                                <span class="badge bg-secondary"><?= $msg['is_viewed'] ? 'Read' : 'Unread' ?></span>
                               </div>
                            </div>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php else: ?>
                <div class="p-4 text-center text-muted">
                    <i class="fa fa-inbox fa-3x mb-3"></i>
                    <p>No messages found.</p>
                </div>
            <?php endif ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

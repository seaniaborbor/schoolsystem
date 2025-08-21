<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>

<div class="container-fluid h-100 py-5">
    <div class="row">
        <div class="col-md-9">
            <div class="card border-0 bg-white">
                <div class="card-header border-bottom-0 py-2 bg-white">
                    <h4 class="mb-4 text-primary">
                        <i class="fas fa-bullhorn text-warning me-2"></i>
                        <?= esc($event['eventTitle']) ?>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                       <?php if (!empty($event)): ?>
                        <div class="col-md-8 mb-4">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-body">
                                            <h6 class="text-muted mb-2 border-bottom">
                                                <i class="fas fa-clock text-primary me-2"></i>
                                                <?= date('h:i A', strtotime($event['eventTime'])) ?>
                                            </h6>
                                            <h6 class="text-muted mb-2 border-bottom">
                                                <i class="fas fa-calendar-alt text-primary me-2"></i>
                                                <?= date('F j, Y', strtotime($event['eventDate'])) ?> 
                                            </h6>
                                            <h6 class="text-muted mb-3 border-bottom">
                                                <i class="fas fa-map-marker-alt text-primary me-2"></i> 
                                                <?= esc($event['eventVenue']) ?>
                                            </h6>
                                            <p class="text-secondary mb-2">
                                                <?= esc($event['eventSubject']) ?>
                                            </p>
                                             <?= $event['eventDetail'] ?>
                                        </div>
                                        <div class="card-footer bg-white border-top-0 d-flex justify-content-between">
                                            
                                            <div class="btn-group">
                                                <a href="/dashboard/events" class="btn   btn-info  " title="Delete">
                                                    <i class="bi bi-arrow-left"></i>
                                                </a>
                                                <a href="/dashboard/events/delete/<?=$event['eventId']?>" class="btn   btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-user text-dark me-1"></i> Created by: <?= esc($event['eventCreatedBy']) ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm bg-sm">
                <div class="card-body">
                    <h4 class="mb-4 text-left text-primary">Edit Upcoming Event</h4>
                        <form action="/dashboard/events/update/<?=$event['eventId']?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="eventTitle" class="form-label">Event Title</label>
                            <input type="text" class="form-control <?= validation_show_error('eventTitle') ? 'is-invalid' : '' ?>" 
                                id="eventTitle" name="eventTitle" 
                                value="<?= set_value('eventTitle', $event['eventTitle']) ?>" required>
                            <div class="invalid-feedback">
                                <?= validation_show_error('eventTitle') ?>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="eventDate" class="form-label">Date</label>
                                <input type="date" class="form-control <?= validation_show_error('eventDate') ? 'is-invalid' : '' ?>" 
                                    id="eventDate" name="eventDate" 
                                    value="<?= set_value('eventDate', $event['eventDate']) ?>" required>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('eventDate') ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="eventTime" class="form-label">Time</label>
                                <input type="time" class="form-control <?= validation_show_error('eventTime') ? 'is-invalid' : '' ?>" 
                                    id="eventTime" name="eventTime" 
                                    value="<?= set_value('eventTime', $event['eventTime']) ?>" required>
                                <div class="invalid-feedback">
                                    <?= validation_show_error('eventTime') ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="eventVenue" class="form-label">Event Venue</label>
                            <input type="text" class="form-control <?= validation_show_error('eventVenue') ? 'is-invalid' : '' ?>" 
                                id="eventVenue" name="eventVenue" 
                                value="<?= set_value('eventVenue', $event['eventVenue']) ?>" required>
                            <div class="invalid-feedback">
                                <?= validation_show_error('eventVenue') ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="eventSubject" class="form-label">Subject/Category</label>
                            <input type="text" class="form-control <?= validation_show_error('eventSubject') ? 'is-invalid' : '' ?>" 
                                id="eventSubject" name="eventSubject" 
                                value="<?= set_value('eventSubject', $event['eventSubject']) ?>" required>
                            <div class="invalid-feedback">
                                <?= validation_show_error('eventSubject') ?>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="eventDetail" class="form-label">Details</label>
                            <textarea id="content" class="form-control <?= validation_show_error('eventDetail') ? 'is-invalid' : '' ?>" 
                                    id="eventDetail" name="eventDetail" rows="3"><?= set_value('eventDetail', $event['eventDetail']) ?></textarea>
                            <div class="invalid-feedback">
                                <?= validation_show_error('eventDetail') ?>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Update Event</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
    <?php if (isset($pager)) : ?>
        <?= $pager->links('events', 'default_full') ?>
        <!-- OR use one of these alternatives: -->
        <?php //= $pager->simpleLinks('events') ?>
        <?php //= $pager->links('events', 'template_name') ?>
    <?php endif; ?>
</div>
</div>

<?= $this->endSection() ?>
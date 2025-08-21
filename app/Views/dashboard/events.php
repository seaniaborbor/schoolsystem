<?php $this->extend('dashboard/partials/layout') ?>

<?= $this->section('main') ?>

<div class="container-fluid h-100 py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 bg-white">
                <div class="card-header py-2 bg-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-primary">
                        <i class="fa fa-calendar"></i> List of Published Events
                    </h4>
                    <!-- Button to trigger modal -->
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createEventModal">
                        <i class="fa fa-plus"></i> Create Event
                    </button>
                </div>
                <div class="card-body">
                    <div class="row">
                       <?php if (!empty($events)): ?>
                            <?php foreach ($events as $event): ?>
                                <div class="col-md-3 mb-4">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-body">
                                            <h5 class="mb-2 text-primary">
                                                <i class="fas fa-bullhorn text-warning me-2"></i>
                                                <?= esc($event['eventTitle']) ?>
                                            </h5>
                                            <hr>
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
                                        </div>
                                        <div class="card-footer bg-white border-top-0 d-flex justify-content-between">
                                            <small class="text-muted">
                                                <i class="fas fa-user text-dark me-1"></i> Created by: <?= esc($event['eventCreatedBy']) ?>
                                            </small>
                                            <div>
                                                <a href="/dashboard/events/view/<?=$event['eventId']?>" class="btn m-0 btn-info btn-sm" title="View">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>No events found.
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        <?php if (isset($pager)) : ?>
            <?= $pager->links('events', 'default_full') ?>
        <?php endif; ?>
    </div>
</div>

<!-- Create Event Modal -->
<div class="modal fade" id="createEventModal" tabindex="-1" aria-labelledby="createEventModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title text-white" id="createEventModalLabel">
            <i class="fa fa-plus-circle"></i> Create New Upcoming Event
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url('dashboard/events/create') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="eventTitle" class="form-label">Event Title</label>
                <input type="text" class="form-control" id="eventTitle" name="eventTitle" required>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="eventDate" class="form-label">Date</label>
                    <input type="date" class="form-control" id="eventDate" name="eventDate" required>
                </div>
                <div class="col-md-6">
                    <label for="eventTime" class="form-label">Time</label>
                    <input type="time" class="form-control" id="eventTime" name="eventTime" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="eventVenue" class="form-label">Event Venue</label>
                <input type="text" class="form-control" id="eventVenue" name="eventVenue" required>
            </div>

            <div class="mb-3">
                <label for="eventSubject" class="form-label">Subject/Category</label>
                <input type="text" class="form-control" id="eventSubject" name="eventSubject" required>
            </div>
            
            <div class="mb-3">
                <label for="eventDetail" class="form-label">Details</label>
                <textarea class="form-control" id="eventDetail" name="eventDetail" rows="3"></textarea>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-info">
                    <i class="fa fa-save"></i> Create Event
                </button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

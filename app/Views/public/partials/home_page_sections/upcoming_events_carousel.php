<div class="container">
    <div class="section-header" data-aos="fade-up">
    <h2 class="section-title">Upcoming Events</h2>
    <p>
        Discover what's happening at Christiana Bedell! Join us for vocational showcases, skill demonstrations, 
        and academic events that highlight our students' achievements.
    </p>
</div>
    <div class="row">
        <?php if (!empty($upcoming_events) && is_array($upcoming_events)): ?>
            <?php foreach ($upcoming_events as $i => $event): ?>
                <div class="col-lg-6 mb-2" data-aos="fade-up"<?= $i % 2 == 1 ? ' data-aos-delay="100"' : '' ?>>
                    <div class="event-card">
                        <div class="event-date">
                            <?php
                                $date = date_create($event['eventDate']);
                                $day = date_format($date, 'd');
                                $month = date_format($date, 'M');
                            ?>
                            <span><?= esc($day) ?></span>
                            <span><?= esc($month) ?></span>
                        </div>
                        <div class="event-content">
                            <h4>
                                <a href="<?= isset($event['url']) ? esc($event['url']) : '#' ?>">
                                    <?= esc($event['eventTitle']) ?>
                                </a>
                            </h4>
                            <p><i class="bi bi-clock"></i> <?= esc($event['eventTime']) ?></p>
                            <p><i class="bi bi-geo-alt"></i> <?= esc($event['eventVenue']) ?></p>
                            <p><?= esc($event['eventSubject']) ?></p>
                            <a href="/events" class="btn btn-sm btn-outline-primary">See Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-calendar-heart"></i> New events coming soon! We're planning fun activities for our students.
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div class="text-center mt-4" data-aos="fade-up">
        <a href="/events" class="btn btn-primary rounded-pill">See All Activities</a>
    </div>
</div>
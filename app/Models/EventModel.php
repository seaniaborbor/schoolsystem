<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table            = 'events';
    protected $primaryKey       = 'eventId';
    protected $allowedFields    = [
        'eventTitle',
        'eventTime',
        'eventDate',
        'eventSubject',
        'eventVenue',
        'eventDetail',
        'eventCreatedBy'
    ];
}

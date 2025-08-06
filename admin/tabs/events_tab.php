<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

// Handle event deletion
if (isset($_GET['delete'])) {
    $eventId = intval($_GET['delete']);
    
    try {
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $stmt->execute([$eventId]);
        $message = "Event deleted successfully!";
    } catch (Exception $e) {
        $error = "Error deleting event: " . $e->getMessage();
    }
}

// Fetch upcoming events
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group events by status and type
$upcomingEvents = array_filter($events, function($event) {
    return $event['status'] === 'upcoming' || 
           (strtotime($event['event_date']) >= strtotime('today') && $event['status'] !== 'cancelled');
});

$pastEvents = array_filter($events, function($event) {
    return $event['status'] === 'completed' || 
           (strtotime($event['event_date']) < strtotime('today') && $event['status'] !== 'cancelled' && $event['status'] !== 'upcoming');
});

$cancelledEvents = array_filter($events, function($event) {
    return $event['status'] === 'cancelled';
});

// Separate events and holidays
$upcomingRegularEvents = array_filter($upcomingEvents, function($event) {
    return ($event['event_type'] ?? 'event') === 'event';
});

$upcomingHolidays = array_filter($upcomingEvents, function($event) {
    return ($event['event_type'] ?? 'event') === 'holiday';
});

$pastRegularEvents = array_filter($pastEvents, function($event) {
    return ($event['event_type'] ?? 'event') === 'event';
});

$pastHolidays = array_filter($pastEvents, function($event) {
    return ($event['event_type'] ?? 'event') === 'holiday';
});
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-calendar-event fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1">Events & Holidays Management</h1>
            <p class="text-muted mb-0">Manage station events and important dates</p>
        </div>
    </div>
    <div>
        <div class="btn-group">
            <a href="index.php?tab=events&action=add" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Add New Event
            </a>
            <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                <span class="visually-hidden">Toggle Dropdown</span>
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="index.php?tab=events&action=add">
                    <i class="bi bi-calendar-event me-2"></i> Add Event
                </a></li>
                <li><a class="dropdown-item" href="index.php?tab=events&action=add&type=holiday">
                    <i class="bi bi-calendar-heart me-2"></i> Add Holiday
                </a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Nav tabs for event categories -->
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" id="upcoming-tab" data-bs-toggle="tab" href="#upcoming" role="tab">
            <i class="bi bi-calendar-check"></i> Upcoming 
            <span class="badge rounded-pill bg-primary"><?= count($upcomingEvents) ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="events-tab" data-bs-toggle="tab" href="#events-only" role="tab">
            <i class="bi bi-calendar-event"></i> Events Only
            <span class="badge rounded-pill bg-info"><?= count($upcomingRegularEvents) + count($pastRegularEvents) ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="holidays-tab" data-bs-toggle="tab" href="#holidays-only" role="tab">
            <i class="bi bi-calendar-heart"></i> Holidays Only
            <span class="badge rounded-pill bg-warning"><?= count($upcomingHolidays) + count($pastHolidays) ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="past-tab" data-bs-toggle="tab" href="#past" role="tab">
            <i class="bi bi-calendar-x"></i> Past 
            <span class="badge rounded-pill bg-secondary"><?= count($pastEvents) ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="cancelled-tab" data-bs-toggle="tab" href="#cancelled" role="tab">
            <i class="bi bi-calendar-minus"></i> Cancelled 
            <span class="badge rounded-pill bg-danger"><?= count($cancelledEvents) ?></span>
        </a>
    </li>
</ul>

<!-- Tab content -->
<div class="tab-content">
    <!-- Upcoming Events Tab -->
    <div class="tab-pane fade show active" id="upcoming" role="tabpanel">
        <?php if (empty($upcomingEvents)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No upcoming events. Click "Add New Event" to create one.
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar-event me-2"></i>Upcoming Events
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Date & Time</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcomingEvents as $event): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($event['image_path'])): ?>
                                                <img src="<?= str_replace('../', '../', $event['image_path']) ?>" alt="Event Image" 
                                                    class="me-3 rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                    style="width: 50px; height: 50px;">
                                                    <i class="bi bi-<?= ($event['event_type'] ?? 'event') === 'holiday' ? 'calendar-heart' : 'calendar-event' ?> text-secondary"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= htmlspecialchars($event['title']) ?></strong>
                                                <?php if (!empty($event['description'])): ?>
                                                    <div class="small text-muted"><?= substr(htmlspecialchars($event['description']), 0, 60) ?>...</div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if (($event['event_type'] ?? 'event') === 'holiday'): ?>
                                            <span class="badge bg-warning text-dark"><i class="bi bi-calendar-heart me-1"></i>Holiday</span>
                                        <?php else: ?>
                                            <span class="badge bg-info"><i class="bi bi-calendar-event me-1"></i>Event</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div><?= date('M j, Y', strtotime($event['event_date'])) ?></div>
                                        <?php if (!empty($event['event_time'])): ?>
                                            <small class="text-muted"><?= date('g:i A', strtotime($event['event_time'])) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($event['location'] ?? 'TBA') ?></td>
                                    <td>
                                        <span class="badge bg-success">Upcoming</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?tab=events&action=edit&id=<?= $event['id'] ?>" class="btn btn-outline-primary" title="Edit <?= ucfirst($event['event_type'] ?? 'event') ?>">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?tab=events&delete=<?= $event['id'] ?>" class="btn btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this <?= ($event['event_type'] ?? 'event') ?>?')" title="Delete <?= ucfirst($event['event_type'] ?? 'event') ?>">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Events Only Tab -->
    <div class="tab-pane fade" id="events-only" role="tabpanel">
        <?php 
        $allRegularEvents = array_merge($upcomingRegularEvents, $pastRegularEvents);
        if (empty($allRegularEvents)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No events found. Click "Add New Event" to create one.
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar-event me-2"></i>All Events (<?= count($allRegularEvents) ?>)
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Date & Time</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allRegularEvents as $event): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($event['image_path'])): ?>
                                                <img src="<?= str_replace('../', '../', $event['image_path']) ?>" alt="Event Image" 
                                                    class="me-3 rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                    style="width: 50px; height: 50px;">
                                                    <i class="bi bi-calendar-event text-secondary"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= htmlspecialchars($event['title']) ?></strong>
                                                <?php if (!empty($event['description'])): ?>
                                                    <div class="small text-muted"><?= substr(htmlspecialchars($event['description']), 0, 60) ?>...</div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div><?= date('M j, Y', strtotime($event['event_date'])) ?></div>
                                        <?php if (!empty($event['event_time'])): ?>
                                            <small class="text-muted"><?= date('g:i A', strtotime($event['event_time'])) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($event['location'] ?? 'TBA') ?></td>
                                    <td>
                                        <?php 
                                        $isPast = strtotime($event['event_date']) < strtotime('today');
                                        $badgeClass = $isPast ? 'bg-secondary' : 'bg-success';
                                        $statusText = $isPast ? 'Past' : 'Upcoming';
                                        if ($event['status'] === 'cancelled') {
                                            $badgeClass = 'bg-danger';
                                            $statusText = 'Cancelled';
                                        }
                                        ?>
                                        <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?tab=events&action=edit&id=<?= $event['id'] ?>" class="btn btn-outline-primary" title="Edit Event">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?tab=events&delete=<?= $event['id'] ?>" class="btn btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this event?')" title="Delete Event">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Holidays Only Tab -->
    <div class="tab-pane fade" id="holidays-only" role="tabpanel">
        <?php 
        $allHolidays = array_merge($upcomingHolidays, $pastHolidays);
        if (empty($allHolidays)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No holidays found. Click "Add Holiday" to create one.
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar-heart me-2"></i>All Holidays (<?= count($allHolidays) ?>)
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Holiday Name</th>
                                    <th>Date</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allHolidays as $holiday): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($holiday['image_path'])): ?>
                                                <img src="<?= str_replace('../', '../', $holiday['image_path']) ?>" alt="Holiday Image" 
                                                    class="me-3 rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-warning bg-opacity-10 rounded me-3 d-flex align-items-center justify-content-center" 
                                                    style="width: 50px; height: 50px;">
                                                    <i class="bi bi-calendar-heart text-warning"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= htmlspecialchars($holiday['title']) ?></strong>
                                                <?php if (!empty($holiday['description'])): ?>
                                                    <div class="small text-muted"><?= substr(htmlspecialchars($holiday['description']), 0, 60) ?>...</div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div><?= date('M j, Y', strtotime($holiday['event_date'])) ?></div>
                                        <small class="text-muted"><?= date('l', strtotime($holiday['event_date'])) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($holiday['location'] ?? 'Country-wide') ?></td>
                                    <td>
                                        <?php 
                                        $isPast = strtotime($holiday['event_date']) < strtotime('today');
                                        $badgeClass = $isPast ? 'bg-secondary' : 'bg-warning text-dark';
                                        $statusText = $isPast ? 'Past' : 'Upcoming';
                                        ?>
                                        <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?tab=events&action=edit&id=<?= $holiday['id'] ?>" class="btn btn-outline-primary" title="Edit Holiday">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?tab=events&delete=<?= $holiday['id'] ?>" class="btn btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this holiday?')" title="Delete Holiday">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Past Events Tab -->
    <div class="tab-pane fade" id="past" role="tabpanel">
        <?php if (empty($pastEvents)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No past events found.
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar-x me-2"></i>Past Events
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Date & Time</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pastEvents as $event): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($event['image_path'])): ?>
                                                <img src="<?= str_replace('../', '../', $event['image_path']) ?>" alt="Event Image" 
                                                    class="me-3 rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                    style="width: 50px; height: 50px;">
                                                    <i class="bi bi-calendar-event text-secondary"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= htmlspecialchars($event['title']) ?></strong>
                                                <?php if (!empty($event['description'])): ?>
                                                    <div class="small text-muted"><?= substr(htmlspecialchars($event['description']), 0, 60) ?>...</div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div><?= date('M j, Y', strtotime($event['event_date'])) ?></div>
                                        <?php if (!empty($event['event_time'])): ?>
                                            <small class="text-muted"><?= date('g:i A', strtotime($event['event_time'])) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($event['location'] ?? 'TBA') ?></td>
                                    <td>
                                        <span class="badge bg-secondary">Past</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?tab=events&action=edit&id=<?= $event['id'] ?>" class="btn btn-outline-primary" title="Edit Event">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?tab=events&delete=<?= $event['id'] ?>" class="btn btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this event?')" title="Delete Event">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Cancelled Events Tab -->
    <div class="tab-pane fade" id="cancelled" role="tabpanel">
        <?php if (empty($cancelledEvents)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No cancelled events found.
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar-minus me-2"></i>Cancelled Events
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Date & Time</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cancelledEvents as $event): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($event['image_path'])): ?>
                                                <img src="<?= str_replace('../', '../', $event['image_path']) ?>" alt="Event Image" 
                                                    class="me-3 rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                    style="width: 50px; height: 50px;">
                                                    <i class="bi bi-calendar-event text-secondary"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= htmlspecialchars($event['title']) ?></strong>
                                                <?php if (!empty($event['description'])): ?>
                                                    <div class="small text-muted"><?= substr(htmlspecialchars($event['description']), 0, 60) ?>...</div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div><?= date('M j, Y', strtotime($event['event_date'])) ?></div>
                                        <?php if (!empty($event['event_time'])): ?>
                                            <small class="text-muted"><?= date('g:i A', strtotime($event['event_time'])) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($event['location'] ?? 'N/A') ?></td>
                                    <td>
                                        <span class="badge bg-danger">Cancelled</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?tab=events&action=edit&id=<?= $event['id'] ?>" class="btn btn-outline-primary" title="Edit Event">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?tab=events&delete=<?= $event['id'] ?>" class="btn btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this event?')" title="Delete Event">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

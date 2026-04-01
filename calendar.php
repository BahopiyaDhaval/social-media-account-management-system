<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

// Fetch scheduled posts for calendar
$stmt = $pdo->prepare("SELECT p.id, p.content, p.scheduled_at, p.status, s.platform FROM scheduled_posts p JOIN social_accounts s ON p.account_id = s.id WHERE p.user_id = ?");
$stmt->execute([$user_id]);
$posts = $stmt->fetchAll();

$events = [];
foreach ($posts as $post) {
    $events[] = [
        'id' => $post['id'],
        'title' => ucfirst($post['platform']) . ': ' . (strlen($post['content']) > 20 ? substr($post['content'], 0, 20) . '...' : $post['content']),
        'start' => $post['scheduled_at'],
        'color' => $post['status'] == 'posted' ? '#198754' : ($post['status'] == 'failed' ? '#dc3545' : '#0d6efd'),
        'extendedProps' => [
            'platform' => $post['platform'],
            'content' => $post['content'],
            'status' => $post['status']
        ]
    ];
}
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Content Calendar</h2>
            <a href="post-scheduler.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>New Post
            </a>
        </div>

        <div class="card p-4">
            <div id="calendar"></div>
        </div>
    </main>
</div>

<!-- Event Detail Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Post Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="fw-bold small text-muted text-uppercase d-block mb-1">Platform</label>
                    <div id="modalPlatform" class="fw-bold"></div>
                </div>
                <div class="mb-3">
                    <label class="fw-bold small text-muted text-uppercase d-block mb-1">Content</label>
                    <div id="modalContent" class="p-2 bg-light border rounded small"></div>
                </div>
                <div class="mb-3">
                    <label class="fw-bold small text-muted text-uppercase d-block mb-1">Scheduled Date</label>
                    <div id="modalDate"></div>
                </div>
                <div class="mb-0">
                    <label class="fw-bold small text-muted text-uppercase d-block mb-1">Status</label>
                    <span id="modalStatus" class="status-badge"></span>
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" id="modalDeleteBtn" class="btn btn-sm btn-outline-danger me-auto" onclick="return confirm('Are you sure you want to cancel this post?')">Delete</a>
                <a href="#" id="modalEditBtn" class="btn btn-sm btn-light border">Edit</a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: <?php echo json_encode($events); ?>,
        eventClick: function(info) {
            const props = info.event.extendedProps;
            document.getElementById('modalPlatform').innerText = props.platform.charAt(0).toUpperCase() + props.platform.slice(1);
            document.getElementById('modalContent').innerText = props.content;
            document.getElementById('modalDate').innerText = info.event.start.toLocaleString();
            
            const statusEl = document.getElementById('modalStatus');
            statusEl.innerText = props.status.charAt(0).toUpperCase() + props.status.slice(1);
            statusEl.className = 'status-badge status-' + props.status;

            document.getElementById('modalEditBtn').href = 'edit-post.php?id=' + info.event.id;
            document.getElementById('modalDeleteBtn').href = 'delete-post.php?id=' + info.event.id;
            
            var modal = new bootstrap.Modal(document.getElementById('eventModal'));
            modal.show();
        }
    });
    calendar.render();
});
</script>

<?php include 'includes/footer.php'; ?>

<?php
include __DIR__ . '/config.php';

if (!is_logged_in()) {
    header('Location: /sign-in.php');
    exit();
}

$userStmt = $conn->prepare('SELECT user_id, role FROM users WHERE user_id = ?');
$userStmt->execute([$_SESSION['user_id']]);
$currentUser = $userStmt->fetch(PDO::FETCH_ASSOC);

if (!$currentUser || !in_array($currentUser['role'], ['member', 'trainer'], true)) {
    header('Location: /index.php?error=access_denied');
    exit();
}

$userId = (int) $currentUser['user_id'];
$role = $currentUser['role'];

if (empty($_SESSION['booking_csrf_token'])) {
    $_SESSION['booking_csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['booking_csrf_token'];

$page_title = 'Personal Training';
$errors = [
    'access_denied' => 'You do not have permission to perform that action.',
    'invalid_request' => 'The request could not be verified. Please try again.',
    'invalid_slot' => 'Enter a valid future date, duration, and price.',
    'slot_conflict' => 'That time overlaps another slot in your diary.',
    'slot_in_past' => 'A slot must start in the future.',
    'slot_unavailable' => 'That appointment is no longer available.',
    'booking_unavailable' => 'That booking can no longer be cancelled.',
];
$successMessages = [
    'slot_created' => 'Your availability has been added.',
    'booking_created' => 'Your personal training session is booked.',
    'booking_cancelled' => 'Your booking has been cancelled and the slot is available again.',
];

include __DIR__ . '/templates/header.php';
?>

<?php
$escape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$messageCode = isset($_GET['error']) ? (string) $_GET['error'] : '';
$successCode = isset($_GET['success']) ? (string) $_GET['success'] : '';
if (isset($errors[$messageCode])) {
    echo '<p class="booking-message booking-error" role="alert">' . $escape($errors[$messageCode]) . '</p>';
}
if (isset($successMessages[$successCode])) {
    echo '<p class="booking-message booking-success" role="status">' . $escape($successMessages[$successCode]) . '</p>';
}
?>

<?php if ($role === 'trainer'): ?>
    <section class="booking-panel" aria-labelledby="availability-heading">
        <h3 id="availability-heading">Add availability</h3>
        <p>Add appointment times that members can book. Overlapping slots are not allowed.</p>
        <form class="booking-form" method="post" action="/functions/trainer-slots.php">
            <input type="hidden" name="csrf_token" value="<?php echo $escape($csrfToken); ?>">
            <label for="starts_at">Date and start time</label>
            <input type="datetime-local" id="starts_at" name="starts_at" required>
            <label for="duration">Duration (minutes)</label>
            <input type="number" id="duration" name="duration" min="1" max="65535" required>
            <label for="price">Price</label>
            <input type="number" id="price" name="price" min="0" max="9999.99" step="0.01" required>
            <button type="submit">Add appointment</button>
        </form>
    </section>

    <section class="booking-panel" aria-labelledby="diary-heading">
        <h3 id="diary-heading">Your upcoming diary</h3>
        <?php
        $diaryStmt = $conn->prepare(
            "SELECT s.pt_slot_id, s.starts_at, s.duration, s.price, b.status AS booking_status, u.email AS member_email
             FROM pt_slots s
             LEFT JOIN bookings b ON b.pt_slot_id = s.pt_slot_id AND b.status <> 'cancelled'
             LEFT JOIN users u ON u.user_id = b.user_id
             WHERE s.trainer_id = ? AND s.starts_at > CURRENT_TIMESTAMP
             ORDER BY s.starts_at"
        );
        $diaryStmt->execute([$userId]);
        $diary = $diaryStmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <?php if (!$diary): ?>
            <p>You have not added any upcoming appointments.</p>
        <?php else: ?>
            <div class="booking-table-wrap">
                <table class="booking-table">
                    <thead>
                        <tr><th>Date and time</th><th>Duration</th><th>Price</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($diary as $slot): ?>
                        <tr>
                            <td><?php echo $escape(date('M j, Y g:i A', strtotime($slot['starts_at']))); ?></td>
                            <td><?php echo $escape($slot['duration']); ?> minutes</td>
                            <td><?php echo $escape(number_format((float) $slot['price'], 2)); ?></td>
                            <td><?php echo $slot['booking_status'] !== null
                                ? $escape(ucfirst(str_replace('_', ' ', $slot['booking_status']))) . ' by ' . $escape($slot['member_email'])
                                : 'Available'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php else: ?>
    <section class="booking-panel" aria-labelledby="available-heading">
        <h3 id="available-heading">Available appointments</h3>
        <?php
        $availableStmt = $conn->prepare(
            "SELECT s.pt_slot_id, s.starts_at, s.duration, s.price, u.email AS trainer_email
             FROM pt_slots s
             INNER JOIN users u ON u.user_id = s.trainer_id AND u.role = 'trainer'
             WHERE s.starts_at > CURRENT_TIMESTAMP
               AND NOT EXISTS (
                   SELECT 1 FROM bookings b
                   WHERE b.pt_slot_id = s.pt_slot_id AND b.status <> 'cancelled'
               )
             ORDER BY s.starts_at"
        );
        $availableStmt->execute();
        $availableSlots = $availableStmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <?php if (!$availableSlots): ?>
            <p>There are no upcoming appointments available right now.</p>
        <?php else: ?>
            <div class="booking-table-wrap">
                <table class="booking-table">
                    <thead>
                        <tr><th>Trainer</th><th>Date and time</th><th>Duration</th><th>Price</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($availableSlots as $slot): ?>
                        <tr>
                            <td><?php echo $escape($slot['trainer_email']); ?></td>
                            <td><?php echo $escape(date('M j, Y g:i A', strtotime($slot['starts_at']))); ?></td>
                            <td><?php echo $escape($slot['duration']); ?> minutes</td>
                            <td><?php echo $escape(number_format((float) $slot['price'], 2)); ?></td>
                            <td>
                                <form method="post" action="/functions/book-slot.php">
                                    <input type="hidden" name="csrf_token" value="<?php echo $escape($csrfToken); ?>">
                                    <input type="hidden" name="pt_slot_id" value="<?php echo $escape($slot['pt_slot_id']); ?>">
                                    <button type="submit">Book</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="booking-panel" aria-labelledby="bookings-heading">
        <h3 id="bookings-heading">Your upcoming bookings</h3>
        <?php
        $bookingsStmt = $conn->prepare(
            "SELECT b.booking_id, s.starts_at, s.duration, s.price, u.email AS trainer_email
             FROM bookings b
             INNER JOIN pt_slots s ON s.pt_slot_id = b.pt_slot_id
             INNER JOIN users u ON u.user_id = s.trainer_id
             WHERE b.user_id = ? AND b.status = 'booked' AND s.starts_at > CURRENT_TIMESTAMP
             ORDER BY s.starts_at"
        );
        $bookingsStmt->execute([$userId]);
        $bookings = $bookingsStmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <?php if (!$bookings): ?>
            <p>You do not have any upcoming personal training bookings.</p>
        <?php else: ?>
            <div class="booking-table-wrap">
                <table class="booking-table">
                    <thead>
                        <tr><th>Trainer</th><th>Date and time</th><th>Duration</th><th>Price</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo $escape($booking['trainer_email']); ?></td>
                            <td><?php echo $escape(date('M j, Y g:i A', strtotime($booking['starts_at']))); ?></td>
                            <td><?php echo $escape($booking['duration']); ?> minutes</td>
                            <td><?php echo $escape(number_format((float) $booking['price'], 2)); ?></td>
                            <td>
                                <form method="post" action="/functions/cancel-booking.php">
                                    <input type="hidden" name="csrf_token" value="<?php echo $escape($csrfToken); ?>">
                                    <input type="hidden" name="booking_id" value="<?php echo $escape($booking['booking_id']); ?>">
                                    <button type="submit">Cancel</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/templates/footer.php'; ?>

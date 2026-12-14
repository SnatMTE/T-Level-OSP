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

include __DIR__ . '/templates/header.php';
?>

<?php if ($role === 'trainer'): ?>
    <section class="booking-panel" aria-labelledby="availability-heading">
        <h3 id="availability-heading">Add availability</h3>
        <p>Add appointment times that members can book.</p>
        <form class="booking-form" method="post" action="/functions/trainer-slots.php">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <label for="starts_at">Date and start time</label>
            <input type="datetime-local" id="starts_at" name="starts_at" required>
            <label for="duration">Duration (minutes)</label>
            <input type="number" id="duration" name="duration" min="1" required>
            <label for="price">Price</label>
            <input type="number" id="price" name="price" min="0" step="0.01" required>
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
            <table class="booking-table">
                <thead>
                    <tr><th>Date and time</th><th>Duration</th><th>Price</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($diary as $slot): ?>
                    <tr>
                        <td><?php echo date('M j, Y g:i A', strtotime($slot['starts_at'])); ?></td>
                        <td><?php echo $slot['duration']; ?> minutes</td>
                        <td><?php echo number_format((float) $slot['price'], 2); ?></td>
                        <td><?php echo $slot['booking_status'] !== null ? ucfirst($slot['booking_status']) . ' by ' . $slot['member_email'] : 'Available'; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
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
            <table class="booking-table">
                <thead>
                    <tr><th>Trainer</th><th>Date and time</th><th>Duration</th><th>Price</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php foreach ($availableSlots as $slot): ?>
                    <tr>
                        <td><?php echo $slot['trainer_email']; ?></td>
                        <td><?php echo date('M j, Y g:i A', strtotime($slot['starts_at'])); ?></td>
                        <td><?php echo $slot['duration']; ?> minutes</td>
                        <td><?php echo number_format((float) $slot['price'], 2); ?></td>
                        <td>
                            <form method="post" action="/functions/book-slot.php">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                <input type="hidden" name="pt_slot_id" value="<?php echo $slot['pt_slot_id']; ?>">
                                <button type="submit">Book</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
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
            <table class="booking-table">
                <thead>
                    <tr><th>Trainer</th><th>Date and time</th><th>Duration</th><th>Price</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?php echo $booking['trainer_email']; ?></td>
                        <td><?php echo date('M j, Y g:i A', strtotime($booking['starts_at'])); ?></td>
                        <td><?php echo $booking['duration']; ?> minutes</td>
                        <td><?php echo number_format((float) $booking['price'], 2); ?></td>
                        <td>
                            <form method="post" action="/functions/cancel-booking.php">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                                <button type="submit">Cancel</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/templates/footer.php'; ?>

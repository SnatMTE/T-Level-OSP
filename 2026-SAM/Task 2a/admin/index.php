<?php
//General includes
include __DIR__ . '/../config.php';


$page_title = "Admin";

//Lets include the header
include __DIR__ . '/../templates/header.php';
?>

<?php
    if (!is_admin()) {
        header("Location: ../index.php?error=access_denied");
        exit();
    }

    isset($_GET['success']) && $_GET['success'] === 'user_deleted' ? print("<p style='color: green;'>User has been deleted successfully.</p>") : null;
    isset($_GET['error']) && $_GET['error'] === 'cannot_delete_self' ? print("<p style='color: red;'>You cannot delete your own account.</p>") : null;  
?>
<div class="book-container">
    <div class="book-image">
        <h3>Users</h3>
        <table>
            <tr>
                <th>User ID</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
            <?php
            $stmt = $conn->prepare("SELECT * FROM users");
            $stmt->execute();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($users as $user) {
                echo "<tr>";
                echo "<td><a href='view_user.php?user_id=" . htmlspecialchars($user['user_id']) . "'>" . htmlspecialchars($user['user_id']) . "</a></td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>" . htmlspecialchars($user['role']) . "</td>";
                echo "<td><a href='view_user.php?user_id=" . htmlspecialchars($user['user_id']) . "'>View</a> | <a href='edit_user.php?user_id=" . htmlspecialchars($user['user_id']) . "'>Edit</a> | <a href='/functions/admin/delete_user.php?user_id=" . htmlspecialchars($user['user_id']) . "'>Delete</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
    <div class="book-details">
        <h3>Analytics</h3>
        <canvas id="userRoleChart" width="400" height="200"></canvas>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('userRoleChart').getContext('2d');
            const userRoleChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'], // Example months
                    datasets: [{
                        label: 'Admins',
                        data: [5, 10, 15, 20, 25, 30, 35], // Example data for admins
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1,
                        fill: false
                    },
                    {
                        label: 'Users',
                        data: [50, 60, 70, 80, 90, 100, 110], // Example data for users
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                        fill: false
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>
        <h3>Currently PT Bookings</h3>
        <p>
            <ul>
                <?php

                // pt_slot_id, trainer_id, starts_at, duration, price

                $stmt = $conn->prepare("SELECT * FROM pt_slots");
                $stmt->execute();
                $pt_slots = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($pt_slots as $slot) {
                    echo "<li>PT Slot ID: " . htmlspecialchars($slot['pt_slot_id']) . ", Trainer ID: " . htmlspecialchars($slot['trainer_id']) . ", Starts At: " . htmlspecialchars($slot['starts_at']) . ", Duration: " . htmlspecialchars($slot['duration']) . ", Price: " . htmlspecialchars($slot['price']) . "</li>";
                }

                ?>
            </ul>
        </p>
    </div>
</div>


<?php
//Lets include the footer
include __DIR__ . '/../templates/footer.php';
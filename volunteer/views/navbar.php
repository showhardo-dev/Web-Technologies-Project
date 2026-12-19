<?php // Navigation menu shared by every Volunteer page. ?>
<hr>

<div class="navbar">
    <a href="../../commonui/home.html">Home</a> |
    <a href="home.php">Volunteer Home</a> |

    <?php if (volunteerId()): ?>
        <a href="tasks.php">Tasks</a> |
        <a href="rescue.php">Rescue</a> |
        <a href="animal_care.php">Animal Care</a> |
        <span>Welcome, <?= e($_SESSION["volunteer_name"]) ?> (<?= e(formatVolunteerId(volunteerId())) ?>)</span>

        <form method="POST" action="../controllers/logout.php">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <button type="submit">Logout</button>
        </form>
    <?php else: ?>
        <a href="volunteer_registration.php">Volunteer Registration</a> |
        <a href="login.php">Login</a>
    <?php endif; ?>
</div>

<hr>

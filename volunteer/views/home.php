<?php require_once __DIR__ . "/../controllers/common.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rescue and Care Volunteers</title>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/common.css">
</head>
<body>

    <h1 align="center">Rescue &amp; Care Volunteers</h1>
    <h3 align="center">Volunteers for Rescue Operations and Animal Care</h3>

    <?php require __DIR__ . "/navbar.php"; ?>

    <h2 align="center">Every Rescue Needs a Helping Hand</h2>
    <p align="center">
        Join our volunteer team and help animals in need get rescued, treated and cared for.
    </p>
    <?php if (!volunteerId()): ?>
        <center><a href="volunteer_registration.php"><button type="button">Become a Volunteer</button></a></center>
    <?php endif; ?>

    <br>

    <fieldset>
        <legend align="center">What We Do</legend>
        <table width="100%">
            <tr>
                <td  width="33%">
                    <h3>Rescue Operations</h3>
                    <p>Respond to rescue requests, report locations and help bring injured animals to safety.</p>
                </td>
                <td  width="33%">
                    <h3>Animal Care</h3>
                    <p>Feed, monitor and record the health and behavior of animals recovering in our care.</p>
                </td>
                <td  width="33%">
                    <h3>Task Scheduling</h3>
                    <p>Get assigned tasks that fit your available days and times, and track their status.</p>
                </td>
            </tr>
        </table>
    </fieldset>

    <hr>

    <footer align="center">&copy; 2026 Rescue &amp; Care Volunteers. All rights reserved.</footer>

</body>
</html>

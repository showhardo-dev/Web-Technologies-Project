<?php require_once __DIR__."/../controllers/common.php"; requireSuccess("donation_submit.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Donation Submitted</title>
    <link rel="stylesheet" href="../css/public_user.css">
</head>

<body>

    <div class="page-container">

        <header class="page-header">
            <h1>Animal Shelter Management System</h1>
            <h2>Donation Submitted</h2>
        </header>

        <main class="registration-container">

            <h2>Thank You for Your Donation!</h2>

            <p>
                Your donation pledge has been recorded. No payment was processed.
                Your support will help provide food, medicine, shelter and care
                for animals in need.
            </p>

            <div class="form-buttons">

                <a href="donation.php" class="action-btn">
                    Make Another Donation
                </a>

                <a href="available_animals.php" class="action-btn">
                    View Available Animals
                </a>

            </div>

        </main>

        <footer class="page-footer">
            <p>Animal Shelter Management System</p>
        </footer>

    </div>

</body>

</html>

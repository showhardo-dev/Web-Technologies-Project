<?php require_once __DIR__."/../controllers/common.php"; [$model,$conn]=database(); $stats=$model->getStats($conn); $model->closeConn($conn); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Animal Shelter Management System</title>

    <link rel="stylesheet" href="../css/public_user.css">
</head>

<body>

    <div class="page-container wide-page">

        <header class="page-header">
            <h1>Animal Shelter Management System</h1>
            <h2>Find a Friend. Save a Life.</h2>
        </header>


        <nav class="main-nav">

            <a href="home.php" class="active">Home</a>

            <a href="available_animals.php">
                Available Animals
            </a>

            <a href="adoption_request.php">
                Adoption Request
            </a>

            <a href="donation.php">
                Donation
            </a>

            <a href="registration.php">
                Registration
            </a>

        <a href="../../commonui/home.html">Common Home</a>
<?php if (userId()): ?><span>Welcome, <?= e($_SESSION['public_user_name']) ?></span><form method="post" action="../controllers/logout.php"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button class="btn secondary-btn">Logout</button></form><?php else: ?><a href="login.php">Login</a><?php endif; ?></nav>


        <section class="home-hero">

            <div class="home-hero-content">

                <h2>
                    Give an Animal a Loving Home
                </h2>

                <p>
                    Browse animals waiting for adoption,
                    submit an adoption request or support
                    our shelter through donations.
                </p>

                <div class="home-buttons">

                    <a href="available_animals.php"
                       class="action-btn">
                        View Animals
                    </a>

                    <a href="donation.php"
                       class="action-btn secondary-home-btn">
                        Donate Now
                    </a>

                </div>

            </div>

        </section>


        <section class="home-section">

            <h2>What You Can Do</h2>

            <div class="home-card-container">


                <div class="home-card">

                    <h3>Find Animals</h3>

                    <p>
                        Explore animals currently available
                        for adoption and learn more about them.
                    </p>

                    <a href="available_animals.php"
                       class="home-card-link">
                        Browse Animals
                    </a>

                </div>


                <div class="home-card">

                    <h3>Adopt a Pet</h3>

                    <p>
                        Found the right companion?
                        Submit your adoption request easily.
                    </p>

                    <a href="adoption_request.php"
                       class="home-card-link">
                        Adoption Request
                    </a>

                </div>


                <div class="home-card">

                    <h3>Support the Shelter</h3>

                    <p>
                        Your donation helps provide food,
                        treatment and shelter for animals.
                    </p>

                    <a href="donation.php"
                       class="home-card-link">
                        Make a Donation
                    </a>

                </div>

            </div>

        </section>


        <section class="home-stats">

            <div class="stat-box">
                <h3 id="animalCount"><?= e($stats['animals']) ?></h3>
                <p>Animals Available</p>
            </div>

            <div class="stat-box">
                <h3 id="adoptionCount"><?= e($stats['adoptions']) ?></h3>
                <p>Approved Adoption Requests</p>
            </div>

            <div class="stat-box">
                <h3 id="supportCount"><?= e($stats['supporters']) ?></h3>
                <p>Recorded Donors</p>
            </div>

        </section>


        <section class="home-message">

            <h2>Every Animal Deserves a Second Chance</h2>

            <p>
                Together, we can provide rescued animals
                with safety, care and a loving family.
            </p>

        </section>


        <footer class="page-footer">
            <p>Animal Shelter Management System</p>
        </footer>

    </div>


    <script src="../js/public_user.js"></script>

</body>

</html>

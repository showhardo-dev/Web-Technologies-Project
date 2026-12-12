<?php require_once __DIR__ . "/../controllers/animal_control.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Available Animals</title>
    <link rel="stylesheet" href="../css/public_user.css">
</head>

<body>

    <div class="page-container wide-page">

        <header class="page-header">
            <h1>Animal Shelter Management System</h1>
            <h2>Available Animals</h2>
        </header>

        <nav class="main-nav"><a href="home.php">Home</a>
            <a href="available_animals.php" class="active">Available Animals</a>
            <a href="adoption_request.php">Adoption Request</a>
            <a href="donation.php">Donation</a>
        </nav>

        <section class="animals-hero">
            <h2>Find Your New Best Friend</h2>

            <p>
                Meet some of the animals waiting for a loving home.
                Choose your favourite animal and submit an adoption request.
            </p>
        </section>

        <main class="animals-container">

            <form id="animal-search" method="get" class="form-section">
<label for="search">Search name, breed or ID:</label><input id="search" name="search" value="<?= e($search) ?>">
<label for="type">Type:</label><select id="type" name="type"><?php foreach ([''=>'All','Dog'=>'Dog','Cat'=>'Cat','Bird'=>'Bird','Other'=>'Other'] as $v=>$label): ?><option value="<?= e($v) ?>" <?= $type===$v?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select><button type="submit" class="btn primary-btn">Search</button></form>
<p id="search-status" aria-live="polite"></p><div class="animal-card-container" id="animal-results">
<?php foreach ($animals as $a): ?>
<div class="animal-card"><img src="<?= e($a['image_url']) ?>" alt="<?= e($a['animal_name']) ?>"><div class="animal-card-content"><h3><?= e($a['animal_name']) ?></h3>
<?php foreach (['animal_id'=>'Animal ID','animal_type'=>'Type','breed'=>'Breed','age'=>'Age','gender'=>'Gender','health'=>'Health','temperament'=>'Temperament','status'=>'Status'] as $key=>$label): ?><p><strong><?= e($label) ?>:</strong> <?= e($a[$key]) ?></p><?php endforeach; ?>
<a href="adoption_request.php?animal=<?= e(rawurlencode($a['animal_id'])) ?>" class="action-btn">Adopt Now</a></div></div>
<?php endforeach; ?><?php if (!$animals): ?><p>No available animals found.</p><?php endif; ?></div>
</main>

        <footer class="page-footer">
            <p>Animal Shelter Management System</p>
        </footer>

    </div>

<script src="../js/animal_search.js"></script></body>

</html>

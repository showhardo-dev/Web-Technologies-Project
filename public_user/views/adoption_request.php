<?php require_once __DIR__ . "/../controllers/adoption_control.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adoption Request</title>
    <link rel="stylesheet" href="../css/public_user.css">
</head>

<body>

    <div class="page-container">

        <header class="page-header">
            <h1>Animal Shelter Management System</h1>
            <h2>Adoption Request</h2>
        </header>

        <nav class="main-nav"><a href="home.php">Home</a>
            <a href="available_animals.php">Available Animals</a>
            <a href="adoption_request.php" class="active">Adoption Request</a>
            <a href="donation.php">Donation</a>
        </nav>


        <main class="registration-container">

            <form method="post" action=""
                  onsubmit="return adoptionVal()"
                  novalidate>
<input type="hidden" name="request_id" value="<?= e($id) ?>">
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>">


                <fieldset class="form-section">

                    <legend>Animal Information</legend>


                    <div class="form-group">

                        <label for="animal_id">Animal ID:</label>

                        <input
                            type="text"
                            id="animal_id"
                            name="animal_id"
                            onkeyup="animalIdCheck()" value="<?= e($d['animal_id'] ?? '') ?>">

                        <p id="animaliderror" class="error-message"><?= e($errors['animaliderror'] ?? '') ?></p>

                    </div>


                    <div class="form-group">

                        <label for="animal_name">Animal Name:</label>

                        <input
                            type="text"
                            id="animal_name"
                            name="animal_name"
                            onkeyup="animalNameCheck()" value="<?= e($d['animal_name'] ?? '') ?>">

                        <p id="animalnameerror" class="error-message"><?= e($errors['animalnameerror'] ?? '') ?></p>

                    </div>

                </fieldset>


                <fieldset class="form-section">

                    <legend>Applicant Information</legend>


                    <div class="form-group">

                        <label for="adopter_name">Full Name:</label>

                        <input
                            type="text"
                            id="adopter_name"
                            name="adopter_name"
                            onkeyup="adopterNameCheck()" value="<?= e($d['adopter_name'] ?? '') ?>">

                        <p id="adopternameerror" class="error-message"><?= e($errors['adopternameerror'] ?? '') ?></p>

                    </div>


                    <div class="form-group">

                        <label for="adopter_email">Email:</label>

                        <input
                            type="email"
                            id="adopter_email"
                            name="adopter_email"
                            onkeyup="adopterEmailCheck()" value="<?= e($d['adopter_email'] ?? '') ?>">

                        <p id="adopteremailerror" class="error-message"><?= e($errors['adopteremailerror'] ?? '') ?></p>

                    </div>


                    <div class="form-group">

                        <label for="adopter_phone">Phone Number:</label>

                        <input
                            type="tel"
                            id="adopter_phone"
                            name="adopter_phone"
                            onkeyup="adopterPhoneCheck()" value="<?= e($d['adopter_phone'] ?? '') ?>">

                        <p id="adopterphoneerror" class="error-message"><?= e($errors['adopterphoneerror'] ?? '') ?></p>

                    </div>


                    <div class="form-group">

                        <label for="adopter_address">Address:</label>

                        <textarea
                            id="adopter_address"
                            name="adopter_address"
                            rows="3"
                            onkeyup="addressCheck()"><?= e($d['adopter_address'] ?? '') ?></textarea>

                        <p id="addresserror" class="error-message"><?= e($errors['addresserror'] ?? '') ?></p>

                    </div>


                    <div class="form-group">

                        <label for="adoption_housing">
                            Housing Type:
                        </label>

                        <select
                            id="adoption_housing"
                            name="housing_type"
                            onchange="adoptionHousingCheck()">

                            <option value="" <?= ($d['housing_type'] ?? '') === '' ? 'selected' : '' ?>>Select Housing Type</option>
                            <option value="House" <?= ($d['housing_type'] ?? '') === 'House' ? 'selected' : '' ?>>House</option>
                            <option value="Apartment" <?= ($d['housing_type'] ?? '') === 'Apartment' ? 'selected' : '' ?>>Apartment</option>
                            <option value="Other" <?= ($d['housing_type'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>

                        </select>

                        <p id="adoptionhousingerror" class="error-message"><?= e($errors['adoptionhousingerror'] ?? '') ?></p>

                    </div>


                    <div class="form-group">

                        <label>Previous Pet Experience:</label>

                        <div class="option-group">

                            <label>
                                <input
                                    type="radio"
                                    name="adoption_pet_experience"
                                    value="Yes"
                                    onchange="adoptionExperienceCheck()" <?= ($d['adoption_pet_experience'] ?? '') === 'Yes' ? 'checked' : '' ?>>
                                Yes
                            </label>

                            <label>
                                <input
                                    type="radio"
                                    name="adoption_pet_experience"
                                    value="No"
                                    onchange="adoptionExperienceCheck()" <?= ($d['adoption_pet_experience'] ?? '') === 'No' ? 'checked' : '' ?>>
                                No
                            </label>

                        </div>

                        <p id="adoptionexperienceerror"
                           class="error-message"><?= e($errors['adoptionexperienceerror'] ?? '') ?></p>

                    </div>


                    <div class="form-group">

                        <label for="adoption_reason">
                            Reason for Adoption:
                        </label>

                        <textarea
                            id="adoption_reason"
                            name="adoption_reason"
                            rows="4"
                            onkeyup="adoptionReasonCheck()"><?= e($d['adoption_reason'] ?? '') ?></textarea>

                        <p id="adoptionreasonerror"
                           class="error-message"><?= e($errors['adoptionreasonerror'] ?? '') ?></p>

                    </div>

                </fieldset>


                <p class="error-message"><?= e($errors['general'] ?? '') ?></p>
<div class="form-buttons">

                    <input
                        type="submit" name="submit"
                        value="<?= $id ? 'Update Request' : 'Submit Adoption Request' ?>"
                        class="btn primary-btn">

                    <input
                        type="reset"
                        value="Reset"
                        class="btn secondary-btn">

                </div>

                <p id="adoptionSuccessMessage"></p>

            </form>


            <div class="back-link">
                <a href="available_animals.php">
                    Back to Available Animals
                </a>
            </div>

        <section class="form-section"><h2>My Adoption Requests</h2>
<?php foreach ($requests as $r): ?>
<div class="history-item"><strong><?= e($r['animal_id']) ?> - <?= e($r['animal_name']) ?></strong> | <?= e($r['status']) ?><p><?= e($r['adoption_reason']) ?></p>
<?php if ($r['status']==='Pending'): ?>
<a class="action-btn" href="adoption_request.php?edit=<?= e($r['request_id']) ?>">Edit</a>
<form method="post" action="adoption_request.php" onsubmit="return confirm('Delete this pending request?')">
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="request_id" value="<?= e($r['request_id']) ?>"><button class="btn secondary-btn" name="operation" value="delete">Delete</button></form>
<?php endif; ?></div><?php endforeach; ?>
<?php if (!$requests): ?><p>No requests yet.</p><?php endif; ?></section>
</main>


        <footer class="page-footer">
            <p>Animal Shelter Management System</p>
        </footer>

    </div>


    <script src="../js/public_user.js"></script>

</body>

</html>

<?php require_once __DIR__ . "/../controllers/registration_control.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Public User Registration</title>
    <link rel="stylesheet" href="../css/public_user.css">
</head>

<body>

    <div class="page-container">

        <header class="page-header">
            <h1>Animal Shelter Management System</h1>
            <h2>Public User Registration</h2>
        </header><nav class="main-nav"><a href="home.php">Public Home</a> <a href="login.php">Login</a></nav>

        <main class="registration-container">

            <form method="post" action=""
                  onsubmit="return myVal()"
                  novalidate>
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

                <fieldset class="form-section">

                    <legend>Personal Information</legend>

                    <div class="form-group">
                        <label for="full_name">Full Name:</label>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            onkeyup="nameCheck()" value="<?= e($d['full_name'] ?? '') ?>">

                        <p id="nameerror" class="error-message"><?= e($errors['nameerror'] ?? '') ?></p>
                    </div>


                    <div class="form-group">
                        <label for="email">Email:</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            onkeyup="emailCheck()" value="<?= e($d['email'] ?? '') ?>">

                        <p id="emailerror" class="error-message"><?= e($errors['emailerror'] ?? '') ?></p>
                    </div>


                    <div class="form-group">
                        <label for="password">Password:</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            onkeyup="passwordCheck()">

                        <p id="passworderror" class="error-message"><?= e($errors['passworderror'] ?? '') ?></p>
                    </div>


                    <div class="form-group">
                        <label for="confirm_password">
                            Confirm Password:
                        </label>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            onkeyup="confirmPasswordCheck()">

                        <p id="confirmerror" class="error-message"><?= e($errors['confirmerror'] ?? '') ?></p>
                    </div>


                    <div class="form-group">
                        <label for="phone">Phone Number:</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            onkeyup="phoneCheck()" value="<?= e($d['phone'] ?? '') ?>">

                        <p id="phoneerror" class="error-message"><?= e($errors['phoneerror'] ?? '') ?></p>
                    </div>


                    <div class="form-group">
                        <label for="address">Address:</label>

                        <textarea
                            id="address"
                            name="address"
                            rows="3"><?= e($d['address'] ?? '') ?></textarea><p class="error-message"><?= e($errors['addresserror'] ?? '') ?></p>
                    </div>

                </fieldset>


                <fieldset class="form-section">

                    <legend>Public User Information</legend>


                    <div class="form-group">
                        <label>User Type:</label>

                        <div class="option-group">

                            <label>
                                <input
                                    type="radio"
                                    name="user_type"
                                    value="Donor"
                                    onchange="userTypeCheck()" <?= ($d['user_type'] ?? '') === 'Donor' ? 'checked' : '' ?>>
                                Donor
                            </label>

                            <label>
                                <input
                                    type="radio"
                                    name="user_type"
                                    value="Adopter"
                                    onchange="userTypeCheck()" <?= ($d['user_type'] ?? '') === 'Adopter' ? 'checked' : '' ?>>
                                Adopter
                            </label>

                            <label>
                                <input
                                    type="radio"
                                    name="user_type"
                                    value="Both"
                                    onchange="userTypeCheck()" <?= ($d['user_type'] ?? '') === 'Both' ? 'checked' : '' ?>>
                                Both
                            </label>

                        </div>

                        <p id="usertypeerror" class="error-message"><?= e($errors['usertypeerror'] ?? '') ?></p>
                    </div>


                    <div class="form-group">
                        <label for="preferred_animal">
                            Preferred Animal Type:
                        </label>

                        <select
                            id="preferred_animal"
                            name="preferred_animal"
                            onchange="animalCheck()">

                            <option value="" <?= ($d['preferred_animal'] ?? '') === '' ? 'selected' : '' ?>>Select Animal Type</option>
                            <option value="Dog" <?= ($d['preferred_animal'] ?? '') === 'Dog' ? 'selected' : '' ?>>Dog</option>
                            <option value="Cat" <?= ($d['preferred_animal'] ?? '') === 'Cat' ? 'selected' : '' ?>>Cat</option>
                            <option value="Bird" <?= ($d['preferred_animal'] ?? '') === 'Bird' ? 'selected' : '' ?>>Bird</option>
                            <option value="Other" <?= ($d['preferred_animal'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>

                        </select>

                        <p id="animalerror" class="error-message"><?= e($errors['animalerror'] ?? '') ?></p>
                    </div>


                    <div class="form-group">
                        <label>Previous Pet Experience:</label>

                        <div class="option-group">

                            <label>
                                <input
                                    type="radio"
                                    name="pet_experience"
                                    value="Yes"
                                    onchange="experienceCheck()" <?= ($d['pet_experience'] ?? '') === 'Yes' ? 'checked' : '' ?>>
                                Yes
                            </label>

                            <label>
                                <input
                                    type="radio"
                                    name="pet_experience"
                                    value="No"
                                    onchange="experienceCheck()" <?= ($d['pet_experience'] ?? '') === 'No' ? 'checked' : '' ?>>
                                No
                            </label>

                        </div>

                        <p id="experienceerror" class="error-message"><?= e($errors['experienceerror'] ?? '') ?></p>
                    </div>


                    <div class="form-group">
                        <label for="housing_type">
                            Housing Type:
                        </label>

                        <select
                            id="housing_type"
                            name="housing_type"
                            onchange="housingCheck()">

                            <option value="" <?= ($d['housing_type'] ?? '') === '' ? 'selected' : '' ?>>Select Housing Type</option>
                            <option value="House" <?= ($d['housing_type'] ?? '') === 'House' ? 'selected' : '' ?>>House</option>
                            <option value="Apartment" <?= ($d['housing_type'] ?? '') === 'Apartment' ? 'selected' : '' ?>>Apartment</option>
                            <option value="Other" <?= ($d['housing_type'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>

                        </select>

                        <p id="housingerror" class="error-message"><?= e($errors['housingerror'] ?? '') ?></p>
                    </div>


                    <div class="form-group">
                        <label>Donation Interest:</label>

                        <div class="option-group">

                            <label>
                                <input
                                    type="checkbox"
                                    id="donation_interest"
                                    name="donation_interest" value="1" <?= ($d['donation_interest'] ?? '') === '1' ? 'checked' : '' ?>
                                    onchange="donationCheck()">

                                Interested in Donation
                            </label>

                        </div>

                        <p id="donationerror" class="error-message"><?= e($errors['donationerror'] ?? '') ?></p>
                    </div>

                </fieldset>


                <p class="error-message"><?= e($errors['general'] ?? '') ?></p>
<div class="form-buttons">

                    <input
                        type="submit" name="submit"
                        value="Register"
                        class="btn primary-btn">

                    <input
                        type="reset"
                        value="Reset"
                        class="btn secondary-btn">

                </div>

                <p id="successMessage"></p>

            </form>

        </main>

        <footer class="page-footer">
            <p>Animal Shelter Management System</p>
        </footer>

    </div>

    <script src="../js/public_user.js"></script>

</body>

</html>

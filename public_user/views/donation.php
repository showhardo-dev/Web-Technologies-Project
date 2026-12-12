<?php require_once __DIR__ . "/../controllers/donation_control.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Donation</title>
    <link rel="stylesheet" href="../css/public_user.css">
</head>

<body>

    <div class="page-container wide-page">

        <header class="page-header">
            <h1>Animal Shelter Management System</h1>
            <h2>Make a Donation</h2>
        </header>

        <nav class="main-nav"><a href="home.php">Home</a>
            <a href="available_animals.php">Available Animals</a>
            <a href="adoption_request.php">Adoption Request</a>
            <a href="donation.php" class="active">Donation</a>
        </nav>


        <section class="donation-hero">

            <h2>Make a Difference Today</h2>

            <p>
                Your donation can help provide food, medicine,
                shelter and daily care for animals in need.
            </p>

        </section>


        <main class="donation-layout">


            <aside class="donation-info">

                <h2>Why Donate?</h2>

                <div class="donation-info-card">
                    <h3>Food & Care</h3>
                    <p>
                        Help provide healthy food and daily care
                        for rescued animals.
                    </p>
                </div>

                <div class="donation-info-card">
                    <h3>Medical Support</h3>
                    <p>
                        Donations help cover medicines,
                        treatments and health checkups.
                    </p>
                </div>

                <div class="donation-info-card">
                    <h3>Shelter Support</h3>
                    <p>
                        Help us maintain a safe and comfortable
                        shelter for animals.
                    </p>
                </div>

            </aside>


            <section class="donation-form-container">

                <h2>Donation Form</h2><p>Lab demo: records a donation pledge only. No payment is processed.</p>

                <form method="post" action=""
                      onsubmit="return donationVal()"
                      novalidate>
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>">


                    <fieldset class="form-section">

                        <legend>Donor Information</legend>


                        <div class="form-group">

                            <label for="donor_name">
                                Full Name:
                            </label>

                            <input
                                type="text"
                                id="donor_name"
                                name="donor_name"
                                onkeyup="donorNameCheck()" value="<?= e($d['donor_name'] ?? '') ?>">

                            <p id="donornameerror"
                               class="error-message"><?= e($errors['donornameerror'] ?? '') ?></p>

                        </div>


                        <div class="form-group">

                            <label for="donor_email">
                                Email:
                            </label>

                            <input
                                type="email"
                                id="donor_email"
                                name="donor_email"
                                onkeyup="donorEmailCheck()" value="<?= e($d['donor_email'] ?? '') ?>">

                            <p id="donoremailerror"
                               class="error-message"><?= e($errors['donoremailerror'] ?? '') ?></p>

                        </div>


                        <div class="form-group">

                            <label for="donor_phone">
                                Phone Number:
                            </label>

                            <input
                                type="tel"
                                id="donor_phone"
                                name="donor_phone"
                                onkeyup="donorPhoneCheck()" value="<?= e($d['donor_phone'] ?? '') ?>">

                            <p id="donorphoneerror"
                               class="error-message"><?= e($errors['donorphoneerror'] ?? '') ?></p>

                        </div>

                    </fieldset>


                    <fieldset class="form-section">

                        <legend>Donation Information</legend>


                        <div class="form-group">

                            <label for="donation_type">
                                Donation Type:
                            </label>

                            <select
                                id="donation_type"
                                name="donation_type"
                                onchange="donationTypeCheck()">

                                <option value="" <?= ($d['donation_type'] ?? '') === '' ? 'selected' : '' ?>>
                                    Select Donation Type
                                </option>

                                <option value="Money" <?= ($d['donation_type'] ?? '') === 'Money' ? 'selected' : '' ?>>
                                    Money
                                </option>

                                <option value="Food" <?= ($d['donation_type'] ?? '') === 'Food' ? 'selected' : '' ?>>
                                    Food
                                </option>

                                <option value="Medicine" <?= ($d['donation_type'] ?? '') === 'Medicine' ? 'selected' : '' ?>>
                                    Medicine
                                </option>

                                <option value="Animal Supplies" <?= ($d['donation_type'] ?? '') === 'Animal Supplies' ? 'selected' : '' ?>>
                                    Animal Supplies
                                </option>

                            </select>

                            <p id="donationtypeerror"
                               class="error-message"><?= e($errors['donationtypeerror'] ?? '') ?></p>

                        </div>


                        <div class="form-group">

                            <label for="amount_quantity">
                                Amount / Quantity:
                            </label>

                            <input
                                type="text"
                                id="amount_quantity"
                                name="amount_quantity"
                                onkeyup="amountCheck()" value="<?= e($d['amount_quantity'] ?? '') ?>">

                            <p id="amounterror"
                               class="error-message"><?= e($errors['amounterror'] ?? '') ?></p>

                        </div>


                        <div class="form-group">

                            <label>Payment Method:</label>

                            <div class="option-group">

                                <label>
                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="Cash"
                                        onchange="paymentCheck()" <?= ($d['payment_method'] ?? '') === 'Cash' ? 'checked' : '' ?>>
                                    Cash
                                </label>

                                <label>
                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="bKash"
                                        onchange="paymentCheck()" <?= ($d['payment_method'] ?? '') === 'bKash' ? 'checked' : '' ?>>
                                    bKash
                                </label>

                                <label>
                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="Bank"
                                        onchange="paymentCheck()" <?= ($d['payment_method'] ?? '') === 'Bank' ? 'checked' : '' ?>>
                                    Bank
                                </label>

                            </div>

                            <p id="paymenterror"
                               class="error-message"><?= e($errors['paymenterror'] ?? '') ?></p>

                        </div>


                        <div class="form-group">

                            <label for="description">
                                Description:
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                onkeyup="descriptionCheck()"><?= e($d['description'] ?? '') ?></textarea>

                            <p id="descriptionerror"
                               class="error-message"><?= e($errors['descriptionerror'] ?? '') ?></p>

                        </div>

                    </fieldset>


                    <p class="error-message"><?= e($errors['general'] ?? '') ?></p>
<div class="form-buttons">

                        <input
                            type="submit" name="submit"
                            value="Submit Donation"
                            class="btn primary-btn">

                        <input
                            type="reset"
                            value="Reset"
                            class="btn secondary-btn">

                    </div>

                </form>

            </section>

        <section class="form-section"><h2>My Donation History</h2><?php foreach ($donations as $r): ?><div class="history-item"><strong><?= e($r['donation_type']) ?> — <?= e($r['amount_quantity']) ?></strong><p><?= e($r['payment_method']) ?> | <?= e($r['created_at']) ?> | Pledge recorded</p><p><?= e($r['description']) ?></p></div><?php endforeach; ?><?php if (!$donations): ?><p>No donations yet.</p><?php endif; ?></section>
</main>


        <footer class="page-footer">
            <p>Animal Shelter Management System</p>
        </footer>

    </div>


    <script src="../js/public_user.js"></script>

</body>

</html>

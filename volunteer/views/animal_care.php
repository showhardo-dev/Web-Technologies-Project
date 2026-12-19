<?php require_once __DIR__ . "/../controllers/care_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Animal Care Records</title>
    <link rel="stylesheet" href="../css/care.css">
    <link rel="stylesheet" href="../css/common.css">
</head>
<body>

    <h1 align="center">Animal Care Management</h1>
    <h3 align="center">Care Records and Behavior Logs</h3>

    <?php require __DIR__ . "/navbar.php"; ?>

    <form id="recordForm" method="POST" action="animal_care.php" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <input type="hidden" name="record_id" value="<?= e($editId) ?>">

       <center>
         <fieldset>
            <legend align="center">Animal Information</legend>
            <table>
                <tr>
                    <td><label for="animal_id">Animal ID:</label></td>
                    <td>
                        <input type="text" id="animal_id" name="animal_id" maxlength="10" placeholder="A001" value="<?= e($care["animal_id"]) ?>">
                        <span class="error-msg" id="animal_id_error"><?php showError("animal_id", $errors); ?></span>
                    </td>
                </tr>

                <!-- Name and type are filled from the shared animal table (AJAX) -->
                <tr>
                    <td><label for="animal_name">Animal Name:</label></td>
                    <td><input type="text" id="animal_name" value="<?= e($animal["animal_name"] ?? "") ?>" readonly></td>
                </tr>

                <tr>
                    <td><label for="animal_type">Animal Type:</label></td>
                    <td><input type="text" id="animal_type" value="<?= e($animal["animal_type"] ?? "") ?>" readonly></td>
                </tr>
            </table>
        </fieldset>
       </center>

        <br>

        <center>
            <fieldset>
            <legend align="center">Animal Care Record</legend>
            <table>
                <tr>
                    <td><label for="care_date">Care Date:</label></td>
                    <td>
                        <input type="date" id="care_date" name="care_date" value="<?= e($care["care_date"]) ?>">
                        <span class="error-msg" id="care_date_error"><?php showError("care_date", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="food_provided">Food Provided:</label></td>
                    <td>
                        <input type="text" id="food_provided" name="food_provided" maxlength="100" value="<?= e($care["food_provided"]) ?>">
                        <span class="error-msg" id="food_provided_error"><?php showError("food_provided", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="health_condition">Health Condition:</label></td>
                    <td>
                        <select id="health_condition" name="health_condition">
                            <?php foreach ($healthList as $option): ?>
                                <option <?= $care["health_condition"] === $option ? "selected" : "" ?>><?= e($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error-msg" id="health_condition_error"><?php showError("health_condition", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="care_notes">Care Notes:</label></td>
                    <td>
                        <textarea id="care_notes" name="care_notes"><?= e($care["care_notes"]) ?></textarea>
                        <span class="error-msg" id="care_notes_error"><?php showError("care_notes", $errors); ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>
        </center>

        <br>

        <center>
            <fieldset>
            <legend align="center">Temperament Log</legend>
            <table>
                <tr>
                    <td><label for="behavior">Animal Behavior:</label></td>
                    <td>
                        <select id="behavior" name="behavior">
                            <?php foreach ($behaviorList as $option): ?>
                                <option <?= $care["behavior"] === $option ? "selected" : "" ?>><?= e($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error-msg" id="behavior_error"><?php showError("behavior", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="behavior_details">Behavior Details:</label></td>
                    <td>
                        <textarea id="behavior_details" name="behavior_details" placeholder="Optional"><?= e($care["behavior_details"]) ?></textarea>
                        <span class="error-msg" id="behavior_details_error"><?php showError("behavior_details", $errors); ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        </center>
        <br>

        <center>
            <button type="submit"><?= $editId ? "Update Care Record" : "Save Care Record" ?></button>
            <?php if ($editId): ?><a href="animal_care.php">Cancel</a><?php endif; ?>
            <div id="form_message"><?php showMessage($errors); ?></div>
        </center>
    </form>

    <?php
    $listName = "care";
    $pageUrl = "animal_care.php";
    $idField = "care_id";
    $columns = ["animal_id" => "Animal ID", "animal_name" => "Animal Name", "animal_type" => "Animal Type",
                "care_date" => "Care Date", "food_provided" => "Food Provided", "health_condition" => "Health Condition",
                "care_notes" => "Care Notes", "behavior" => "Animal Behavior", "behavior_details" => "Behavior Details"];
    $filterLabel = "Health:";
    $filterList = $healthList;
    require __DIR__ . "/record_list.php";
    ?>

    <script src="../js/form_helper.js"></script>
    <script src="../js/animal_care.js"></script>
    <script src="../js/record_list.js"></script>
</body>
</html>

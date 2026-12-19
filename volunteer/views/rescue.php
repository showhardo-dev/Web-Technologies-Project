<?php require_once __DIR__ . "/../controllers/rescue_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rescue Operations</title>
    <link rel="stylesheet" href="../css/rescue.css">
    <link rel="stylesheet" href="../css/common.css">
</head>
<body>

    <h1 align="center">Rescue Dashboard</h1>
    <h3 align="center">Rescue Requests and Schedules</h3>

    <?php require __DIR__ . "/navbar.php"; ?>

    <form id="recordForm" method="POST" action="rescue.php" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <input type="hidden" name="record_id" value="<?= e($editId) ?>">

       <center>
         <fieldset>
            <legend align="center">Reporter Information</legend>
            <table>
                <tr>
                    <td><label for="reporter_name">Reporter Name:</label></td>
                    <td>
                        <input type="text" id="reporter_name" name="reporter_name" maxlength="100" value="<?= e($rescue["reporter_name"]) ?>">
                        <span class="error-msg" id="reporter_name_error"><?php showError("reporter_name", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="reporter_id">Reporter ID:</label></td>
                    <td>
                        <input type="text" id="reporter_id" name="reporter_id" maxlength="20" placeholder="Optional" value="<?= e($rescue["reporter_id"]) ?>">
                        <span class="error-msg" id="reporter_id_error"><?php showError("reporter_id", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="reporter_phone">Contact Number:</label></td>
                    <td>
                        <input type="tel" id="reporter_phone" name="reporter_phone" placeholder="017XXXXXXXX" value="<?= e($rescue["reporter_phone"]) ?>">
                        <span class="error-msg" id="reporter_phone_error"><?php showError("reporter_phone", $errors); ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>
       </center>

        <br>

        <center>
            <fieldset>
            <legend align="center">Rescue Details</legend>
            <table>
                <tr>
                    <td><label for="rescue_type">Rescue Type:</label></td>
                    <td>
                        <input type="text" id="rescue_type" name="rescue_type" maxlength="100" value="<?= e($rescue["rescue_type"]) ?>">
                        <span class="error-msg" id="rescue_type_error"><?php showError("rescue_type", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="location">Location:</label></td>
                    <td>
                        <input type="text" id="location" name="location" maxlength="200" value="<?= e($rescue["location"]) ?>">
                        <span class="error-msg" id="location_error"><?php showError("location", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="rescue_date">Rescue Date:</label></td>
                    <td>
                        <input type="date" id="rescue_date" name="rescue_date" value="<?= e($rescue["rescue_date"]) ?>">
                        <span class="error-msg" id="rescue_date_error"><?php showError("rescue_date", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="rescue_time">Rescue Time:</label></td>
                    <td>
                        <input type="time" id="rescue_time" name="rescue_time" value="<?= e($rescue["rescue_time"]) ?>">
                        <span class="error-msg" id="rescue_time_error"><?php showError("rescue_time", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="rescue_status">Rescue Status:</label></td>
                    <td>
                        <select id="rescue_status" name="rescue_status">
                            <?php foreach ($statusList as $option): ?>
                                <option <?= $rescue["rescue_status"] === $option ? "selected" : "" ?>><?= e($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error-msg" id="rescue_status_error"><?php showError("rescue_status", $errors); ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>
        </center>

        <br>

        <center>
            <button type="submit"><?= $editId ? "Update Rescue" : "Save Rescue" ?></button>
            <?php if ($editId): ?><a href="rescue.php">Cancel</a><?php endif; ?>
            <div id="form_message"><?php showMessage($errors); ?></div>
        </center>
    </form>

    <?php
    $listName = "rescues";
    $pageUrl = "rescue.php";
    $idField = "rescue_id";
    $columns = ["reporter_name" => "Reporter Name", "reporter_id" => "Reporter ID", "reporter_phone" => "Contact Number",
                "rescue_type" => "Rescue Type", "location" => "Location", "rescue_date" => "Rescue Date",
                "rescue_time" => "Rescue Time", "rescue_status" => "Rescue Status"];
    $filterLabel = "Status:";
    $filterList = $statusList;
    require __DIR__ . "/record_list.php";
    ?>

    <script src="../js/form_helper.js"></script>
    <script src="../js/rescue.js"></script>
    <script src="../js/record_list.js"></script>
</body>
</html>

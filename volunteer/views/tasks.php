<?php require_once __DIR__ . "/../controllers/task_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assigned Tasks</title>
    <link rel="stylesheet" href="../css/task.css">
    <link rel="stylesheet" href="../css/common.css">
</head>
<body>

    <h1 align="center">Volunteer Dashboard</h1>
    <h3 align="center">Assigned Tasks and Schedules</h3>

    <?php require __DIR__ . "/navbar.php"; ?>

    <form id="recordForm" method="POST" action="tasks.php" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <input type="hidden" name="record_id" value="<?= e($editId) ?>">

        <center>
            <fieldset>
            <legend align="center">Volunteer Information</legend>
            <table>
                <tr>
                    <td><label for="volunteer_name">Volunteer Name:</label></td>
                    <td><input type="text" id="volunteer_name" value="<?= e($_SESSION["volunteer_name"]) ?>" readonly></td>
                </tr>

                <tr>
                    <td><label for="volunteer_id">Volunteer ID:</label></td>
                    <td><input type="text" id="volunteer_id" value="<?= e(formatVolunteerId(volunteerId())) ?>" readonly></td>
                </tr>
            </table>
        </fieldset>
        </center>

        <br>

        <center>
            <fieldset>
            <legend align="center"><?= $editId ? "Edit Task" : "Assigned Task" ?></legend>
            <table>
                <tr>
                    <td><label for="task_name">Task Name:</label></td>
                    <td>
                        <input type="text" id="task_name" name="task_name" maxlength="100" value="<?= e($task["task_name"]) ?>">
                        <span class="error-msg" id="task_name_error"><?php showError("task_name", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="task_date">Task Date:</label></td>
                    <td>
                        <input type="date" id="task_date" name="task_date" value="<?= e($task["task_date"]) ?>" data-saved="<?= e($saved["task_date"] ?? "") ?>">
                        <span class="error-msg" id="task_date_error"><?php showError("task_date", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="task_time">Task Time:</label></td>
                    <td>
                        <input type="time" id="task_time" name="task_time" value="<?= e($task["task_time"]) ?>">
                        <span class="error-msg" id="task_time_error"><?php showError("task_time", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="task_status">Task Status:</label></td>
                    <td>
                        <select id="task_status" name="task_status">
                            <?php foreach ($statusList as $option): ?>
                                <option <?= $task["task_status"] === $option ? "selected" : "" ?>><?= e($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error-msg" id="task_status_error"><?php showError("task_status", $errors); ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>
        </center>

        <br>

        <center>
            <button type="submit"><?= $editId ? "Update Task" : "Save Task" ?></button>
            <?php if ($editId): ?><a href="tasks.php">Cancel</a><?php endif; ?>
            <div id="form_message"><?php showMessage($errors); ?></div>
        </center>
    </form>

    <?php
    $listName = "tasks";
    $pageUrl = "tasks.php";
    $idField = "task_id";
    $columns = ["task_name" => "Task Name", "task_date" => "Task Date", "task_time" => "Task Time", "task_status" => "Task Status"];
    $filterLabel = "Status:";
    $filterList = $statusList;
    require __DIR__ . "/record_list.php";
    ?>

    <script src="../js/form_helper.js"></script>
    <script src="../js/tasks.js"></script>
    <script src="../js/record_list.js"></script>
</body>
</html>

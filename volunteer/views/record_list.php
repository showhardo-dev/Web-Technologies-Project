<?php
/*
 Search form and record table shared by the Tasks, Rescue and Animal Care pages.
 The page sets these variables before including this file:
   $listName     name sent to record_search.php (tasks, rescues or care)
   $pageUrl      the page itself, used for Edit and Delete
   $idField      primary key of the records
   $columns      field name => column heading
   $filterLabel  label of the dropdown, and $filterList its options
*/
?>
<fieldset>
    <legend align="center">Saved Records</legend>

    <form id="searchForm" class="search-form" method="GET" action="<?= e($pageUrl) ?>">
        <input type="hidden" name="list" value="<?= e($listName) ?>">
        <label for="search">Search:</label>
        <input type="text" id="search" name="search" value="<?= e(get("search")) ?>">

        <label for="filter"><?= e($filterLabel) ?></label>
        <select id="filter" name="filter">
            <option value="">All</option>
            <?php foreach ($filterList as $option): ?>
                <option <?= get("filter") === $option ? "selected" : "" ?>><?= e($option) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Search</button>
    </form>

    <p id="searchStatus" align="center"><?= count($records) ?> record(s) found</p>

    <div class="table-box">
        <table id="recordTable" class="record-table" data-page="<?= e($pageUrl) ?>" data-id="<?= e($idField) ?>">
            <thead>
                <tr>
                    <?php foreach ($columns as $field => $heading): ?>
                        <th data-field="<?= e($field) ?>"><?= e($heading) ?></th>
                    <?php endforeach; ?>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <?php foreach ($columns as $field => $heading): ?>
                            <td><?= e($record[$field]) ?></td>
                        <?php endforeach; ?>
                        <td>
                            <a href="<?= e($pageUrl) ?>?edit=<?= e($record[$idField]) ?>">Edit</a>
                            <form class="delete-form" method="POST" action="<?= e($pageUrl) ?>">
                                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                                <input type="hidden" name="operation" value="delete">
                                <input type="hidden" name="record_id" value="<?= e($record[$idField]) ?>">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</fieldset>

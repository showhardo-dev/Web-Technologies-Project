// Tasks form - validation. Returns true only if there are no errors.
function validateForm() {
    let valid = true;

    if (!checkRequired("task_name", "Task name")) {
        valid = false;
    }

    // An old task can still be edited if its date is not changed
    const taskDate = document.getElementById("task_date");
    if (!checkRequired("task_date", "Task date")) {
        valid = false;
    } else if (taskDate.value < today && taskDate.value !== taskDate.dataset.saved) {
        setError("task_date", "Task date cannot be in the past");
        valid = false;
    }

    if (!checkRequired("task_time", "Task time")) {
        valid = false;
    }

    return valid;
}

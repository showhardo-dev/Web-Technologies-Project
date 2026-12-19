// -------- ANIMAL RECORDS --------
function loadAnimals() {
    const tbody = document.getElementById('animal-tbody');
    if (!tbody) return;
    fetch('api/admin_api.php?action=list_animals')
        .then(r => r.json())
        .then(res => {
            tbody.innerHTML = '';
            res.data.forEach(a => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${a.animalid}</td>
                    <td>${a.animalname}</td>
                    <td>${a.species}</td>
                    <td>${a.breed}</td>
                    <td>${a.gender}</td>
                    <td>${a.age}</td>
                    <td>${a.rescue_date}</td>
                    <td>${a.health}</td>
                    <td>
                        <button type="button" class="action-btn edit-btn" onclick='editAnimal(${JSON.stringify(a)})'>Edit</button>
                        <button type="button" class="action-btn delete-btn" onclick="deleteAnimal('${a.animalid}')">Delete</button>
                    </td>`;
                tbody.appendChild(tr);
            });
        });
}

function editAnimal(a) {
    document.getElementById('edit_id').value = a.animalid;
    document.getElementById('animalid').value = a.animalid;
    document.getElementById('animalname').value = a.animalname;
    document.getElementById('species').value = a.species;
    document.getElementById('breed').value = a.breed;
    document.getElementById('age').value = a.age;
    document.getElementById('rescue-date').value = a.rescue_date;
    document.getElementById('health').value = a.health;
    document.getElementById('adoption').value = a.adoption;
    document.getElementById('description').value = a.description;
    document.querySelectorAll('input[name="gender"]').forEach(r => r.checked = (r.value === a.gender));
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function deleteAnimal(id) {
    if (!confirm('Delete animal record ' + id + '?')) return;
    const body = new URLSearchParams({ action: 'delete_animal', id });
    fetch('api/admin_api.php', { method: 'POST', body })
        .then(r => r.json())
        .then(res => { if (res.ok) loadAnimals(); });
}

// -------- MANAGE USERS --------
function loadUsers() {
    const tbody = document.getElementById('user-tbody');
    if (!tbody) return;
    fetch('api/admin_api.php?action=list_users')
        .then(r => r.json())
        .then(res => {
            tbody.innerHTML = '';
            res.data.forEach(u => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${u.userid}</td>
                    <td>${u.fullname}</td>
                    <td>${u.email}</td>
                    <td>${u.usertype}</td>
                    <td>${u.phone}</td>
                    <td>${u.status}</td>
                    <td>
                        <button type="button" class="action-btn edit-btn" onclick='editUser(${JSON.stringify(u)})'>Edit</button>
                        <button type="button" class="action-btn delete-btn" onclick="deleteUser('${u.userid}')">Delete</button>
                    </td>`;
                tbody.appendChild(tr);
            });
        });
}

function editUser(u) {
    document.getElementById('edit_id').value = u.userid;
    document.getElementById('fullname').value = u.fullname;
    document.getElementById('usertype').value = u.usertype;
    document.getElementById('email').value = u.email;
    document.getElementById('phone').value = u.phone;
    document.getElementById('status').value = u.status;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function deleteUser(id) {
    if (!confirm('Delete user ' + id + '?')) return;
    const body = new URLSearchParams({ action: 'delete_user', id });
    fetch('api/admin_api.php', { method: 'POST', body })
        .then(r => r.json())
        .then(res => { if (res.ok) loadUsers(); });
}

// -------- VIEW REPORTS --------
function loadReports() {
    const tbody = document.getElementById('report-tbody');
    if (!tbody) return;
    fetch('api/admin_api.php?action=list_reports')
        .then(r => r.json())
        .then(res => {
            tbody.innerHTML = '';
            res.data.forEach(rp => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${rp.report_id}</td>
                    <td>${rp.report_type}</td>
                    <td>${rp.total_count}</td>
                    <td>${rp.generated_on}</td>
                    <td>
                        <button type="button" class="action-btn delete-btn" onclick="deleteReport('${rp.report_id}')">Delete</button>
                    </td>`;
                tbody.appendChild(tr);
            });
        });
}

function deleteReport(id) {
    if (!confirm('Delete report ' + id + '?')) return;
    const body = new URLSearchParams({ action: 'delete_report', id });
    fetch('api/admin_api.php', { method: 'POST', body })
        .then(r => r.json())
        .then(res => { if (res.ok) loadReports(); });
}

document.addEventListener('DOMContentLoaded', () => {
    loadAnimals();
    loadUsers();
    loadReports();
});
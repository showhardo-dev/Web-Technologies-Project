'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('record-form');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const animalBody = document.getElementById('animal-tbody');
    const userBody = document.getElementById('user-tbody');
    const reportBody = document.getElementById('report-tbody');
    const search = document.getElementById('record-search');
    const body = animalBody || userBody || reportBody;
    const kind = animalBody ? 'animal' : userBody ? 'user' : 'report';
    const fields = kind === 'animal'
        ? ['animalid','animalname','species','breed','gender','age','adoption','health']
        : kind === 'user'
            ? ['userid','fullname','email','usertype','phone']
            : ['report_id','report_type','filter','total_count','generated_on'];

    async function api(action, options = {}, query = '') {
        const response = await fetch('Api/admin_api.php?action=' + encodeURIComponent(action) + '&q=' + encodeURIComponent(query), {cache:'no-store', ...options});
        const result = await response.json();
        if (response.status === 401) {
            window.location.href = 'login.php';
            throw new Error('Please log in again.');
        }
        if (!response.ok || !result.ok) throw new Error(result.message || 'Request failed.');
        return result;
    }
    function setField(name, value) {
        if (!form) return;
        const field = form.elements.namedItem(name);
        if (!field) return;
        field.value = value ?? '';
    }
    function clearForm() {
        if (!form) return;
        form.reset();
        form.querySelectorAll('.error-msg').forEach(el => el.textContent = '');
        if (kind === 'report') {
            setField('report_type', 'Animal Report');
            setField('start_date', '');
            setField('end_date', '');
            updateReportFields('All');
        } else {
            for (const el of form.querySelectorAll('input:not([type=hidden]):not([type=submit]):not([type=button]):not([type=radio]), select, textarea')) {
                el.value = el.name === 'adoption' ? 'Available' : '';
            }
            form.querySelectorAll('input[type=radio]').forEach(el => el.checked = false);
            setField('edit_id','');
            if (animalBody) form.elements.animalid.readOnly = false;
        }
    }
    document.getElementById('clear-form')?.addEventListener('click', clearForm);
    function edit(row) {
        clearForm();
        if (animalBody) {
            for (const key of ['animalid','animalname','species','breed','age','gender','health','temperament','adoption','image_url']) setField(key,row[key]);
            setField('edit_id',row.animalid);
            form.elements.animalid.readOnly = true;
        } else if (userBody) {
            for (const key of ['fullname','usertype','email','phone']) setField(key,row[key]);
            setField('edit_id',row.userid);
            setField('password','');
        }
        form.scrollIntoView({behavior:'smooth',block:'center'});
    }
    function actionButton(text, css, handler) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'action-btn ' + css;
        btn.textContent = text;
        btn.addEventListener('click',handler);
        return btn;
    }
    function renderMessage(message) {
        body.replaceChildren();
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = fields.length + 1;
        td.textContent = message;
        tr.append(td); body.append(tr);
    }
    let requestNumber = 0;
    async function load() {
        if (!body) return;
        const request = ++requestNumber;
        try {
            const data = await api('list_' + (kind === 'report' ? 'reports' : kind + 's'),{}, search?.value.trim() || '');
            if (request !== requestNumber) return;
            body.replaceChildren();
            if (!data.data.length) {
                renderMessage('No records found.');
                return;
            }
            data.data.forEach(row => {
                const tr = document.createElement('tr');
                fields.forEach(key => {
                    const td = document.createElement('td');
                    td.textContent = row[key] ?? '';
                    tr.append(td);
                });
                const actions = document.createElement('td');
                if (kind !== 'report') actions.append(actionButton('Edit','edit-btn',()=>edit(row)));
                actions.append(actionButton('Delete','delete-btn',async () => {
                    if (!window.confirm('Delete this record?')) return;
                    const id = kind === 'animal' ? row.animalid : kind === 'user' ? row.userid : row.report_id;
                    try {
                        await api('delete_' + kind, {method:'POST', body:new URLSearchParams({id,csrf})});
                        if (form?.elements.edit_id?.value === String(id)) clearForm();
                        load();
                    } catch (error) { window.alert(error.message); }
                }));
                tr.append(actions); body.append(tr);
            });
        } catch (error) {
            if (request === requestNumber) renderMessage(error.message);
        }
    }
    let timer;
    search?.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(load,250);
    });
    const reportType = document.getElementById('report-type');
    function updateReportFields(preferredStatus) {
        if (!reportType) return;
        const statuses = {
            'Animal Report':['All','Available','Adopted','Not Available'],
            'Health Report':['All','Healthy','Needs Care','Under Treatment'],
            'User Report':['All','Donor','Adopter','Both'],
            'Adoption Report':['All','Pending','Approved','Rejected'],
            'Donation Report':['All']
        };
        const status = form.elements.status;
        const desired = preferredStatus ?? status.value;
        status.replaceChildren();
        for (const value of statuses[reportType.value] || ['All']) {
            const option = document.createElement('option');
            option.value = value; option.textContent = value;
            status.append(option);
        }
        status.value = [...status.options].some(o=>o.value===desired) ? desired : 'All';
        const dated = ['Adoption Report','Donation Report'].includes(reportType.value);
        for (const key of ['start_date','end_date']) {
            const field = form.elements[key];
            field.disabled = !dated;
            if (!dated) field.value = '';
        }
    }
    if (reportType) {
        updateReportFields();
        reportType.addEventListener('change',()=>updateReportFields('All'));
    }

    // Client-side checks complement server-side validation.
    form?.addEventListener('submit', event => {
        const errors = {};
        const val = key => String(form.elements.namedItem(key)?.value || '').trim();
        if (kind === 'animal') {
            if (!/^A[0-9]{3}$/.test(val('animalid'))) errors.animalid = 'Use A followed by three digits.';
            if (!/^[A-Za-z ]{1,100}$/.test(val('animalname'))) errors.animalname = 'Enter a name (letters and spaces).';
            if (!val('species')) errors.species = 'Choose a species.';
            if (!val('breed') || val('breed').length > 100) errors.breed = 'Enter a breed.';
            if (!/^[0-9]+(?:[.][0-9]+)?(?:\s+(?:days?|weeks?|months?|years?))?$/i.test(val('age'))) errors.age = 'Enter age, e.g. 3 Years.';
            if (!val('gender')) errors.gender = 'Choose a gender.';
            if (!val('health') || val('health').length > 40) errors.health = 'Enter a health status.';
            if (!val('temperament') || val('temperament').length > 50) errors.temperament = 'Enter temperament (maximum 50 characters).';
            if (val('image_url')) {
                try {
                    const url = new URL(val('image_url'));
                    if (!['http:','https:'].includes(url.protocol) || val('image_url').length > 500) throw new Error();
                } catch { errors.image_url = 'Enter a valid HTTP or HTTPS image URL.'; }
            }
        } else if (kind === 'user') {
            if (!/^[A-Za-z ]{5,100}$/.test(val('fullname'))) errors.fullname = 'Enter 5 to 100 letters and spaces.';
            if (!val('usertype')) errors.usertype = 'Choose a user type.';
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val('email'))) errors.email = 'Enter a valid email.';
            if (!/^01[3-9][0-9]{8}$/.test(val('phone'))) errors.phone = 'Enter a valid Bangladesh phone number.';
            const password = form.elements.password.value;
            if ((!val('edit_id') || password) && (password.length < 6 || password.length > 72 || !/[0-9]/.test(password))) errors.password = 'Use 6 to 72 characters with a number.';
        } else if (val('start_date') && val('end_date') && val('start_date') > val('end_date')) {
            errors.end_date = 'End date cannot be before start date.';
        }
        form.querySelectorAll('.error-msg').forEach(el=>el.textContent='');
        for (const [key,message] of Object.entries(errors)) {
            const input = form.querySelector('[name="' + key + '"]');
            const errorElement = input?.closest('.form-group')?.querySelector('.error-msg');
            if (errorElement) errorElement.textContent = message;
        }
        if (Object.keys(errors).length) event.preventDefault();
    });
    load();
});

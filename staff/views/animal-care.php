<?php
require_once __DIR__ . '/../controllers/helpers.php';

requireStaff();
renderHeader('Animal Care Management', 'Animal Shelter Management System', staffNav(), 'animal-care');
?>
        <div id="message" class="result-box"></div>

        <div class="panel">
            <h2 id="formTitle">Animal Care Record</h2>
            <p class="inline-note">Select an animal and enter its care details.</p>

            <form id="careForm" novalidate>
                <input type="hidden" id="recordId" value="">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="animalId">Animal</label>
                        <select id="animalId">
                            <option value="">-- Select Animal --</option>
                        </select>
                        <div class="error" id="err-animalId"></div>
                    </div>

                    <div class="form-group">
                        <label for="careStatus">Care Status</label>
                        <select id="careStatus">
                            <option value="Needs Care">Needs Care</option>
                            <option value="Under Care">Under Care</option>
                            <option value="Stable">Stable</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="careDate">Care Date</label>
                        <input type="date" id="careDate">
                        <div class="error" id="err-careDate"></div>
                    </div>

                    <div class="form-group full-width">
                        <label for="careNotes">Care Notes</label>
                        <textarea id="careNotes" rows="4"></textarea>
                        <div class="error" id="err-careNotes"></div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn" id="saveButton">Submit Record</button>
                    <button type="button" class="btn btn-secondary" id="cancelButton">Clear</button>
                </div>
            </form>
        </div>

        <div class="panel">
            <div class="toolbar">
                <select id="filterAnimal">
                    <option value="">All animals</option>
                </select>
                <select id="filterStatus">
                    <option value="">All care statuses</option>
                    <option value="Needs Care">Needs Care</option>
                    <option value="Under Care">Under Care</option>
                    <option value="Stable">Stable</option>
                </select>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Animal</th>
                            <th>Care Status</th>
                            <th>Date</th>
                            <th>Notes</th>
                            <th>Staff</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="careTableBody"></tbody>
                </table>
            </div>
        </div>
<?php
renderFooter(['../js/ajax.js', '../js/animal-care.js']);

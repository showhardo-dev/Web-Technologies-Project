<?php
require_once __DIR__ . '/../controllers/helpers.php';

requireStaff();
renderHeader('Animal Records', 'Animal Shelter Management System', staffNav(), 'animals');
?>
        <div id="message" class="result-box"></div>

        <div class="panel">
            <h2 id="formTitle">Add New Animal</h2>
            <p class="inline-note">Animals added here are visible to adopters and all other portals.</p>

            <form id="animalForm" novalidate>
                <input type="hidden" id="animalId" value="">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="animalName">Animal Name</label>
                        <input type="text" id="animalName" placeholder="Only letters">
                        <div class="error" id="err-animalName"></div>
                    </div>

                    <div class="form-group">
                        <label for="animalType">Animal Type</label>
                        <select id="animalType">
                            <option value="Dog">Dog</option>
                            <option value="Cat">Cat</option>
                            <option value="Bird">Bird</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="breed">Breed</label>
                        <input type="text" id="breed" placeholder="e.g. Labrador">
                        <div class="error" id="err-breed"></div>
                    </div>

                    <div class="form-group">
                        <label for="ageValue">Age</label>
                        <input type="text" id="ageValue" placeholder="0 to 30">
                        <div class="error" id="err-ageValue"></div>
                    </div>

                    <div class="form-group">
                        <label for="ageUnit">Age Unit</label>
                        <select id="ageUnit">
                            <option value="Years">Years</option>
                            <option value="Months">Months</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="health">Health</label>
                        <select id="health">
                            <option value="Healthy">Healthy</option>
                            <option value="Under Treatment">Under Treatment</option>
                            <option value="Injured">Injured</option>
                            <option value="Recovering">Recovering</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="temperament">Temperament</label>
                        <select id="temperament">
                            <option value="Friendly">Friendly</option>
                            <option value="Calm">Calm</option>
                            <option value="Playful">Playful</option>
                            <option value="Gentle">Gentle</option>
                            <option value="Social">Social</option>
                            <option value="Quiet">Quiet</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status">
                            <option value="Available">Available</option>
                            <option value="Pending">Pending</option>
                            <option value="Adopted">Adopted</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="imageUrl">Image URL (optional)</label>
                        <input type="text" id="imageUrl" placeholder="https://...">
                        <div class="error" id="err-imageUrl"></div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn" id="saveButton">Add Animal</button>
                    <button type="button" class="btn btn-secondary" id="cancelButton">Clear</button>
                </div>
            </form>
        </div>

        <div class="panel">
            <div class="toolbar">
                <input type="text" id="keyword" placeholder="Search by ID, name or breed">
                <select id="filterType">
                    <option value="">All types</option>
                    <option value="Dog">Dog</option>
                    <option value="Cat">Cat</option>
                    <option value="Bird">Bird</option>
                    <option value="Other">Other</option>
                </select>
                <select id="filterStatus">
                    <option value="">All statuses</option>
                    <option value="Available">Available</option>
                    <option value="Pending">Pending</option>
                    <option value="Adopted">Adopted</option>
                </select>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Breed</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Health</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="animalTableBody"></tbody>
                </table>
            </div>
        </div>
<?php
renderFooter(['../js/ajax.js', '../js/animals.js']);

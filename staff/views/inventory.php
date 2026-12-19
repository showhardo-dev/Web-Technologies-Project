<?php
require_once __DIR__ . '/../controllers/helpers.php';

requireStaff();
renderHeader('Shelter Inventory Management', 'Animal Shelter Management System', staffNav(), 'inventory');
?>
        <div id="message" class="result-box"></div>

        <div class="panel">
            <h2 id="formTitle">Inventory Item Details</h2>
            <p class="inline-note">Enter the details of shelter supplies. Items with quantity below 10 are marked as low stock.</p>

            <form id="itemForm" novalidate>
                <input type="hidden" id="itemId" value="">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="itemName">Item Name</label>
                        <input type="text" id="itemName">
                        <div class="error" id="err-itemName"></div>
                    </div>

                    <div class="form-group">
                        <label for="itemCategory">Item Category</label>
                        <select id="itemCategory">
                            <option value="Animal Food">Animal Food</option>
                            <option value="Medicine">Medicine</option>
                            <option value="Cleaning Supplies">Cleaning Supplies</option>
                            <option value="Bedding">Bedding</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="text" id="quantity" placeholder="0 or more">
                        <div class="error" id="err-quantity"></div>
                    </div>

                    <div class="form-group">
                        <label for="storageLocation">Storage Location</label>
                        <input type="text" id="storageLocation">
                        <div class="error" id="err-storageLocation"></div>
                    </div>

                    <div class="form-group full-width">
                        <label for="notes">Additional Notes</label>
                        <textarea id="notes" rows="3"></textarea>
                        <div class="error" id="err-notes"></div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn" id="saveButton">Submit Item</button>
                    <button type="button" class="btn btn-secondary" id="cancelButton">Clear</button>
                </div>
            </form>
        </div>

        <div class="panel">
            <div class="toolbar">
                <input type="text" id="keyword" placeholder="Search by item name or location">
                <select id="filterCategory">
                    <option value="">All categories</option>
                    <option value="Animal Food">Animal Food</option>
                    <option value="Medicine">Medicine</option>
                    <option value="Cleaning Supplies">Cleaning Supplies</option>
                    <option value="Bedding">Bedding</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Location</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="itemTableBody"></tbody>
                </table>
            </div>
        </div>
<?php
renderFooter(['../js/ajax.js', '../js/inventory.js']);

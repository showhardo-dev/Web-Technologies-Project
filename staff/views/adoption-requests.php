<?php
require_once __DIR__ . '/../controllers/helpers.php';

requireStaff();
renderHeader('Adoption Request Management', 'Animal Shelter Management System', staffNav(), 'adoption-requests');
?>
        <div id="message" class="result-box"></div>

        <div class="panel">
            <h2>Review Adoption Requests</h2>
            <p class="inline-note">Approving a request marks the animal as Adopted and rejects other pending requests for it.</p>

            <div class="toolbar">
                <input type="text" id="keyword" placeholder="Search by adopter, animal name or animal ID">
                <select id="filterStatus">
                    <option value="">All requests</option>
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Rejected">Rejected</option>
                </select>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Request ID</th>
                            <th>Adopter</th>
                            <th>Contact</th>
                            <th>Animal</th>
                            <th>Housing</th>
                            <th>Reason</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="requestTableBody"></tbody>
                </table>
            </div>
        </div>
<?php
renderFooter(['../js/ajax.js', '../js/adoption-requests.js']);

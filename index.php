<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TCGC Clinic Record Management System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; background: #f5f0fa; min-height: 100vh; }
        .login-container { display: flex; min-height: 100vh; }
        .login-left { flex: 1; background: linear-gradient(135deg, #4a0080, #7b2fbe); display: flex; align-items: center; justify-content: center; color: white; padding: 2rem; }
        .system-description { max-width: 500px; text-align: center; }
        .system-description h1 { font-size: 2.5rem; margin-bottom: 1rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        .system-description p { font-size: 1.2rem; line-height: 1.6; margin-bottom: 1rem; }
        .login-right { flex: 1; display: flex; align-items: center; justify-content: center; background: #ffffff; }
        .login-form { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(74,0,128,0.12); width: 400px; border: 2px solid #d8b4fe; }
        .login-form h2 { text-align: center; color: #4a0080; margin-bottom: 2rem; font-size: 1.8rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; color: #5b21b6; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.8rem; border: 2px solid #d8b4fe; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #7b2fbe; }
        .login-btn { width: 100%; padding: 1rem; background: linear-gradient(135deg, #4a0080, #7b2fbe); color: white; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: transform 0.3s; }
        .login-btn:hover { transform: translateY(-2px); }
        .dashboard { display: none; min-height: 100vh; }
        .dashboard.active { display: flex; }
        .sidebar { width: 250px; background: linear-gradient(180deg, #4a0080, #2d004d); color: white; padding: 1rem; box-shadow: 2px 0 10px rgba(74,0,128,0.2); }
        .sidebar h3 { text-align: center; margin-bottom: 2rem; font-size: 1.3rem; border-bottom: 2px solid rgba(255,255,255,0.2); padding-bottom: 1rem; }
        .menu-item { padding: 1rem; margin-bottom: 0.5rem; border-radius: 8px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 10px; }
        .menu-item:hover { background: rgba(255,255,255,0.15); transform: translateX(5px); }
        .menu-item.active { background: rgba(255,255,255,0.25); }
        .main-content { flex: 1; padding: 2rem; background: #faf5ff; overflow-y: auto; }
        .header { background: linear-gradient(135deg, #4a0080, #7b2fbe); color: white; padding: 1rem 2rem; border-radius: 10px; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; }
        .search-bar { display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .search-bar input { flex: 1; min-width: 200px; padding: 0.8rem; border: 2px solid #d8b4fe; border-radius: 8px; font-size: 1rem; }
        .search-bar select { padding: 0.8rem; border: 2px solid #d8b4fe; border-radius: 8px; background: white; }
        .btn { padding: 0.8rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: all 0.3s; }
        .btn-primary { background: linear-gradient(135deg, #4a0080, #7b2fbe); color: white; }
        .btn-secondary { background: linear-gradient(135deg, #7b2fbe, #a855f7); color: white; }
        .btn-info { background: linear-gradient(135deg, #6d28d9, #4a0080); color: white; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(74,0,128,0.25); }
        .table-container { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(74,0,128,0.08); margin-bottom: 2rem; }
        table { width: 100%; border-collapse: collapse; }
        th { background: linear-gradient(135deg, #4a0080, #6d28d9); color: white; padding: 1rem; text-align: left; }
        td { padding: 1rem; border-bottom: 1px solid #f3e8ff; }
        tr:hover { background: #faf5ff; }
        .name-cell { color: #7b2fbe; font-weight: bold; cursor: pointer; text-decoration: underline; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(74,0,128,0.5); z-index: 1000; }
        .modal.active { display: flex; align-items: center; justify-content: center; }
        .modal-content { background: white; padding: 2rem; border-radius: 15px; max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto; position: relative; }
        .modal-header { background: linear-gradient(135deg, #4a0080, #7b2fbe); color: white; padding: 1rem; margin: -2rem -2rem 1rem -2rem; border-radius: 15px 15px 0 0; display: flex; justify-content: space-between; align-items: center; }
        .close-btn { background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; padding: 0.5rem; border-radius: 50%; width: 40px; height: 40px; }
        .close-btn:hover { background: rgba(255,255,255,0.2); }
        .form-row { display: flex; gap: 1rem; margin-bottom: 1rem; }
        .form-row .form-group { flex: 1; }
        .notification { position: fixed; top: 20px; right: 20px; padding: 1rem 2rem; background: linear-gradient(135deg, #4a0080, #7b2fbe); color: white; border-radius: 8px; box-shadow: 0 5px 15px rgba(74,0,128,0.3); transform: translateX(400px); transition: transform 0.3s; z-index: 1001; }
        .notification.show { transform: translateX(0); }
        .notification.error { background: linear-gradient(135deg, #7c3aed, #4a0080); }
        .settings-section { background: white; padding: 2rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 5px 15px rgba(74,0,128,0.08); }
        .settings-section h3 { color: #4a0080; margin-bottom: 1rem; border-bottom: 2px solid #d8b4fe; padding-bottom: 0.5rem; }
        .hidden { display: none; }
        .page-section { display: none; }
        .page-section.active { display: block; }
        .institute-tabs { display: flex; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap; }
        .institute-tab { padding: 0.8rem 1.5rem; border: 2px solid #d8b4fe; background: white; color: #7b2fbe; border-radius: 8px; cursor: pointer; transition: all 0.3s; }
        .institute-tab.active { background: linear-gradient(135deg, #4a0080, #7b2fbe); color: white; border-color: #4a0080; }
        .institute-tab:hover { transform: translateY(-2px); }
        .stats-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(74,0,128,0.08); text-align: center; border-left: 5px solid #7b2fbe; }
        .stat-card h3 { color: #9333ea; font-size: 0.9rem; margin-bottom: 0.5rem; }
        .stat-card .stat-value { color: #4a0080; font-size: 2rem; font-weight: bold; }
        .timeline { position: relative; padding-left: 30px; margin-top: 1rem; }
        .timeline::before { content: ''; position: absolute; left: 10px; top: 0; bottom: 0; width: 2px; background: #d8b4fe; }
        .timeline-item { position: relative; margin-bottom: 1.5rem; padding: 1rem; background: #faf5ff; border-radius: 8px; }
        .timeline-item::before { content: ''; position: absolute; left: -25px; top: 1rem; width: 12px; height: 12px; border-radius: 50%; background: #7b2fbe; border: 3px solid white; }
        .timeline-date { color: #7b2fbe; font-weight: bold; margin-bottom: 0.5rem; }
        .report-filters { background: white; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 5px 15px rgba(74,0,128,0.08); }
        .report-actions { display: flex; gap: 1rem; margin-top: 1rem; flex-wrap: wrap; }
        .chart-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem; }
        .chart-container-full { background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(74,0,128,0.08); margin-bottom: 2rem; }
        .loading { text-align: center; padding: 2rem; color: #9333ea; }
        @media (max-width: 768px) {
            .login-container { flex-direction: column; }
            .dashboard { flex-direction: column; }
            .sidebar { width: 100%; order: 2; }
            .main-content { order: 1; }
            .form-row { flex-direction: column; }
            .institute-tabs { flex-direction: column; }
            .stats-container { grid-template-columns: 1fr; }
            .chart-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- LOGIN PAGE -->
    <div id="loginPage" class="login-container">
        <div class="login-left">
            <div class="system-description">
                <h1>TCGC Clinic</h1>
                <h2>Record Management System</h2>
                <p>A comprehensive healthcare management solution designed to streamline patient records, medical history tracking, and institutional healthcare management.</p>
                <p>Features include:</p>
                <ul style="text-align: left; margin: 1rem 0;">
                    <li>Patient Management System</li>
                    <li>Faculty &amp; Staff Records</li>
                    <li>Complete Visit History Tracking</li>
                    <li>Comprehensive Reports &amp; Analytics</li>
                    <li>Export &amp; Print Capabilities</li>
                </ul>
            </div>
        </div>
        <div class="login-right">
            <form class="login-form" id="loginForm">
                <h2>Login</h2>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" value="" required>
                </div>
                <button type="submit" class="login-btn">Login</button>
            </form>
        </div>
    </div>

    <!-- DASHBOARD -->
    <div id="dashboard" class="dashboard">
        <div class="sidebar">
            <h3>TCGC Clinic System</h3>
            <div class="menu-item active" data-page="patient-management"><span>&#128101;</span> Patient Management</div>
            <div class="menu-item" data-page="medical-records"><span>&#128203;</span> Medical Records</div>
            <div class="menu-item" data-page="analytics"><span>&#128200;</span> Analytics</div>
            <div class="menu-item" data-page="reports"><span>&#128202;</span> Reports</div>
            <div class="menu-item" data-page="settings"><span>&#9881;</span> Settings</div>
            <div class="menu-item" onclick="logout()"><span>&#128682;</span> Logout</div>
        </div>

        <div class="main-content">
            <div class="header">
                <h1 id="pageTitle">Patient Management</h1>
                <span id="currentUser">Loading...</span>
            </div>

            <!-- PATIENT MANAGEMENT -->
            <div id="patient-management" class="page-section active">
                <div class="stats-container">
                    <div class="stat-card"><h3>Total Patients</h3><div class="stat-value" id="totalPatients">0</div></div>
                    <div class="stat-card"><h3>Students</h3><div class="stat-value" id="totalStudents">0</div></div>
                    <div class="stat-card"><h3>Faculty</h3><div class="stat-value" id="totalFaculty">0</div></div>
                    <div class="stat-card"><h3>Staff</h3><div class="stat-value" id="totalStaff">0</div></div>
                </div>
                <div class="search-bar">
                    <input type="text" id="patientSearch" placeholder="Search patients...">
                    <select id="categoryFilter">
                        <option value="all">All Categories</option>
                        <option value="student">Students</option>
                        <option value="faculty">Faculty</option>
                        <option value="staff">Staff</option>
                    </select>
                    <button class="btn btn-primary" onclick="addNewPatient()">Add New Patient</button>
                </div>
                <div class="table-container">
                    <table id="patientsTable">
                        <thead>
                            <tr>
                                <th>ID</th><th>Name</th><th>Age</th><th>Gender</th>
                                <th>Category</th><th>Institute/Department</th><th>Contact</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="patientsTableBody">
                            <tr><td colspan="8" class="loading">Loading patients...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MEDICAL RECORDS -->
            <div id="medical-records" class="page-section">
                <div class="institute-tabs">
                    <div class="institute-tab active" data-institute="all">All</div>
                    <div class="institute-tab" data-institute="ICS">ICS</div>
                    <div class="institute-tab" data-institute="IBFS">IBFS</div>
                    <div class="institute-tab" data-institute="ICJE">ICJE</div>
                    <div class="institute-tab" data-institute="IHS">IHS</div>
                    <div class="institute-tab" data-institute="IAS">IAS</div>
                    <div class="institute-tab" data-institute="ITE">ITE</div>
                    <div class="institute-tab" data-institute="Faculty">Faculty</div>
                    <div class="institute-tab" data-institute="Staff">Staff</div>
                </div>
                <div class="search-bar">
                    <input type="text" id="recordSearch" placeholder="Search medical records...">
                </div>
                <div class="table-container">
                    <table id="recordsTable">
                        <thead>
                            <tr>
                                <th>ID</th><th>Name</th><th>Category</th>
                                <th>Institute/Department</th><th>Total Visits</th><th>Last Visit</th>
                            </tr>
                        </thead>
                        <tbody id="recordsTableBody">
                            <tr><td colspan="6" class="loading">Loading records...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ANALYTICS -->
            <div id="analytics" class="page-section">
                <h2 style="color: #4a0080; margin-bottom: 2rem;">Clinic Analytics Dashboard</h2>
                <div class="stats-container">
                    <div class="stat-card"><h3>Total Visits (All Time)</h3><div class="stat-value" id="totalVisitsAll">0</div></div>
                    <div class="stat-card"><h3>This Month</h3><div class="stat-value" id="totalVisitsMonth">0</div></div>
                    <div class="stat-card"><h3>This Week</h3><div class="stat-value" id="totalVisitsWeek">0</div></div>
                    <div class="stat-card"><h3>Avg Visits/Patient</h3><div class="stat-value" id="avgVisits">0</div></div>
                </div>
                <div class="chart-grid">
                    <div class="table-container">
                        <div style="padding: 1.5rem;">
                            <h3 style="color: #4a0080; margin-bottom: 1rem;">Patient Distribution by Category</h3>
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                    <div class="table-container">
                        <div style="padding: 1.5rem;">
                            <h3 style="color: #4a0080; margin-bottom: 1rem;">Patient Distribution by Institute</h3>
                            <canvas id="instituteChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="chart-container-full">
                    <h3 style="color: #4a0080; margin-bottom: 1rem;">Visits Over Time (Last 6 Months)</h3>
                    <canvas id="visitsTimelineChart"></canvas>
                </div>
                <div class="chart-grid">
                    <div class="table-container">
                        <div style="padding: 1.5rem;">
                            <h3 style="color: #4a0080; margin-bottom: 1rem;">Top 10 Diagnoses</h3>
                            <canvas id="diagnosisChart"></canvas>
                        </div>
                    </div>
                    <div class="table-container">
                        <div style="padding: 1.5rem;">
                            <h3 style="color: #4a0080; margin-bottom: 1rem;">Gender Distribution</h3>
                            <canvas id="genderChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="chart-container-full">
                    <h3 style="color: #4a0080; margin-bottom: 1rem;">Age Distribution</h3>
                    <canvas id="ageChart"></canvas>
                </div>
            </div>

            <!-- REPORTS -->
            <div id="reports" class="page-section">
                <div class="report-filters">
                    <h3>Generate Reports</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="reportType">Report Type</label>
                            <select id="reportType">
                                <option value="">Select Report Type</option>
                                <option value="patient-list">Patient List Report</option>
                                <option value="visit-summary">Visit Summary Report</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="reportInstitute">Institute/Category Filter</label>
                            <select id="reportInstitute">
                                <option value="all">All</option>
                                <option value="ICS">ICS</option>
                                <option value="IBFS">IBFS</option>
                                <option value="ICJE">ICJE</option>
                                <option value="IHS">IHS</option>
                                <option value="IAS">IAS</option>
                                <option value="ITE">ITE</option>
                                <option value="Faculty">Faculty</option>
                                <option value="Staff">Staff</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label for="reportDateFrom">Date From</label><input type="date" id="reportDateFrom"></div>
                        <div class="form-group"><label for="reportDateTo">Date To</label><input type="date" id="reportDateTo"></div>
                    </div>
                    <div class="report-actions">
                        <button class="btn btn-primary" onclick="generateReport()">Generate Report</button>
                        <button class="btn btn-secondary" onclick="printReport()">Print Report</button>
                    </div>
                </div>
                <div id="reportContent" class="table-container" style="display: none;">
                    <div style="padding: 2rem;">
                        <h3 id="reportTitle" style="color: #4a0080; margin-bottom: 1rem;"></h3>
                        <div id="reportData"></div>
                    </div>
                </div>
            </div>

            <!-- SETTINGS -->
            <div id="settings" class="page-section">
                <div class="settings-section">
                    <h3>System Settings</h3>
                    <div class="form-group"><label for="systemName">System Name</label><input type="text" id="systemName" value=""></div>
                    <div class="form-group"><label for="adminEmail">Admin Email</label><input type="email" id="adminEmail" value=""></div>
                    <div class="form-group">
                        <label for="backupFreq">Backup Frequency</label>
                        <select id="backupFreq">
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" onclick="saveSettings()">Save Settings</button>
                </div>
            </div>
        </div>
    </div>

    <!-- PATIENT MODAL -->
    <div id="patientModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Patient Information</h3>
                <button class="close-btn" onclick="closeModal('patientModal')">&times;</button>
            </div>
            <form id="patientForm">
                <input type="hidden" id="patientId">
                <div class="form-row">
                    <div class="form-group"><label for="patientName">Full Name</label><input type="text" id="patientName" required></div>
                    <div class="form-group"><label for="patientAge">Age</label><input type="number" id="patientAge" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="patientGender">Gender</label>
                        <select id="patientGender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="patientCategory">Category</label>
                        <select id="patientCategory" required onchange="updateInstituteOptions()">
                            <option value="">Select Category</option>
                            <option value="student">Student</option>
                            <option value="faculty">Faculty</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="patientInstitute" id="instituteLabel">Institute/Department</label>
                        <select id="patientInstitute" required>
                            <option value="">Select Institute/Department</option>
                        </select>
                    </div>
                    <div class="form-group"><label for="patientContact">Contact Number</label><input type="tel" id="patientContact" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="patientEmail">Email</label><input type="email" id="patientEmail"></div>
                    <div class="form-group"><label for="patientIDNumber">ID Number</label><input type="text" id="patientIDNumber"></div>
                </div>
                <div class="form-group"><label for="patientAddress">Address</label><textarea id="patientAddress" rows="2"></textarea></div>
                <div class="form-group"><label for="medicalHistory">Medical History</label><textarea id="medicalHistory" rows="3"></textarea></div>
                <div class="form-group"><label for="currentMedication">Current Medication</label><textarea id="currentMedication" rows="2"></textarea></div>
                <div class="form-row">
                    <button type="submit" class="btn btn-primary">Save Patient</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('patientModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- RECORD MODAL -->
    <div id="recordModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Medical Record Details</h3>
                <button class="close-btn" onclick="closeModal('recordModal')">&times;</button>
            </div>
            <div id="recordDetails"></div>
            <div class="form-row" style="margin-top: 2rem;">
                <button class="btn btn-primary" onclick="addVisitRecord()">Add Visit Record</button>
                <button class="btn btn-info" onclick="printRecord()">Print</button>
                <button class="btn btn-secondary" onclick="closeModal('recordModal')">Close</button>
            </div>
        </div>
    </div>

    <!-- VISIT MODAL -->
    <div id="visitModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add Visit Record</h3>
                <button class="close-btn" onclick="closeModal('visitModal')">&times;</button>
            </div>
            <form id="visitForm">
                <input type="hidden" id="visitPatientId">
                <div class="form-group"><label for="visitDate">Visit Date</label><input type="date" id="visitDate" required></div>
                <div class="form-group"><label for="chiefComplaint">Chief Complaint</label><textarea id="chiefComplaint" rows="2" required></textarea></div>
                <div class="form-group"><label for="diagnosis">Diagnosis</label><textarea id="diagnosis" rows="2" required></textarea></div>
                <div class="form-group"><label for="treatment">Treatment/Prescription</label><textarea id="treatment" rows="3" required></textarea></div>
                <div class="form-group"><label for="visitNotes">Additional Notes</label><textarea id="visitNotes" rows="2"></textarea></div>
                <div class="form-row">
                    <div class="form-group"><label for="bloodPressure">Blood Pressure</label><input type="text" id="bloodPressure" placeholder="120/80"></div>
                    <div class="form-group"><label for="temperature">Temperature (°C)</label><input type="text" id="temperature" placeholder="36.5"></div>
                </div>
                <div class="form-row">
                    <button type="submit" class="btn btn-primary">Save Visit</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('visitModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <div id="notification" class="notification"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        const API_URL = 'api.php';
        let patients = [];
        let currentPatientId = null;
        let currentInstitute = 'all';
        let charts = {};
        let currentUser = null;

        const institutes = ['ICS', 'IBFS', 'ICJE', 'IHS', 'IAS', 'ITE'];
        const departments = {
            faculty: ['Computer Science', 'Business', 'Criminal Justice Education', 'Arts & Sciences', 'Health Sciences', 'Education'],
            staff: ['Administration', 'Clinic', 'Library', 'Maintenance', 'IT Services', 'HR']
        };

        document.addEventListener('DOMContentLoaded', function() { setupEventListeners(); });

        function setupEventListeners() {
            document.getElementById('loginForm').addEventListener('submit', handleLogin);
            document.querySelectorAll('.menu-item[data-page]').forEach(item => {
                item.addEventListener('click', () => switchPage(item.dataset.page));
            });
            document.querySelectorAll('.institute-tab').forEach(tab => {
                tab.addEventListener('click', () => switchInstitute(tab.dataset.institute));
            });
            document.getElementById('patientSearch').addEventListener('input', searchPatients);
            document.getElementById('recordSearch').addEventListener('input', () => loadPatients());
            document.getElementById('categoryFilter').addEventListener('change', () => loadPatients());
            document.getElementById('patientForm').addEventListener('submit', savePatient);
            document.getElementById('visitForm').addEventListener('submit', saveVisit);
        }

        async function handleLogin(e) {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            try {
                const response = await fetch(`${API_URL}?action=login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username, password })
                });
                const result = await response.json();
                if (result.success) {
                    currentUser = result.data.user;
                    document.getElementById('currentUser').textContent = currentUser.full_name;
                    document.getElementById('loginPage').style.display = 'none';
                    document.getElementById('dashboard').classList.add('active');
                    showNotification('Login successful!');
                    loadPatients();
                    loadStatistics();
                } else {
                    showNotification(result.message, 'error');
                }
            } catch (error) {
                showNotification('Connection error. Please try again.', 'error');
            }
        }

        async function logout() {
            try {
                await fetch(`${API_URL}?action=logout`);
                document.getElementById('dashboard').classList.remove('active');
                document.getElementById('loginPage').style.display = 'flex';
                document.getElementById('username').value = '';
                document.getElementById('password').value = '';
                currentUser = null;
            } catch (error) {}
        }

        function switchPage(page) {
            document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('active'));
            document.querySelector(`[data-page="${page}"]`).classList.add('active');
            document.querySelectorAll('.page-section').forEach(section => section.classList.remove('active'));
            document.getElementById(page).classList.add('active');
            const titles = {
                'patient-management': 'Patient Management',
                'medical-records': 'Medical Records',
                'analytics': 'Analytics Dashboard',
                'reports': 'Reports',
                'settings': 'Settings'
            };
            document.getElementById('pageTitle').textContent = titles[page];
            if (page === 'patient-management') { loadPatients(); loadStatistics(); }
            else if (page === 'medical-records') { displayMedicalRecords(); }
            else if (page === 'analytics') { loadAnalytics(); }
            else if (page === 'settings') { loadSettings(); }
        }

        async function loadPatients() {
            const category = document.getElementById('categoryFilter').value;
            const search = document.getElementById('patientSearch').value;
            try {
                const response = await fetch(`${API_URL}?action=getPatients&category=${category}&search=${search}`);
                const result = await response.json();
                if (result.success) { patients = result.data.patients; displayPatients(); updateStatistics(); }
            } catch (error) { showNotification('Error loading patients', 'error'); }
        }

        function displayPatients() {
            const tbody = document.getElementById('patientsTableBody');
            tbody.innerHTML = '';
            if (patients.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 2rem;">No patients found</td></tr>';
                return;
            }
            patients.forEach(patient => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${patient.id}</td>
                    <td>${patient.name}</td>
                    <td>${patient.age}</td>
                    <td>${patient.gender}</td>
                    <td style="text-transform: capitalize;">${patient.category}</td>
                    <td>${patient.institute}</td>
                    <td>${patient.contact}</td>
                    <td>
                        <button class="btn btn-primary" onclick="editPatient(${patient.id})" style="margin-right: 5px; padding: 0.5rem 1rem;">Edit</button>
                        <button class="btn btn-secondary" onclick="deletePatient(${patient.id})" style="padding: 0.5rem 1rem;">Delete</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        async function displayMedicalRecords() {
            try {
                const response = await fetch(`${API_URL}?action=getPatients&category=all`);
                const result = await response.json();
                if (result.success) {
                    const allPatients = result.data.patients;
                    const tbody = document.getElementById('recordsTableBody');
                    tbody.innerHTML = '';
                    let filteredPatients = allPatients;
                    if (currentInstitute !== 'all') {
                        if (currentInstitute === 'Faculty') filteredPatients = allPatients.filter(p => p.category === 'faculty');
                        else if (currentInstitute === 'Staff') filteredPatients = allPatients.filter(p => p.category === 'staff');
                        else filteredPatients = allPatients.filter(p => p.institute === currentInstitute);
                    }
                    if (filteredPatients.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem;">No records found</td></tr>';
                        return;
                    }
                    for (const patient of filteredPatients) {
                        const visitsResponse = await fetch(`${API_URL}?action=getVisits&patient_id=${patient.id}`);
                        const visitsResult = await visitsResponse.json();
                        const totalVisits = visitsResult.success ? visitsResult.data.visits.length : 0;
                        const lastVisit = visitsResult.success && visitsResult.data.visits.length > 0
                            ? visitsResult.data.visits[0].visit_date : 'No visits';
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${patient.id}</td>
                            <td class="name-cell" onclick="showRecordDetails(${patient.id})">${patient.name}</td>
                            <td style="text-transform: capitalize;">${patient.category}</td>
                            <td>${patient.institute}</td>
                            <td>${totalVisits}</td>
                            <td>${lastVisit}</td>
                        `;
                        tbody.appendChild(row);
                    }
                }
            } catch (error) { showNotification('Error loading medical records', 'error'); }
        }

        function switchInstitute(institute) {
            currentInstitute = institute;
            document.querySelectorAll('.institute-tab').forEach(tab => tab.classList.remove('active'));
            document.querySelector(`[data-institute="${institute}"]`).classList.add('active');
            displayMedicalRecords();
        }

        function updateStatistics() {
            document.getElementById('totalPatients').textContent = patients.length;
            document.getElementById('totalStudents').textContent = patients.filter(p => p.category === 'student').length;
            document.getElementById('totalFaculty').textContent = patients.filter(p => p.category === 'faculty').length;
            document.getElementById('totalStaff').textContent = patients.filter(p => p.category === 'staff').length;
        }

        async function loadStatistics() {
            try {
                const response = await fetch(`${API_URL}?action=getStatistics`);
                const result = await response.json();
                if (result.success) {
                    const stats = result.data.statistics;
                    document.getElementById('totalPatients').textContent = stats.total_patients || 0;
                    document.getElementById('totalStudents').textContent = stats.by_category?.student || 0;
                    document.getElementById('totalFaculty').textContent = stats.by_category?.faculty || 0;
                    document.getElementById('totalStaff').textContent = stats.by_category?.staff || 0;
                    document.getElementById('totalVisitsAll').textContent = stats.total_visits || 0;
                    document.getElementById('totalVisitsMonth').textContent = stats.visits_this_month || 0;
                    document.getElementById('totalVisitsWeek').textContent = stats.visits_this_week || 0;
                    document.getElementById('avgVisits').textContent = stats.total_patients > 0
                        ? (stats.total_visits / stats.total_patients).toFixed(1) : 0;
                }
            } catch (error) {}
        }

        function addNewPatient() {
            currentPatientId = null;
            document.getElementById('modalTitle').textContent = 'Add New Patient';
            document.getElementById('patientForm').reset();
            document.getElementById('patientId').value = '';
            document.getElementById('patientInstitute').innerHTML = '<option value="">Select Institute/Department</option>';
            document.getElementById('patientModal').classList.add('active');
        }

        async function editPatient(id) {
            try {
                const response = await fetch(`${API_URL}?action=getPatient&id=${id}`);
                const result = await response.json();
                if (result.success) {
                    const patient = result.data.patient;
                    currentPatientId = id;
                    document.getElementById('modalTitle').textContent = 'Edit Patient';
                    document.getElementById('patientId').value = patient.id;
                    document.getElementById('patientName').value = patient.name;
                    document.getElementById('patientAge').value = patient.age;
                    document.getElementById('patientGender').value = patient.gender;
                    document.getElementById('patientCategory').value = patient.category;
                    updateInstituteOptions();
                    setTimeout(() => { document.getElementById('patientInstitute').value = patient.institute; }, 100);
                    document.getElementById('patientContact').value = patient.contact;
                    document.getElementById('patientEmail').value = patient.email || '';
                    document.getElementById('patientIDNumber').value = patient.id_number || '';
                    document.getElementById('patientAddress').value = patient.address || '';
                    document.getElementById('medicalHistory').value = patient.medical_history || '';
                    document.getElementById('currentMedication').value = patient.current_medication || '';
                    document.getElementById('patientModal').classList.add('active');
                }
            } catch (error) { showNotification('Error loading patient data', 'error'); }
        }

        async function deletePatient(id) {
            if (!confirm('Are you sure you want to delete this patient record?')) return;
            try {
                const response = await fetch(`${API_URL}?action=deletePatient&id=${id}`);
                const result = await response.json();
                if (result.success) { showNotification('Patient deleted successfully'); loadPatients(); loadStatistics(); }
                else { showNotification(result.message, 'error'); }
            } catch (error) { showNotification('Error deleting patient', 'error'); }
        }

        async function savePatient(e) {
            e.preventDefault();
            const patientData = {
                id: document.getElementById('patientId').value,
                name: document.getElementById('patientName').value,
                age: document.getElementById('patientAge').value,
                gender: document.getElementById('patientGender').value,
                category: document.getElementById('patientCategory').value,
                institute: document.getElementById('patientInstitute').value,
                id_number: document.getElementById('patientIDNumber').value,
                contact: document.getElementById('patientContact').value,
                email: document.getElementById('patientEmail').value,
                address: document.getElementById('patientAddress').value,
                medical_history: document.getElementById('medicalHistory').value,
                current_medication: document.getElementById('currentMedication').value
            };
            try {
                const response = await fetch(`${API_URL}?action=savePatient`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(patientData)
                });
                const result = await response.json();
                if (result.success) { showNotification(result.message); closeModal('patientModal'); loadPatients(); loadStatistics(); }
                else { showNotification(result.message, 'error'); }
            } catch (error) { showNotification('Error saving patient', 'error'); }
        }

        async function showRecordDetails(id) {
            try {
                const response = await fetch(`${API_URL}?action=getPatient&id=${id}`);
                const result = await response.json();
                if (result.success) {
                    const patient = result.data.patient;
                    currentPatientId = id;
                    const recordDetails = document.getElementById('recordDetails');
                    let visitHistory = '';
                    if (patient.visits && patient.visits.length > 0) {
                        visitHistory = '<div class="timeline">';
                        patient.visits.forEach(visit => {
                            visitHistory += `
                                <div class="timeline-item">
                                    <div class="timeline-date">${visit.visit_date}</div>
                                    <div><strong>Complaint:</strong> ${visit.chief_complaint}</div>
                                    <div><strong>Diagnosis:</strong> ${visit.diagnosis}</div>
                                    <div><strong>Treatment:</strong> ${visit.treatment}</div>
                                    <div><strong>Vitals:</strong> BP: ${visit.blood_pressure || 'N/A'}, Temp: ${visit.temperature || 'N/A'}°C</div>
                                    ${visit.notes ? `<div><strong>Notes:</strong> ${visit.notes}</div>` : ''}
                                </div>
                            `;
                        });
                        visitHistory += '</div>';
                    } else {
                        visitHistory = '<p style="text-align: center; color: #9333ea; padding: 2rem;">No visit history available</p>';
                    }
                    recordDetails.innerHTML = `
                        <div style="background: #faf5ff; padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
                            <h4 style="color: #4a0080; margin-bottom: 1rem;">Patient Information</h4>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                <div><strong>Name:</strong> ${patient.name}</div>
                                <div><strong>Age:</strong> ${patient.age}</div>
                                <div><strong>Gender:</strong> ${patient.gender}</div>
                                <div><strong>Category:</strong> <span style="text-transform: capitalize;">${patient.category}</span></div>
                                <div><strong>Institute/Dept:</strong> ${patient.institute}</div>
                                <div><strong>ID Number:</strong> ${patient.id_number || 'N/A'}</div>
                                <div><strong>Contact:</strong> ${patient.contact}</div>
                                <div><strong>Email:</strong> ${patient.email || 'N/A'}</div>
                            </div>
                            <div style="margin-bottom: 1rem;"><strong>Address:</strong> ${patient.address || 'N/A'}</div>
                        </div>
                        <div style="background: #f3e8ff; padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
                            <h4 style="color: #4a0080; margin-bottom: 1rem;">Medical Information</h4>
                            <div style="margin-bottom: 1rem;">
                                <strong>Medical History:</strong><br>
                                <p style="margin-top: 0.5rem; padding: 0.5rem; background: white; border-radius: 4px;">${patient.medical_history || 'None'}</p>
                            </div>
                            <div>
                                <strong>Current Medication:</strong><br>
                                <p style="margin-top: 0.5rem; padding: 0.5rem; background: white; border-radius: 4px;">${patient.current_medication || 'None'}</p>
                            </div>
                        </div>
                        <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 5px solid #7b2fbe;">
                            <h4 style="color: #4a0080; margin-bottom: 1rem;">Visit History (${patient.visits ? patient.visits.length : 0} visits)</h4>
                            ${visitHistory}
                        </div>
                    `;
                    document.getElementById('recordModal').classList.add('active');
                }
            } catch (error) { showNotification('Error loading patient record', 'error'); }
        }

        function addVisitRecord() {
            if (!currentPatientId) { showNotification('No patient selected', 'error'); return; }
            document.getElementById('visitForm').reset();
            document.getElementById('visitPatientId').value = currentPatientId;
            document.getElementById('visitDate').valueAsDate = new Date();
            document.getElementById('visitModal').classList.add('active');
        }

        async function saveVisit(e) {
            e.preventDefault();
            const visitData = {
                patient_id: document.getElementById('visitPatientId').value,
                visit_date: document.getElementById('visitDate').value,
                chief_complaint: document.getElementById('chiefComplaint').value,
                diagnosis: document.getElementById('diagnosis').value,
                treatment: document.getElementById('treatment').value,
                notes: document.getElementById('visitNotes').value,
                blood_pressure: document.getElementById('bloodPressure').value,
                temperature: document.getElementById('temperature').value
            };
            try {
                const response = await fetch(`${API_URL}?action=saveVisit`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(visitData)
                });
                const result = await response.json();
                if (result.success) { showNotification('Visit record added successfully'); closeModal('visitModal'); showRecordDetails(currentPatientId); }
                else { showNotification(result.message, 'error'); }
            } catch (error) { showNotification('Error saving visit record', 'error'); }
        }

        function updateInstituteOptions() {
            const category = document.getElementById('patientCategory').value;
            const instituteSelect = document.getElementById('patientInstitute');
            const label = document.getElementById('instituteLabel');
            instituteSelect.innerHTML = '<option value="">Select Institute/Department</option>';
            if (category === 'student') {
                label.textContent = 'Institute';
                institutes.forEach(inst => { const o = document.createElement('option'); o.value = inst; o.textContent = inst; instituteSelect.appendChild(o); });
            } else if (category === 'faculty') {
                label.textContent = 'Department';
                departments.faculty.forEach(dept => { const o = document.createElement('option'); o.value = dept; o.textContent = dept; instituteSelect.appendChild(o); });
            } else if (category === 'staff') {
                label.textContent = 'Department';
                departments.staff.forEach(dept => { const o = document.createElement('option'); o.value = dept; o.textContent = dept; instituteSelect.appendChild(o); });
            }
        }

        function searchPatients() { loadPatients(); }

        async function loadAnalytics() {
            await loadStatistics();
            try {
                const response = await fetch(`${API_URL}?action=getAnalytics`);
                const result = await response.json();
                if (result.success) {
                    const analytics = result.data.analytics;
                    createCategoryChart();
                    createInstituteChart(analytics.by_institute);
                    createVisitsTimelineChart(analytics.visits_by_month);
                    createDiagnosisChart(analytics.top_diagnoses);
                    createGenderChart(analytics.by_gender);
                    createAgeChart(analytics.by_age);
                }
            } catch (error) {}
        }

        function createCategoryChart() {
            const ctx = document.getElementById('categoryChart');
            if (!ctx) return;
            if (charts.category) charts.category.destroy();
            const students = parseInt(document.getElementById('totalStudents').textContent) || 0;
            const faculty  = parseInt(document.getElementById('totalFaculty').textContent)  || 0;
            const staff    = parseInt(document.getElementById('totalStaff').textContent)    || 0;
            charts.category = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Students', 'Faculty', 'Staff'],
                    datasets: [{ data: [students, faculty, staff], backgroundColor: ['#4a0080', '#9333ea', '#d8b4fe'], borderWidth: 2, borderColor: '#fff' }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { callbacks: { label: function(ctx) { const t = ctx.dataset.data.reduce((a,b)=>a+b,0); const p = t>0?((ctx.parsed/t)*100).toFixed(1):0; return `${ctx.label}: ${ctx.parsed} (${p}%)`; } } }
                    }
                }
            });
        }

        function createInstituteChart(data) {
            const ctx = document.getElementById('instituteChart');
            if (!ctx) return;
            if (charts.institute) charts.institute.destroy();
            charts.institute = new Chart(ctx, {
                type: 'bar',
                data: { labels: Object.keys(data||{}), datasets: [{ label: 'Number of Students', data: Object.values(data||{}), backgroundColor: '#7b2fbe' }] },
                options: { responsive: true, scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
            });
        }

        function createVisitsTimelineChart(data) {
            const ctx = document.getElementById('visitsTimelineChart');
            if (!ctx) return;
            if (charts.timeline) charts.timeline.destroy();
            const labels = Object.keys(data||{}).map(m => { const d = new Date(m+'-01'); return d.toLocaleDateString('en-US',{month:'short',year:'numeric'}); });
            charts.timeline = new Chart(ctx, {
                type: 'line',
                data: { labels, datasets: [{ label: 'Number of Visits', data: Object.values(data||{}), borderColor: '#4a0080', backgroundColor: 'rgba(123,47,190,0.1)', tension: 0.4, fill: true }] },
                options: { responsive: true, scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
            });
        }

        function createDiagnosisChart(data) {
            const ctx = document.getElementById('diagnosisChart');
            if (!ctx) return;
            if (charts.diagnosis) charts.diagnosis.destroy();
            charts.diagnosis = new Chart(ctx, {
                type: 'bar',
                data: { labels: Object.keys(data||{}), datasets: [{ label: 'Frequency', data: Object.values(data||{}), backgroundColor: '#9333ea' }] },
                options: { indexAxis: 'y', responsive: true, scales: { x: { beginAtZero: true } }, plugins: { legend: { display: false } } }
            });
        }

        function createGenderChart(data) {
            const ctx = document.getElementById('genderChart');
            if (!ctx) return;
            if (charts.gender) charts.gender.destroy();
            charts.gender = new Chart(ctx, {
                type: 'pie',
                data: { labels: Object.keys(data||{}), datasets: [{ data: Object.values(data||{}), backgroundColor: ['#4a0080', '#9333ea', '#d8b4fe'] }] },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { callbacks: { label: function(ctx) { const t = ctx.dataset.data.reduce((a,b)=>a+b,0); const p = t>0?((ctx.parsed/t)*100).toFixed(1):0; return `${ctx.label}: ${ctx.parsed} (${p}%)`; } } }
                    }
                }
            });
        }

        function createAgeChart(data) {
            const ctx = document.getElementById('ageChart');
            if (!ctx) return;
            if (charts.age) charts.age.destroy();
            charts.age = new Chart(ctx, {
                type: 'bar',
                data: { labels: Object.keys(data||{}), datasets: [{ label: 'Number of Patients', data: Object.values(data||{}), backgroundColor: 'rgba(147,51,234,0.7)', borderColor: '#7b2fbe', borderWidth: 2 }] },
                options: { responsive: true, scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
            });
        }

        async function generateReport() {
            const reportType = document.getElementById('reportType').value;
            const institute  = document.getElementById('reportInstitute').value;
            const dateFrom   = document.getElementById('reportDateFrom').value;
            const dateTo     = document.getElementById('reportDateTo').value;
            if (!reportType) { showNotification('Please select a report type', 'error'); return; }
            try {
                const response = await fetch(`${API_URL}?action=generateReport&type=${reportType}&institute=${institute}&dateFrom=${dateFrom}&dateTo=${dateTo}`);
                const result = await response.json();
                if (result.success) { displayReport(reportType, result.data.report, institute, dateFrom, dateTo); }
                else { showNotification(result.message, 'error'); }
            } catch (error) { showNotification('Error generating report', 'error'); }
        }

        function displayReport(type, data, institute, dateFrom, dateTo) {
            const reportTitle = document.getElementById('reportTitle');
            const reportData  = document.getElementById('reportData');
            let title = '', html = '';
            switch(type) {
                case 'patient-list':
                    title = 'Patient List Report';
                    html  = `<p><strong>Total Patients:</strong> ${data.length}</p>`;
                    html += '<table style="width:100%;margin-top:1rem;"><thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Institute/Dept</th><th>Contact</th></tr></thead><tbody>';
                    data.forEach(p => { html += `<tr><td>${p.id}</td><td>${p.name}</td><td style="text-transform:capitalize;">${p.category}</td><td>${p.institute}</td><td>${p.contact}</td></tr>`; });
                    html += '</tbody></table>';
                    break;
                case 'visit-summary':
                    title = 'Visit Summary Report';
                    html  = `<p><strong>Total Visits:</strong> ${data.length}</p><p><strong>Period:</strong> ${dateFrom||'Beginning'} to ${dateTo||'Present'}</p>`;
                    html += '<table style="width:100%;margin-top:1rem;"><thead><tr><th>Date</th><th>Patient</th><th>Category</th><th>Complaint</th><th>Diagnosis</th></tr></thead><tbody>';
                    data.forEach(v => { html += `<tr><td>${v.visit_date}</td><td>${v.patient_name}</td><td style="text-transform:capitalize;">${v.category}</td><td>${v.chief_complaint}</td><td>${v.diagnosis}</td></tr>`; });
                    html += '</tbody></table>';
                    break;
            }
            reportTitle.textContent = title;
            reportData.innerHTML = html;
            document.getElementById('reportContent').style.display = 'block';
            showNotification('Report generated successfully');
        }

        function printReport() {
            const content = document.getElementById('reportContent').innerHTML;
            const w = window.open('', '_blank');
            w.document.write(`<html><head><title>TCGC Clinic Report</title><style>body{font-family:Arial,sans-serif;margin:20px;}.header{text-align:center;margin-bottom:30px;color:#4a0080;}table{width:100%;border-collapse:collapse;margin:20px 0;}th,td{border:1px solid #ddd;padding:8px;text-align:left;}th{background:#4a0080;color:white;}</style></head><body><div class="header"><h1>TCGC Clinic Record Management System</h1><p>Generated on: ${new Date().toLocaleDateString()}</p></div>${content}</body></html>`);
            w.document.close(); w.print();
        }

        function printRecord() {
            const content = document.getElementById('recordDetails').innerHTML;
            const w = window.open('', '_blank');
            w.document.write(`<html><head><title>Medical Record - TCGC Clinic</title><style>body{font-family:Arial,sans-serif;margin:20px;}.header{text-align:center;margin-bottom:30px;color:#4a0080;}</style></head><body><div class="header"><h1>TCGC Clinic Record Management System</h1><h2>Medical Record</h2><p>Generated on: ${new Date().toLocaleDateString()}</p></div>${content}</body></html>`);
            w.document.close(); w.print();
        }

        async function loadSettings() {
            try {
                const response = await fetch(`${API_URL}?action=getSettings`);
                const result = await response.json();
                if (result.success) {
                    const s = result.data.settings;
                    document.getElementById('systemName').value  = s.system_name       || '';
                    document.getElementById('adminEmail').value  = s.admin_email        || '';
                    document.getElementById('backupFreq').value  = s.backup_frequency   || 'daily';
                }
            } catch (error) {}
        }

        async function saveSettings() {
            const settings = {
                system_name:      document.getElementById('systemName').value,
                admin_email:      document.getElementById('adminEmail').value,
                backup_frequency: document.getElementById('backupFreq').value
            };
            try {
                const response = await fetch(`${API_URL}?action=saveSettings`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(settings)
                });
                const result = await response.json();
                if (result.success) { showNotification('Settings saved successfully'); }
                else { showNotification(result.message, 'error'); }
            } catch (error) { showNotification('Error saving settings', 'error'); }
        }

        function closeModal(modalId) { document.getElementById(modalId).classList.remove('active'); }

        function showNotification(message, type = 'success') {
            const n = document.getElementById('notification');
            n.textContent = message;
            n.className = 'notification' + (type === 'error' ? ' error' : '');
            n.classList.add('show');
            setTimeout(() => n.classList.remove('show'), 3000);
        }

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) e.target.classList.remove('active');
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') document.querySelectorAll('.modal.active').forEach(m => m.classList.remove('active'));
        });
    </script>
</body>
</html>
<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

$db = Database::getInstance()->getConnection();
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Handle different actions
switch($action) {
    case 'login':
        handleLogin();
        break;
    case 'logout':
        handleLogout();
        break;
    case 'getPatients':
        requireLogin();
        getPatients();
        break;
    case 'getPatient':
        requireLogin();
        getPatient();
        break;
    case 'savePatient':
        requireLogin();
        savePatient();
        break;
    case 'deletePatient':
        requireLogin();
        deletePatient();
        break;
    case 'getVisits':
        requireLogin();
        getVisits();
        break;
    case 'saveVisit':
        requireLogin();
        saveVisit();
        break;
    case 'getStatistics':
        requireLogin();
        getStatistics();
        break;
    case 'getAnalytics':
        requireLogin();
        getAnalytics();
        break;
    case 'generateReport':
        requireLogin();
        generateReport();
        break;
    case 'getSettings':
        requireLogin();
        getSettings();
        break;
    case 'saveSettings':
        requireLogin();
        saveSettings();
        break;
    default:
        jsonResponse(false, 'Invalid action');
}

function handleLogin() {
    global $db;
    
    $data = json_decode(file_get_contents('php://input'), true);
    $username = sanitizeInput($data['username'] ?? '');
    $password = $data['password'] ?? '';
    
    if(empty($username) || empty($password)) {
        jsonResponse(false, 'Please enter username and password');
    }
    
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ? AND is_active = 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        
        $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        logActivity($user['id'], 'login', 'User logged in');
        
        jsonResponse(true, 'Login successful', [
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'full_name' => $user['full_name'],
                'role' => $user['role']
            ]
        ]);
    } else {
        jsonResponse(false, 'Invalid username or password');
    }
}

function handleLogout() {
    if(isset($_SESSION['user_id'])) {
        logActivity($_SESSION['user_id'], 'logout', 'User logged out');
    }
    session_destroy();
    jsonResponse(true, 'Logged out successfully');
}

function getPatients() {
    global $db;
    
    $category = isset($_GET['category']) ? $_GET['category'] : 'all';
    $search = isset($_GET['search']) ? '%' . $_GET['search'] . '%' : '%';
    
    $sql = "SELECT * FROM patients WHERE name LIKE ?";
    $params = [$search];
    
    if($category !== 'all') {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    $sql .= " ORDER BY name ASC";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $patients = $stmt->fetchAll();
    
    jsonResponse(true, '', ['patients' => $patients]);
}

function getPatient() {
    global $db;
    
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if($id <= 0) {
        jsonResponse(false, 'Invalid patient ID');
    }
    
    $stmt = $db->prepare("SELECT * FROM patients WHERE id = ?");
    $stmt->execute([$id]);
    $patient = $stmt->fetch();
    
    if(!$patient) {
        jsonResponse(false, 'Patient not found');
    }
    
    // Get visits for this patient
    $stmt = $db->prepare("SELECT v.*, u.full_name as attending_name 
                          FROM visits v 
                          LEFT JOIN users u ON v.attending_staff = u.id 
                          WHERE v.patient_id = ? 
                          ORDER BY v.visit_date DESC");
    $stmt->execute([$id]);
    $visits = $stmt->fetchAll();
    
    $patient['visits'] = $visits;
    
    jsonResponse(true, '', ['patient' => $patient]);
}

function savePatient() {
    global $db;
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $id = isset($data['id']) ? intval($data['id']) : 0;
    $name = sanitizeInput($data['name'] ?? '');
    $age = intval($data['age'] ?? 0);
    $gender = sanitizeInput($data['gender'] ?? '');
    $category = sanitizeInput($data['category'] ?? '');
    $institute = sanitizeInput($data['institute'] ?? '');
    $id_number = sanitizeInput($data['id_number'] ?? '');
    $contact = sanitizeInput($data['contact'] ?? '');
    $email = sanitizeInput($data['email'] ?? '');
    $address = sanitizeInput($data['address'] ?? '');
    $medical_history = sanitizeInput($data['medical_history'] ?? '');
    $current_medication = sanitizeInput($data['current_medication'] ?? '');
    
    if(empty($name) || $age <= 0 || empty($gender) || empty($category) || empty($institute) || empty($contact)) {
        jsonResponse(false, 'Please fill all required fields');
    }
    
    if($id > 0) {
        // Update existing patient
        $stmt = $db->prepare("UPDATE patients SET 
            name = ?, age = ?, gender = ?, category = ?, institute = ?, 
            id_number = ?, contact = ?, email = ?, address = ?, 
            medical_history = ?, current_medication = ?
            WHERE id = ?");
        
        $result = $stmt->execute([
            $name, $age, $gender, $category, $institute, 
            $id_number, $contact, $email, $address, 
            $medical_history, $current_medication, $id
        ]);
        
        if($result) {
            logActivity($_SESSION['user_id'], 'update_patient', "Updated patient: $name (ID: $id)");
            jsonResponse(true, 'Patient updated successfully', ['id' => $id]);
        }
    } else {
        // Insert new patient
        $stmt = $db->prepare("INSERT INTO patients 
            (name, age, gender, category, institute, id_number, contact, email, address, medical_history, current_medication, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $result = $stmt->execute([
            $name, $age, $gender, $category, $institute, 
            $id_number, $contact, $email, $address, 
            $medical_history, $current_medication, $_SESSION['user_id']
        ]);
        
        if($result) {
            $newId = $db->lastInsertId();
            logActivity($_SESSION['user_id'], 'add_patient', "Added new patient: $name (ID: $newId)");
            jsonResponse(true, 'Patient added successfully', ['id' => $newId]);
        }
    }
    
    jsonResponse(false, 'Failed to save patient');
}

function deletePatient() {
    global $db;
    
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if($id <= 0) {
        jsonResponse(false, 'Invalid patient ID');
    }
    
    // Get patient name for logging
    $stmt = $db->prepare("SELECT name FROM patients WHERE id = ?");
    $stmt->execute([$id]);
    $patient = $stmt->fetch();
    
    if(!$patient) {
        jsonResponse(false, 'Patient not found');
    }
    
    $stmt = $db->prepare("DELETE FROM patients WHERE id = ?");
    $result = $stmt->execute([$id]);
    
    if($result) {
        logActivity($_SESSION['user_id'], 'delete_patient', "Deleted patient: {$patient['name']} (ID: $id)");
        jsonResponse(true, 'Patient deleted successfully');
    }
    
    jsonResponse(false, 'Failed to delete patient');
}

function getVisits() {
    global $db;
    
    $patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;
    
    if($patient_id <= 0) {
        jsonResponse(false, 'Invalid patient ID');
    }
    
    $stmt = $db->prepare("SELECT v.*, u.full_name as attending_name 
                          FROM visits v 
                          LEFT JOIN users u ON v.attending_staff = u.id 
                          WHERE v.patient_id = ? 
                          ORDER BY v.visit_date DESC");
    $stmt->execute([$patient_id]);
    $visits = $stmt->fetchAll();
    
    jsonResponse(true, '', ['visits' => $visits]);
}

function saveVisit() {
    global $db;
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $patient_id = intval($data['patient_id'] ?? 0);
    $visit_date = sanitizeInput($data['visit_date'] ?? '');
    $chief_complaint = sanitizeInput($data['chief_complaint'] ?? '');
    $diagnosis = sanitizeInput($data['diagnosis'] ?? '');
    $treatment = sanitizeInput($data['treatment'] ?? '');
    $notes = sanitizeInput($data['notes'] ?? '');
    $blood_pressure = sanitizeInput($data['blood_pressure'] ?? '');
    $temperature = sanitizeInput($data['temperature'] ?? '');
    
    if($patient_id <= 0 || empty($visit_date) || empty($chief_complaint) || empty($diagnosis) || empty($treatment)) {
        jsonResponse(false, 'Please fill all required fields');
    }
    
    $stmt = $db->prepare("INSERT INTO visits 
        (patient_id, visit_date, chief_complaint, diagnosis, treatment, notes, blood_pressure, temperature, attending_staff) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $result = $stmt->execute([
        $patient_id, $visit_date, $chief_complaint, $diagnosis, 
        $treatment, $notes, $blood_pressure, $temperature, $_SESSION['user_id']
    ]);
    
    if($result) {
        $visitId = $db->lastInsertId();
        logActivity($_SESSION['user_id'], 'add_visit', "Added visit record for patient ID: $patient_id");
        jsonResponse(true, 'Visit record added successfully', ['id' => $visitId]);
    }
    
    jsonResponse(false, 'Failed to save visit record');
}

function getStatistics() {
    global $db;
    
    $stats = [];
    
    // Total patients
    $stmt = $db->query("SELECT COUNT(*) as total FROM patients");
    $stats['total_patients'] = $stmt->fetch()['total'];
    
    // Patients by category
    $stmt = $db->query("SELECT category, COUNT(*) as count FROM patients GROUP BY category");
    while($row = $stmt->fetch()) {
        $stats['by_category'][$row['category']] = $row['count'];
    }
    
    // Total visits
    $stmt = $db->query("SELECT COUNT(*) as total FROM visits");
    $stats['total_visits'] = $stmt->fetch()['total'];
    
    // Visits this month
    $stmt = $db->query("SELECT COUNT(*) as total FROM visits WHERE MONTH(visit_date) = MONTH(CURRENT_DATE()) AND YEAR(visit_date) = YEAR(CURRENT_DATE())");
    $stats['visits_this_month'] = $stmt->fetch()['total'];
    
    // Visits this week
    $stmt = $db->query("SELECT COUNT(*) as total FROM visits WHERE YEARWEEK(visit_date, 1) = YEARWEEK(CURRENT_DATE(), 1)");
    $stats['visits_this_week'] = $stmt->fetch()['total'];
    
    jsonResponse(true, '', ['statistics' => $stats]);
}

function getAnalytics() {
    global $db;
    
    $analytics = [];
    
    // Patients by institute
    $stmt = $db->query("SELECT institute, COUNT(*) as count FROM patients WHERE category = 'student' GROUP BY institute");
    $analytics['by_institute'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Gender distribution
    $stmt = $db->query("SELECT gender, COUNT(*) as count FROM patients GROUP BY gender");
    $analytics['by_gender'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Age distribution
    $stmt = $db->query("SELECT 
        CASE 
            WHEN age BETWEEN 15 AND 20 THEN '15-20'
            WHEN age BETWEEN 21 AND 25 THEN '21-25'
            WHEN age BETWEEN 26 AND 30 THEN '26-30'
            WHEN age BETWEEN 31 AND 40 THEN '31-40'
            WHEN age BETWEEN 41 AND 50 THEN '41-50'
            ELSE '51+'
        END as age_group,
        COUNT(*) as count
        FROM patients
        GROUP BY age_group
        ORDER BY age_group");
    $analytics['by_age'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Top diagnoses
    $stmt = $db->query("SELECT diagnosis, COUNT(*) as count FROM visits GROUP BY diagnosis ORDER BY count DESC LIMIT 10");
    $analytics['top_diagnoses'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Visits by month (last 6 months)
    $stmt = $db->query("SELECT DATE_FORMAT(visit_date, '%Y-%m') as month, COUNT(*) as count 
                        FROM visits 
                        WHERE visit_date >= DATE_SUB(CURRENT_DATE(), INTERVAL 6 MONTH)
                        GROUP BY month
                        ORDER BY month");
    $analytics['visits_by_month'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    jsonResponse(true, '', ['analytics' => $analytics]);
}

function generateReport() {
    global $db;
    
    $type = $_GET['type'] ?? '';
    $institute = $_GET['institute'] ?? 'all';
    $dateFrom = $_GET['dateFrom'] ?? '';
    $dateTo = $_GET['dateTo'] ?? '';
    
    $reportData = [];
    
    switch($type) {
        case 'patient-list':
            $sql = "SELECT * FROM patients WHERE 1=1";
            $params = [];
            
            if($institute !== 'all') {
                if($institute === 'Faculty') {
                    $sql .= " AND category = 'faculty'";
                } elseif($institute === 'Staff') {
                    $sql .= " AND category = 'staff'";
                } else {
                    $sql .= " AND institute = ?";
                    $params[] = $institute;
                }
            }
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $reportData = $stmt->fetchAll();
            break;
            
        case 'visit-summary':
            $sql = "SELECT v.*, p.name as patient_name, p.category, p.institute 
                    FROM visits v 
                    JOIN patients p ON v.patient_id = p.id 
                    WHERE 1=1";
            $params = [];
            
            if(!empty($dateFrom)) {
                $sql .= " AND v.visit_date >= ?";
                $params[] = $dateFrom;
            }
            if(!empty($dateTo)) {
                $sql .= " AND v.visit_date <= ?";
                $params[] = $dateTo;
            }
            
            if($institute !== 'all') {
                if($institute === 'Faculty') {
                    $sql .= " AND p.category = 'faculty'";
                } elseif($institute === 'Staff') {
                    $sql .= " AND p.category = 'staff'";
                } else {
                    $sql .= " AND p.institute = ?";
                    $params[] = $institute;
                }
            }
            
            $sql .= " ORDER BY v.visit_date DESC";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $reportData = $stmt->fetchAll();
            break;
    }
    
    jsonResponse(true, '', ['report' => $reportData]);
}

function getSettings() {
    global $db;
    
    $stmt = $db->query("SELECT setting_key, setting_value FROM system_settings");
    $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    jsonResponse(true, '', ['settings' => $settings]);
}

function saveSettings() {
    global $db;
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    foreach($data as $key => $value) {
        $stmt = $db->prepare("INSERT INTO system_settings (setting_key, setting_value) 
                              VALUES (?, ?) 
                              ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->execute([$key, $value, $value]);
    }
    
    logActivity($_SESSION['user_id'], 'update_settings', 'Updated system settings');
    jsonResponse(true, 'Settings saved successfully');
}
?>
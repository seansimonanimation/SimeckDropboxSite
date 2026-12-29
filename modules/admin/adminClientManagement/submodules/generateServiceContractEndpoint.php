<?php
// ── Generate Service Contract Endpoint ──
// Receives POST: clientEmail, effectiveDate, pocEmail, clientName, projectDescription, totalFees, paymentMethod, updateMeetingFrequency, adminUsername, dateGenerated
// Returns: JSON with success status, fileName, downloadUrl

// Prevent direct access
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Direct access not allowed']);
    exit;
}

// Start output buffering to ensure pure JSON output
while (ob_get_level()) {
    ob_end_clean();
}

// Set JSON header
header('Content-Type: application/json');

// Include required libraries
include_once __DIR__ . '/../..//db.php';

// Verify user is admin or artist
$role = $_SESSION['tempRole'] ?? $_SESSION['role'] ?? '';
$allowedRoles = ['admin', 'artist'];
if (!in_array($role, $allowedRoles)) {
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit;
}

// Validate required fields
$requiredFields = ['clientEmail', 'effectiveDate', 'pocEmail', 'clientName', 'projectDescription', 'totalFees', 'paymentMethod', 'updateMeetingFrequency'];
foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(['success' => false, 'error' => "Missing required field: $field"]);
        exit;
    }
}

// Prepare data
$data = [
    'effectiveDate'          => $_POST['effectiveDate']          ?? '',
    'pocEmail'               => $_POST['pocEmail']               ?? '',
    'clientName'             => $_POST['clientName']             ?? '',
    'clientEmail'            => $_POST['clientEmail']            ?? '',
    'projectDescription'     => $_POST['projectDescription']     ?? '',
    'totalFees'              => $_POST['totalFees']              ?? '',
    'paymentMethod'          => $_POST['paymentMethod']          ?? '',
    'updateMeetingFrequency' => $_POST['updateMeetingFrequency'] ?? '',
    'adminUsername'          => $_POST['adminUsername']          ?? '',
    'dateGenerated'          => $_POST['dateGenerated']          ?? '',
];

// Generate the contract
$result = GenerateServiceContract($_POST['clientEmail'] ?? '', $data);

echo json_encode($result);
exit;

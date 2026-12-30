<?php
// ── Generate Service Contract Endpoint ──
// Receives POST: clientEmail, clientName, clientAddress, effectiveDate, pocEmail, pocSignature,
//                projectName, projectDescription, userTitle, totalFees, paymentMethod,
//                updateMeetingFrequency, adminUsername, dateGenerated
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

// ── Session + libraries (REQUIRED — the old file had none of these) ──
include_once __ROOT__ . '/libraries/session.php';                    // starts session + defines __ROOT__
include_once __ROOT__ . '/libraries/db.php';                         // DBConnect, PullDBValues
include_once __ROOT__ . '/libraries/tokenlib.php';                   // Generateb64EncodedDownloadLink
include_once __ROOT__ . '/libraries/clientManagement/adminClientManagementLib.php'; // GenerateServiceContract + helpers

// Verify user is admin or artist
$role = $_SESSION['tempRole'] ?? $_SESSION['role'] ?? '';
if (!in_array($role, ['admin', 'artist'])) {
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit;
}

// Validate required fields
$requiredFields = ['clientEmail','clientName','clientAddress','effectiveDate','pocEmail','pocSignature','projectName','projectDescription','userTitle','totalFees','paymentMethod','updateMeetingFrequency'];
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
    'pocSignature'           => $_POST['pocSignature']           ?? '',
    'clientName'             => $_POST['clientName']             ?? '',
    'clientEmail'            => $_POST['clientEmail']            ?? '',
    'clientAddress'          => $_POST['clientAddress']          ?? '',
    'projectName'            => $_POST['projectName']            ?? '',
    'projectDescription'     => $_POST['projectDescription']     ?? '',
    'userTitle'              => $_POST['userTitle']              ?? '',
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

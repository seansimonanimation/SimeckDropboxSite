<?php
// ── Generate Service Contract Endpoint ──
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Direct access not allowed']);
    exit;
}
while (ob_get_level()) { ob_end_clean(); }
header('Content-Type: application/json');
// ── Bootstrap __ROOT__ — REQUIRED for standalone endpoints ──
// session.php is what defines __ROOT__, but we can't include it without it first.
if (!defined('__ROOT__')) { define('__ROOT__', $_SERVER['DOCUMENT_ROOT']); }
include_once __ROOT__ . '/libraries/session.php';
include_once __ROOT__ . '/libraries/db.php';
include_once __ROOT__ . '/libraries/tokenlib.php';
include_once __ROOT__ . '/libraries/clientManagement/adminClientManagementLib.php';

SimeckDebugLog('ENDPOINT', 'ENTER tempRole=' . ($_SESSION['tempRole'] ?? 'null') . ' role=' . ($_SESSION['role'] ?? 'null') . ' POST=[' . implode(',', array_keys($_POST)) . ']');

$role = $_SESSION['tempRole'] ?? $_SESSION['role'] ?? '';
if (!in_array($role, ['admin', 'artist'])) {
    SimeckDebugLog('ENDPOINT', 'DENIED role=' . $role);
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit;
}

$requiredFields = ['clientEmail','clientName','clientAddress','effectiveDate','pocEmail','pocSignature','projectName','projectDescription','userTitle','totalFees','paymentMethod','updateMeetingFrequency'];
foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        SimeckDebugLog('ENDPOINT', 'MISSING FIELD ' . $field);
        echo json_encode(['success' => false, 'error' => "Missing required field: $field"]);
        exit;
    }
}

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

$result = GenerateServiceContract($_POST['clientEmail'] ?? '', $data);
SimeckDebugLog('ENDPOINT', 'RESULT ' . json_encode($result));
echo json_encode($result);
exit;

<?php
/**
 * documentFieldsEndpoint.php
 * ─────────────────────────────────────────────────────────────────────────
 * JSON CRUD for "Document Generator Options" (admin only).
 * All actions are POST and return the re-rendered list HTML so the client
 * can swap innerHTML without a full page reload.
 *
 *   add_parent    {nice_name}                    → {success, list_html, error?}
 *   delete_parent {token}                        → {success, list_html, error?}
 *   add_field     {parent, nice_name, data_type} → {success, fields_html, error?}
 *   delete_field  {id}                           → {success, fields_html, error?}
 */
if (!defined('__ROOT__')) { define('__ROOT__', $_SERVER['DOCUMENT_ROOT']); }
include_once __ROOT__ . '/libraries/session.php';
include_once __ROOT__ . '/libraries/db.php';
include_once __ROOT__ . '/libraries/documentFieldsLib.php';

header('Content-Type: application/json');

// Admin-only guard
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Forbidden.']);
    exit;
}

$pdo = DBConnect();
$action = $_REQUEST['action'] ?? '';

try {
    if ($action === 'add_parent') {
        $res = addTopLevelDocType($pdo, trim($_POST['nice_name'] ?? ''), trim($_POST['doc_token'] ?? ''));
        $res['list_html'] = RenderParentListHTML($pdo);
        echo json_encode($res);
        exit;
    }

    if ($action === 'delete_parent') {
        $res = deleteTopLevelDocType($pdo, trim($_POST['token'] ?? ''));
        $res['list_html'] = RenderParentListHTML($pdo);
        echo json_encode($res);
        exit;
    }

    if ($action === 'add_field') {
        $parent = trim($_POST['parent'] ?? '');
        $res = addChildField($pdo, $parent, trim($_POST['nice_name'] ?? ''), trim($_POST['data_type'] ?? ''), trim($_POST['doc_token'] ?? ''));
        $res['fields_html'] = ($res['success'] && $parent !== '') ? RenderFieldListHTML($pdo, $parent) : '';
        echo json_encode($res);
        exit;
    }

    if ($action === 'delete_field') {
        $id = (int)($_POST['id'] ?? 0);
        // Capture the parent BEFORE deleting (needed to re-render the island list)
        $stmt = $pdo->prepare("SELECT ParentDocumentType FROM documentfields WHERE id = ? AND DataType <> " . $pdo->quote(DOC_TOPLEVEL_DATA_TYPE));
        $stmt->execute([$id]);
        $parent = $stmt->fetchColumn();

        $res = deleteChildField($pdo, $id);
        $res['fields_html'] = ($res['success'] && $parent) ? RenderFieldListHTML($pdo, $parent) : '';
        echo json_encode($res);
        exit;
    }

    if ($action === 'get_island') {
        $parent = trim($_POST['parent'] ?? '');
        if ($parent === '') {
            echo json_encode(['success' => false, 'error' => 'No document type specified.']);
            exit;
        }
        $stmt = $pdo->prepare("SELECT NiceName FROM documentfields WHERE DataType = " . $pdo->quote(DOC_TOPLEVEL_DATA_TYPE) . " AND DocToken = ?");
        $stmt->execute([$parent]);
        $niceName = $stmt->fetchColumn();
        if (!$niceName) {
            echo json_encode(['success' => false, 'error' => 'Unknown document type.']);
            exit;
        }
        echo json_encode(['success' => true, 'island_html' => BuildDocumentFieldsIsland($pdo, $parent, $niceName)]);
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Unknown action.']);
    exit;                       // ← this exit is what was missing

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}


<?php
/**
 * documentFieldsLib.php
 * ─────────────────────────────────────────────────────────────────────────
 * Two-level CRUD for "Document Generator Options" (admin only).
 *
 *   Level 1 — TopLevel document types   (rows where DataType = 'TopLevel')
 *   Level 2 — their child fields        (rows where ParentDocumentType = the parent's DocToken)
 *
 * Column conventions (schema.sql):
 *   DocToken           varchar(50), UPPERCASE tokens, e.g. CLIENTSERVICECONTRACT
 *   ParentDocumentType enum,         UPPERCASE; toplevel sentinel = 'TOPLEVEL'
 *   DataType           enum,         CamelCase: TopLevel|SingleLine|MultiLine|Number|Address|DateTime|PhpVar
 */

if (!defined('__DOC_FIELDS_LIB_LOADED__')) {
    define('__DOC_FIELDS_LIB_LOADED__', true);
    include_once __ROOT__ . '/libraries/db.php';
    include_once __ROOT__ . '/libraries/floatingIslandLib.php'; // SpawnFloatingIsland()
}

// ─── Fixed markers (match the DB) ─────────────────────────────────────────
const DOC_TOPLEVEL_DATA_TYPE = 'TopLevel';   // DataType marker for top-level rows (CamelCase)
const DOC_TOPLEVEL_SENTINEL  = 'TOPLEVEL';   // ParentDocumentType value a toplevel row stores (UPPERCASE)

// Allowed child DataType values → human labels (CamelCase, per schema)
const DOC_FIELD_TYPES = [
    'SingleLine' => 'Single Line',
    'MultiLine'  => 'Multi Line',
    'Number'     => 'Number',
    'Address'    => 'Address',
    'DateTime'   => 'Date / Time',
    'PhpVar'     => 'PHP Variable',
];


/* ═══════════════════════════ DATA ACCESS ═══════════════════════════ */

/** @return array[] TopLevel document types: id, NiceName, DocToken */
function getTopLevelDocTypes(PDO $pdo): array
{
    $sql = "SELECT id, NiceName, DocToken
            FROM documentfields
            WHERE DataType = " . $pdo->quote(DOC_TOPLEVEL_DATA_TYPE) . "
            ORDER BY NiceName ASC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

/** @return array[] Child fields for a parent: id, NiceName, DocToken, DataType */
function getChildFields(PDO $pdo, string $parentToken): array
{
    $sql = "SELECT id, NiceName, DocToken, DataType
            FROM documentfields
            WHERE ParentDocumentType = ?
              AND DataType <> " . $pdo->quote(DOC_TOPLEVEL_DATA_TYPE) . "
            ORDER BY NiceName ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$parentToken]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/** Derive an UPPERCASE token from a display name. "Artist Contract" → ARTISTCONTRACT */
function deriveDocToken(string $name): string
{
    $t = preg_replace('/[^A-Za-z0-9]/', '', $name) ?? '';
    $t = strtoupper($t);
    return $t === '' ? 'FIELD' : $t;
}

/**
 * Ensure $token is a valid value of the $table.$column ENUM.
 * If missing, ALTER the column to append it (preserving charset/collation/nullability).
 * No-op if already present. Requires ALTER privilege.
 */
function ensureEnumValue(PDO $pdo, string $table, string $column, string $token): void
{
    $stmt = $pdo->prepare(
        "SELECT COLUMN_TYPE, CHARACTER_SET_NAME, COLLATION_NAME, IS_NULLABLE, COLUMN_DEFAULT
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?"
    );
    $stmt->execute([$table, $column]);
    $col = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$col) throw new RuntimeException("Column $table.$column not found.");
    $type = $col['COLUMN_TYPE'] ?? '';
    if (stripos($type, 'enum(') !== 0) throw new RuntimeException("Column $column is not an ENUM.");

    // Parse existing enum values
    $inner  = trim(substr($type, 5, -1));              // strip "enum(" and trailing ")"
    $values = array_map(fn($v) => trim($v, " \t\n\r\0\x0B'"), explode(',', $inner));

    if (in_array($token, $values, true)) return;       // already present — nothing to do
    $values[] = $token;

    $enum    = 'ENUM(' . implode(',', array_map(fn($v) => "'" . str_replace("'", "''", $v) . "'", $values)) . ')';
    $charset = !empty($col['CHARACTER_SET_NAME']) ? ' CHARACTER SET ' . $col['CHARACTER_SET_NAME'] : '';
    $collate = !empty($col['COLLATION_NAME'])     ? ' COLLATE ' . $col['COLLATION_NAME'] : '';
    $null    = ($col['IS_NULLABLE'] === 'YES') ? 'NULL' : 'NOT NULL';
    $default = '';
    if ($col['IS_NULLABLE'] === 'YES') {
        $cd = $col['COLUMN_DEFAULT'] ?? null;
        $default = ($cd === null || $cd === '') ? ' DEFAULT NULL' : ' DEFAULT ' . $cd;
    }

    $pdo->exec("ALTER TABLE `$table` MODIFY COLUMN `$column` $enum$charset$collate $null$default");
}

/**
 * Remove $token from the $table.$column ENUM (mirror of ensureEnumValue).
 * No-op if the token is absent, or if removing it would leave an empty enum.
 * Preserves charset/collation/nullability/default. Requires ALTER privilege.
 */
function removeEnumValue(PDO $pdo, string $table, string $column, string $token): void
{
    $token = strtoupper($token);
    $stmt = $pdo->prepare(
        "SELECT COLUMN_TYPE, CHARACTER_SET_NAME, COLLATION_NAME, IS_NULLABLE, COLUMN_DEFAULT
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?"
    );
    $stmt->execute([$table, $column]);
    $col = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$col) return;
    $type = $col['COLUMN_TYPE'] ?? '';
    if (stripos($type, 'enum(') !== 0) return;

    $inner  = trim(substr($type, 5, -1));
    $values = array_map(fn($v) => trim($v, " \t\n\r\0\x0B'"), explode(',', $inner));

    $newValues = array_values(array_filter($values, fn($v) => $v !== $token));

    if (count($newValues) === count($values)) return;   // token not present — nothing to do
    if (count($newValues) === 0) return;                 // would leave an empty enum — bail

    $enum    = 'ENUM(' . implode(',', array_map(fn($v) => "'" . str_replace("'", "''", $v) . "'", $newValues)) . ')';
    $charset = !empty($col['CHARACTER_SET_NAME']) ? ' CHARACTER SET ' . $col['CHARACTER_SET_NAME'] : '';
    $collate = !empty($col['COLLATION_NAME'])     ? ' COLLATE ' . $col['COLLATION_NAME'] : '';
    $null    = ($col['IS_NULLABLE'] === 'YES') ? 'NULL' : 'NOT NULL';
    $default = '';
    if ($col['IS_NULLABLE'] === 'YES') {
        $cd = $col['COLUMN_DEFAULT'] ?? null;
        $default = ($cd === null || $cd === '') ? ' DEFAULT NULL' : ' DEFAULT ' . $cd;
    }

    $pdo->exec("ALTER TABLE `$table` MODIFY COLUMN `$column` $enum$charset$collate $null$default");
}


/** Sentinel ParentDocumentType for a toplevel row — read from existing data if present, else default. */
function getToplevelSentinel(PDO $pdo): string
{
    $sql = "SELECT ParentDocumentType FROM documentfields
            WHERE DataType = " . $pdo->quote(DOC_TOPLEVEL_DATA_TYPE) . "
              AND ParentDocumentType IS NOT NULL
            ORDER BY id ASC LIMIT 1";
    $v = $pdo->query($sql)->fetchColumn();
    return ($v !== false && $v !== '') ? $v : DOC_TOPLEVEL_SENTINEL;
}


/* ═══════════════════════════ MUTATIONS ═══════════════════════════ */

/** Add a TopLevel document type. Returns ['success'=>bool, 'error'?, 'token'?] */
function addTopLevelDocType(PDO $pdo, string $niceName, string $docToken = ''): array
{
    $niceName = trim($niceName);
    if ($niceName === '') return ['success' => false, 'error' => 'Please enter a name.'];

    $token = ($docToken !== '')
        ? strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $docToken))
        : deriveDocToken($niceName);
    if ($token === '' || $token === 'FIELD')
        return ['success' => false, 'error' => 'Could not derive a valid token from that name.'];

    // Uniqueness among toplevel tokens
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM documentfields WHERE DataType = " . $pdo->quote(DOC_TOPLEVEL_DATA_TYPE) . " AND DocToken = ?");
    $stmt->execute([$token]);
    if ((int)$stmt->fetchColumn() > 0)
        return ['success' => false, 'error' => "A document type with token $token already exists."];

    // Expand the ParentDocumentType enum so children can reference this token (needs ALTER privilege).
    try {
        ensureEnumValue($pdo, 'documentfields', 'ParentDocumentType', $token);
    } catch (Throwable $e) {
        return ['success' => false, 'error' => 'Could not update the database (enum expansion): ' . $e->getMessage()];
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO documentfields (NiceName, DocToken, ParentDocumentType, DataType) VALUES (?, ?, ?, ?)");
        $stmt->execute([$niceName, $token, getToplevelSentinel($pdo), DOC_TOPLEVEL_DATA_TYPE]);
        return ['success' => true, 'token' => $token];
    } catch (Throwable $e) {
        return ['success' => false, 'error' => 'Insert failed: ' . $e->getMessage()];
    }
}

/** Delete a TopLevel document type AND all of its child fields (cascade), then shrink the enum. */
function deleteTopLevelDocType(PDO $pdo, string $docToken): array
{
    $docToken = trim($docToken);
    if ($docToken === '') return ['success' => false, 'error' => 'Missing token.'];

    try {
        // 1) every child field that references this parent
        $stmt = $pdo->prepare("DELETE FROM documentfields WHERE ParentDocumentType = ? AND DataType <> " . $pdo->quote(DOC_TOPLEVEL_DATA_TYPE));
        $stmt->execute([$docToken]);
        // 2) the toplevel row itself
        $stmt = $pdo->prepare("DELETE FROM documentfields WHERE DataType = " . $pdo->quote(DOC_TOPLEVEL_DATA_TYPE) . " AND DocToken = ?");
        $stmt->execute([$docToken]);
    } catch (Throwable $e) {
        return ['success' => false, 'error' => 'Delete failed: ' . $e->getMessage()];
    }

    // 3) nothing references the token anymore — shrink the ParentDocumentType enum (needs ALTER privilege)
    try {
        removeEnumValue($pdo, 'documentfields', 'ParentDocumentType', $docToken);
    } catch (Throwable $e) {
        // Non-fatal: the rows are already gone; a leftover enum value is harmless.
    }

    return ['success' => true];
}


/** Add a child field under a parent. Returns ['success'=>bool, 'error'?, 'token'?] */
function addChildField(PDO $pdo, string $parentToken, string $niceName, string $dataType, string $docToken = ''): array
{
    $niceName = trim($niceName);
    if ($niceName === '') return ['success' => false, 'error' => 'Please enter a field name.'];
    if (!array_key_exists($dataType, DOC_FIELD_TYPES)) return ['success' => false, 'error' => 'Invalid field type.'];

    // Parent must exist
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM documentfields WHERE DataType = " . $pdo->quote(DOC_TOPLEVEL_DATA_TYPE) . " AND DocToken = ?");
    $stmt->execute([$parentToken]);
    if ((int)$stmt->fetchColumn() === 0) return ['success' => false, 'error' => 'Parent document type not found.'];

    $token = ($docToken !== '')
        ? strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $docToken))
        : deriveDocToken($niceName);
    if ($token === '' || $token === 'FIELD')
        return ['success' => false, 'error' => 'Could not derive a valid token from that name.'];

    // Safety net: make sure the parent token is a valid enum value (usually already is).
    try {
        ensureEnumValue($pdo, 'documentfields', 'ParentDocumentType', $parentToken);
    } catch (Throwable $e) {
        return ['success' => false, 'error' => 'Could not update the database: ' . $e->getMessage()];
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO documentfields (NiceName, DocToken, ParentDocumentType, DataType) VALUES (?, ?, ?, ?)");
        $stmt->execute([$niceName, $token, $parentToken, $dataType]);
        return ['success' => true, 'token' => $token];
    } catch (Throwable $e) {
        return ['success' => false, 'error' => 'Insert failed: ' . $e->getMessage()];
    }
}

/** Delete a single child field by id (never a toplevel row). */
function deleteChildField(PDO $pdo, int $id): array
{
    if ($id <= 0) return ['success' => false, 'error' => 'Invalid id.'];
    try {
        $stmt = $pdo->prepare("DELETE FROM documentfields WHERE id = ? AND DataType <> " . $pdo->quote(DOC_TOPLEVEL_DATA_TYPE));
        $stmt->execute([$id]);
        return ['success' => true];
    } catch (Throwable $e) {
        return ['success' => false, 'error' => 'Delete failed: ' . $e->getMessage()];
    }
}


/* ═══════════════════════════ HTML RENDERERS ═══════════════════════════ */

/** HTML for the card's list of top-level document types. */
function RenderParentListHTML(PDO $pdo): string
{
    $types = getTopLevelDocTypes($pdo);
    if (empty($types)) {
        return '<p class="docgen-empty">No document types yet. Add one below.</p>';
    }
    $html = '';
    foreach ($types as $t) {
        $name  = htmlspecialchars($t['NiceName'], ENT_QUOTES, 'UTF-8');
        $token = htmlspecialchars($t['DocToken'], ENT_QUOTES, 'UTF-8');
        $html .= '<div class="docgen-parent-row">'
              .   '<button type="button" class="docgen-parent-open" data-token="' . $token . '" data-name="' . $name . '">'
              .       '<span class="docgen-parent-name">' . $name . '</span> '
              .       '<span class="docgen-parent-token" title="DocToken">' . $token . '</span>'
              .   '</button>'
              .   '<button type="button" class="docgen-parent-delete" data-token="' . $token . '" data-name="' . $name . '" title="Delete (removes all its fields)" aria-label="Delete ' . $name . '">&#10006;</button>'
              . '</div>';
    }
    return $html;
}

/** HTML for the list of a parent's child fields (island body). */
function RenderFieldListHTML(PDO $pdo, string $parentToken): string
{
    $fields = getChildFields($pdo, $parentToken);
    if (empty($fields)) {
        return '<p class="docgen-empty">No fields yet for this document type. Add one below.</p>';
    }
    $html = '';
    foreach ($fields as $f) {
        $name   = htmlspecialchars($f['NiceName'], ENT_QUOTES, 'UTF-8');
        $token  = htmlspecialchars($f['DocToken'], ENT_QUOTES, 'UTF-8');
        $label  = DOC_FIELD_TYPES[$f['DataType']] ?? htmlspecialchars($f['DataType']);
        $html .= '<div class="docgen-field-row">'
              .   '<span class="docgen-field-name">' . $name . '</span>'
              .   '<span class="docgen-field-type">' . htmlspecialchars($label) . '</span>'
              .   '<span class="docgen-field-token" title="DocToken">' . $token . '</span>'
              .   '<button type="button" class="docgen-field-delete" data-id="' . (int)$f['id'] . '" title="Remove" aria-label="Remove ' . $name . '">&#10006;</button>'
              . '</div>';
    }
    return $html;
}

/**
 * Build the full floating island (list + add-form + inline JS) for a parent's fields.
 * Mirrors LoadCommentsIsland(): returns a SpawnFloatingIsland(...) HTML string.
 */
function BuildDocumentFieldsIsland(PDO $pdo, string $parentToken, string $niceName): string
{
    $uid      = 'fi-docgen-' . md5($parentToken);
    $listHtml = RenderFieldListHTML($pdo, $parentToken);

    $options = '';
    foreach (DOC_FIELD_TYPES as $value => $label) {
        $options .= '<option value="' . htmlspecialchars($value) . '">' . htmlspecialchars($label) . '</option>';
    }

    $safeToken = htmlspecialchars($parentToken, ENT_QUOTES, 'UTF-8');
    $body = <<<HTML
<div class="docgen-island" id="{$uid}" data-parent="{$safeToken}">
    <div class="docgen-field-list" id="{$uid}-list">
        {$listHtml}
    </div>
    <form class="docgen-addfield-form">
        <input type="text" name="nice_name" class="module-input" placeholder="Field name (e.g. Client Name)" required>
        <select name="data_type" class="module-input">{$options}</select>
        <button type="submit" class="module-button">Add Field</button>
    </form>
</div>
HTML;

    $js = <<<JS
<script>
(function () {
    var body = document.getElementById('{$uid}');
    if (!body) return;
    var parent = body.getAttribute('data-parent');
    var listEl = body.querySelector('#{$uid}-list');
    var form   = body.querySelector('.docgen-addfield-form');
    var EP = 'libraries/endpoints/documentFieldsEndpoint.php';

    // Add a field
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var name = form.querySelector('input[name=nice_name]').value.trim();
        var type = form.querySelector('select[name=data_type]').value;
        if (!name) return;
        Helpers.post(EP, { action: 'add_field', parent: parent, nice_name: name, data_type: type })
            .then(function (r) {
                if (r.success) { listEl.innerHTML = r.fields_html; form.reset(); }
                else { Helpers.alertIsland('Add failed', r.error || 'Unknown error', 'error'); }
            })
            .catch(function (err) { Helpers.alertIsland('Add failed', err.message, 'error'); });
    });

    // Remove a field (event-delegated so it survives innerHTML swaps)
    listEl.addEventListener('click', function (e) {
        var btn = e.target.closest('.docgen-field-delete');
        if (!btn) return;
        var id = btn.getAttribute('data-id');
        Helpers.confirm('Remove this field?')
            .then(function (ok) {
                if (!ok) return;
                Helpers.post(EP, { action: 'delete_field', id: id })
                    .then(function (r) { if (r.success) listEl.innerHTML = r.fields_html; })
                    .catch(function (err) { Helpers.alertIsland('Remove failed', err.message, 'error'); });
            });
    });
})();
</script>
JS;

    return SpawnFloatingIsland($body . $js, 'Fields — ' . $niceName);
}

<?php
include_once __DIR__ .'/../session.php';
include_once __ROOT__ . '/libraries/sharedlib.php';
include_once __ROOT__ . '/download.php';

function GenerateClientCards(){
    if(isset($_GET['searchClient'])){
        $clients = GetSearchedClient($_GET['searchClient']);
    } else {
        $clients = GetAllClients();
    }
    foreach($clients as $client){
        echo '<div class="module-card module-card--span-2">';
        echo '<table class="client-edit-table">';
        echo '<tbody>';

        // Row: Email
        echo '<tr>';
        echo '<td class="client-label">Email</td>';
        echo '<td><input class="client-editable" type="email" data-email="' . htmlspecialchars($client['username']) . '" data-field="username" value="' . htmlspecialchars($client['username']) . '" /></td>';
        echo '</tr>';

        // Row: First Name
        echo '<tr>';
        echo '<td class="client-label">First Name</td>';
        echo '<td><input class="client-editable" type="text" data-email="' . htmlspecialchars($client['username']) . '" data-field="firstname" value="' . htmlspecialchars($client['firstname']) . '" /></td>';
        echo '</tr>';

        // Row: Last Name
        echo '<tr>';
        echo '<td class="client-label">Last Name</td>';
        echo '<td><input class="client-editable" type="text" data-email="' . htmlspecialchars($client['username']) . '" data-field="lastname" value="' . htmlspecialchars($client['lastname']) . '" /></td>';
        echo '</tr>';

        // Row: Point Of Contact
        echo '<tr>';
        echo '<td class="client-label">Point Of Contact</td>';
        echo '<td><select class="client-editable" data-email="' . htmlspecialchars($client['username']) . '" data-field="point_of_contact">';
        $allArtists = GetAllArtists();
        foreach($allArtists as $artist){
            $selected = ($artist['username'] === $client['point_of_contact']) ? ' selected' : '';
            echo '<option value="' . htmlspecialchars($artist['username']) . '"' . $selected . '>' . htmlspecialchars(GetArtistNicknameAndLegalName($artist)) . '</option>';
        }

        echo '</select></td>';
        echo '</tr>';


        // Row: Outstanding Balance
        echo '<tr>';
        echo '<td class="client-label">Outstanding Balance</td>';
        echo '<td><input class="client-editable" type="number" step="0.01" data-email="' . htmlspecialchars($client['username']) . '" data-field="outstandingBalance" value="' . htmlspecialchars($client['outstandingBalance']) . '" /></td>';
        echo '</tr>';

        // Row: Lock Override Tokens (NEW)
        echo '<tr>';
        echo '<td class="client-label">Lock Override Tokens</td>';
        echo '<td><input class="client-editable" type="number" data-email="' . htmlspecialchars($client['username']) . '" data-field="lock_overrides" value="' . (int)($client['lock_overrides'] ?? 0) . '" /></td>';
        echo '</tr>';

        // Row: Active (toggle)
        echo '<tr>';
        echo '<td class="client-label">Active</td>';
        echo '<td><a href="#" class="toggle-client-status" data-email="' . htmlspecialchars($client['username']) . '" data-active="' . (int)$client['active'] . '"><h1>' . ($client['active'] ? '✅' : '❌') . '</h1></a></td>';
        echo '</tr>';

        // Row: Projects
        echo '<tr>';
        echo '<td class="client-label" style="vertical-align:top;">Projects</td>';
        echo '<td>' . FetchClientProjectAssignments($client['username'], $client['project_assignments']) . '</td>';
        echo '</tr>';

        // Row: Documents
        echo '<tr>';
        echo '<td class="client-label" style="vertical-align:top;">Documents</td>';
        echo '<td>' . DisplayClientDocuments($client['username'], $client['firstname'], $client['lastname']) . '</td>';
        echo '</tr>';

        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    }
}

function GetAllClients(){
    return PullDBValues("*", "clients", 1, 1);
}


function GetSearchedClient($searchterm){
    $pdo = DBConnect();
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE username LIKE ? OR firstname LIKE ? OR lastname LIKE ?");
    $likeTerm = '%' . $searchterm . '%';
    $stmt->execute([$likeTerm, $likeTerm, $likeTerm]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function GetAllClientProjectList(){
    return PullDBValues("project_name, pid", "projects", 1, 1, "AND pid LIKE 'c%'");
}


function GetAllProjectsForDropdown(){
    $pdo = DBConnect();
    $stmt = $pdo->prepare("SELECT project_name, pid FROM projects");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function CreateNewClient($username, $firstname, $lastname, $PoC, $pid){
    $pdo = DBConnect();
    $stmt = $pdo->prepare("INSERT INTO clients (username, firstname, lastname, point_of_contact, project_assignments) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$username, $firstname, $lastname, $PoC, $pid]);
    RefreshPortal();
}

function GetPoCName($username){
    $rows = PullDBValues("firstname, lastname, nickname", "artists", "username", $username);
    $artist = $rows[0] ?? null;
    return $artist ? GetArtistNicknameAndLegalName($artist) : 'Unknown';
}



function GetAllArtists(){
    return PullDBValues("username, firstname, lastname, nickname", "artists", 1, 1);
}



/**
 * Universal field updater for client records.
 * Called when an admin edits any field in the client card.
 */
function UpdateClientField($email, $field, $value){
    $allowedFields = ['username', 'firstname', 'lastname', 'point_of_contact', 'outstandingBalance', 'lock_overrides'];
    if(!in_array($field, $allowedFields)){
        return;
    }
    $pdo = DBConnect();
    // Sanitize field name (whitelist already checked, but use backticks for safety)
    $sql = "UPDATE clients SET `$field` = ? WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$value, $email]);
    RefreshPortal();
}

function ToggleClientActive($email){
    $client = PullDBValues("active", "clients", "username", $email)[0] ?? null;
    if($client){
        $pdo = DBConnect();
        $newActive = $client['active'] ? 0 : 1;
        $stmt = $pdo->prepare("UPDATE clients SET active = ? WHERE username = ?");
        $stmt->execute([$newActive, $email]);
    }
    RefreshPortal();
}

// ── Document Management ──

function SelectClientDocuments($email){
    return PullDBValues("uploadID, filepath, uploaded_by, upload_time", "clientdocuments", "owner", $email);
}


function DisplayClientDocuments($email, $firstname, $lastname){

    $documents = SelectClientDocuments($email);
    $html = '<div class="client-documents-list">';
    foreach($documents as $doc){
        $html .= '<div class="client-document-item">';
        $b64 = Generateb64EncodedDownloadLink($email, $doc['uploadID']);
        $html .= '<a href="download.php?download=' . urlencode($b64) . '">' . htmlspecialchars(basename($doc['filepath'])) . '</a>';
        $html .= ' <a href="#" class="delete-client-document" data-doc-id="' . $doc['uploadID'] . '">❌</a>';
        $html .= '</div>';
    }
    // Upload button
    $html .= '<button class="upload-file-button" data-client-id="' . htmlspecialchars($email) . '">+ Upload Document</button>';
    // Document Wizard button
    $html .= '<button class="document-wizard-button" 
        data-client-id="' . htmlspecialchars($email) . '" 
        data-firstname="' . htmlspecialchars($firstname) . '" 
        data-lastname="' . htmlspecialchars($lastname) . '">Document Wizard</button>';
    $html .= '</div>';

    return $html;
}

function UploadClientDocument($clientEmail, $firstname, $lastname, $file){
    $owner = $clientEmail;
    $folder_path = '/files/Corporate/ClientDocuments/' . $lastname . ', ' . $firstname . '/';
    $file_path = $folder_path . $file['name'];
    $systemFilePath = __ROOT__ . $file_path;
    $uploaded_by = $_SESSION['username'];
    $upload_time = date('Y-m-d H:i:s');

    $dir = dirname($systemFilePath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    if (!move_uploaded_file($file['tmp_name'], $systemFilePath)) {
        return false;
    }
    $pdo = DBConnect();
    $stmt = $pdo->prepare("INSERT INTO clientdocuments (owner, filepath, uploaded_by, upload_time) VALUES (?, ?, ?, ?)");
    $stmt->execute([$owner, $file_path, $uploaded_by, $upload_time]);
    RefreshPortal();
}

function DeleteClientDocument($docID){
    $pdo = DBConnect();
    $stmt = $pdo->prepare("SELECT filepath FROM clientdocuments WHERE uploadID = ?");
    $stmt->execute([$docID]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if($result){
        $filePath = __ROOT__ . $result['filepath'];
        if(file_exists($filePath)){
            unlink($filePath);
        }
    }
    $stmt = $pdo->prepare("DELETE FROM clientdocuments WHERE uploadID = ?");
    $stmt->execute([$docID]);
    RefreshPortal();
}

// ── Project Assignment Management ──

function FetchClientProjectAssignments($email, $projectAssignmentStr){
    $projectArr = empty($projectAssignmentStr) ? [] : explode(",", $projectAssignmentStr);

    // Get all projects
    $allProjects = GetAllClientProjectList();
    $output = [];

    // Dropdown for adding projects
    $dropdown = '<select onchange="addClientProject(\'' . $email . '\', this.value)">';
    $dropdown .= '<option value="">-- Add project --</option>';
    $availableCount = 0;
    foreach ($allProjects as $proj) {
        if (!in_array($proj['pid'], $projectArr)) {
            $dropdown .= '<option value="' . $proj['pid'] . '">' . $proj['pid'] . '_' . $proj['project_name'] . '</option>';
            $availableCount++;
        }
    }
    $dropdown .= '</select>';

    if ($availableCount > 0) {
        $output[] = $dropdown;
    } else {
        $output[] = 'All projects assigned';
    }

    // Existing assignments
    if (!empty($projectAssignmentStr)) {
        $pdo = DBConnect();
        $placeholders = implode(",", array_fill(0, count($projectArr), "?"));
        $stmt = $pdo->prepare("SELECT pid, project_name FROM projects WHERE pid IN ($placeholders)");
        $stmt->execute($projectArr);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($results as $row) {
            $output[] = $row['pid'] . '_' . $row['project_name']
                . ' <a href="#" data-email="' . $email . '" data-pid="' . $row['pid'] . '" onclick="removeClientProject(\'' . $email . '\', \'' . $row['pid'] . '\'); return false;">❌</a>';
        }
    } else {
        $output[] = 'No projects assigned';
    }

    return implode("<br>", $output);
}

function AddClientToProject($email, $pid){
    $result = PullDBValues("project_assignments", "clients", "username", $email)[0] ?? null;
    if($result){
        $pdo = DBConnect();
        $projectArr = empty($result['project_assignments']) ? [] : explode(",", $result['project_assignments']);
        if(!in_array($pid, $projectArr)){
            $projectArr[] = $pid;
        }
        $newStr = implode(",", $projectArr);
        $stmt = $pdo->prepare("UPDATE clients SET project_assignments = ? WHERE username = ?");
        $stmt->execute([$newStr, $email]);
    }
    RefreshPortal();
}

function RemoveClientFromProject($email, $pid){
    
    $result = PullDBValues("project_assignments", "clients", "username", $email)[0] ?? null;
    if($result){
        $pdo = DBConnect();
        $projectArr = explode(",", $result['project_assignments']);
        if(($key = array_search($pid, $projectArr)) !== false){
            unset($projectArr[$key]);
        }
        $newStr = implode(",", $projectArr);
        $stmt = $pdo->prepare("UPDATE clients SET project_assignments = ? WHERE username = ?");
        $stmt->execute([$newStr, $email]);
    }
    RefreshPortal();
}

/**
 * Client-facing document list (full page)
 */
function DisplayClientDocumentsClient($email){
    $documents = SelectClientDocuments($email);
    if(empty($documents)){
        return '<p>No documents uploaded yet.</p>';
    }
    $html = '<table class="module-table" style="width:100%; border-collapse: collapse;">';
    $html .= '<thead><tr>';
    $html .= '<th>Document</th>';
    $html .= '<th>Uploaded By</th>';
    $html .= '<th>Date</th>';
    $html .= '</tr></thead><tbody>';
    foreach($documents as $doc){
        $b64 = Generateb64EncodedDownloadLink($email, $doc['uploadID']);
        $html .= '<tr>';
        $html .= '<td><a href="download.php?download=' . urlencode($b64) . '">' . htmlspecialchars(basename($doc['filepath'])) . '</a></td>';
        $html .= '<td>' . htmlspecialchars($doc['uploaded_by'] ?? '—') . '</td>';
        $html .= '<td>' . htmlspecialchars(date('M j, Y g:i A', strtotime($doc['upload_time']))) . '</td>';
        $html .= '</tr>';
    }
    $html .= '</tbody></table>';
    return $html;
}
function LoadDocumentWizardIsland($clientEmail, $clientFirstname, $clientLastname) {
    $adminUsername = $_SESSION['username'] ?? '';
    $dateGenerated = date('Y-m-d H:i:s');

    ob_start();
    include __ROOT__ . '/modules/admin/adminClientManagement/submodules/documentWizard.php';
    $body = ob_get_clean();

    return SpawnFloatingIsland($body, 'Document Wizard');
}

function GenerateServiceContract($clientEmail, $data) {
    $firstname = '';
    $lastname  = '';

    // Look up client name for folder path
    $clientRow = PullDBValues("firstname, lastname", "clients", "username", $clientEmail)[0] ?? null;
    if ($clientRow) {
        $firstname = $clientRow['firstname'] ?? '';
        $lastname  = $clientRow['lastname']  ?? '';
    }

    $folderPath = '/files/Corporate/ClientDocuments/' . $lastname . ', ' . $firstname . '/';
    $fileName   = 'ServiceContract_' . str_replace('@', '_', $clientEmail) . '_' . date('Y-m-d') . '.pdf';
    $filePath   = $folderPath . $fileName;
    $systemFilePath = __ROOT__ . $filePath;

    $dir = dirname($systemFilePath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    // ── Template ──
    $templateDocx = __ROOT__ . '/files/Corporate/ClientDocuments/Templates/ClientContractTemplate.docx';
    if (!file_exists($templateDocx)) {
        return ['success' => false, 'error' => 'Contract template not found: ' . $templateDocx];
    }

    // ── Token map (all 14 template tokens → values) ──
    $effTs = strtotime($data['effectiveDate'] ?? '');
    $effectiveDateFormatted = ($effTs !== false) ? date('F j, Y', $effTs) : ($data['effectiveDate'] ?? '');

    $ts = strtotime($data['dateGenerated'] ?? '');
    if ($ts === false || ($ts > 0 && date('Y', $ts) < 2000)) {
        $ts = strtotime(str_replace(['MM','DD','YYYY'], ['m','d','Y'], $data['dateGenerated'] ?? ''));
    }
    $dateGeneratedFormatted = ($ts !== false) ? date('F j, Y', $ts) : ($data['dateGenerated'] ?? '');

    $fee = (float)($data['totalFees'] ?? 0);
    $feeFormatted = ($fee === 0.0) ? ($data['totalFees'] ?? '') : number_format($fee, 2);

    $tokenMap = [
        'CLIENTNAME'            => $data['clientName']            ?? '',
        'CLIENTEMAIL'           => $data['clientEmail']           ?? '',
        'CLIENTADDRESS'         => $data['clientAddress']         ?? '',
        'EFFECTIVEDATE'         => $effectiveDateFormatted,
        'POCEMAIL'              => $data['pocEmail']              ?? '',
        'POCSIGNATURE'          => $data['pocSignature']          ?? '',
        'PROJECTNAME'           => $data['projectName']           ?? '',
        'PROJECTDESCRIPTION'    => $data['projectDescription']    ?? '',
        'TOTALFEES'             => $feeFormatted,
        'PAYMENTMETHOD'         => $data['paymentMethod']         ?? '',
        'UPDATEMEETINGFREQUENCY'=> $data['updateMeetingFrequency'] ?? '',
        'USERNAME'              => $data['adminUsername']         ?? '',
        'USERTITLE'             => $data['userTitle']             ?? '',
        'DATEGENERATED'         => $dateGeneratedFormatted,
    ];

    $filledDocx = null;
    try {
        // 1) Token-fill the .docx (handles split runs), write a temp .docx
        $filledDocx = tempnam(sys_get_temp_dir(), 'simeck_docx_') . '.docx';
        FillDocxTokens($templateDocx, $tokenMap, $filledDocx);

        // 2) Convert filled .docx → PDF with LibreOffice headless
        $outDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'simeck_docx_out_' . substr(md5($filledDocx), 0, 8);
        if (!is_dir($outDir)) { mkdir($outDir, 0755, true); }
        $pdfTemp = ConvertDocxToPdf($filledDocx, $outDir);

        // 3) Move PDF into its final location (handles cross-device moves)
        if (!@rename($pdfTemp, $systemFilePath)) {
            copy($pdfTemp, $systemFilePath);
            @unlink($pdfTemp);
        }
        @unlink($filledDocx);
    } catch (\Throwable $e) {
        // Best-effort cleanup of any temp artifacts
        if ($filledDocx && file_exists($filledDocx)) { @unlink($filledDocx); }
        return ['success' => false, 'error' => 'Contract generation failed: ' . $e->getMessage()];
    }

    // ── Record it in clientdocuments ──
    $pdo = DBConnect();
    $stmt = $pdo->prepare("INSERT INTO clientdocuments (owner, filepath, uploaded_by, upload_time) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $clientEmail,
        $filePath,
        $_SESSION['username'] ?? 'admin',
        (!empty($data['dateGenerated']) ? $data['dateGenerated'] : date('Y-m-d H:i:s')),
    ]);
    $uploadID = $pdo->lastInsertId();

    return [
        'success' => true,
        'downloadUrl' => 'download.php?download=' . urlencode(Generateb64EncodedDownloadLink($clientEmail, $uploadID)),
        'fileName' => basename($filePath),
    ];
}

/* ============================================================
 * Service-contract helpers (LibreOffice headless pipeline)
 * ==========================================================*/

// Resolve the LibreOffice binary (Windows + Linux). Override with the
// LIBREOFFICE_BINARY constant or the SIMECK_LIBREOFFICE env var if auto-detect misses.
function ResolveLibreOfficeBinary() {
    if (defined('LIBREOFFICE_BINARY') && LIBREOFFICE_BINARY) {
        return LIBREOFFICE_BINARY;
    }
    $env = getenv('SIMECK_LIBREOFFICE');
    if ($env) { return $env; }

    $candidates = [];
    if (stripos(PHP_OS_FAMILY, 'WIN') === 0) {
        $candidates = [
            'C:\\Program Files\\LibreOffice\\program\\soffice.exe',
            'C:\\Program Files (x86)\\LibreOffice\\program\\soffice.exe',
        ];
    } else {
        $candidates = ['/usr/bin/soffice', '/usr/bin/libreoffice', '/usr/local/bin/soffice'];
    }
    foreach ($candidates as $c) {
        if (file_exists($c)) { return $c; }
    }
    // Fall back to PATH lookup
    $which = (stripos(PHP_OS_FAMILY, 'WIN') === 0) ? 'where' : 'which';
    foreach (['soffice', 'libreoffice'] as $bin) {
        $out = @shell_exec($which . ' ' . escapeshellarg($bin) . ' 2>nul');
        if ($out && trim($out) !== '') { return trim(explode("\n", $out)[0]); }
    }
    throw new RuntimeException('LibreOffice not found. Install it and/or set the LIBREOFFICE_BINARY constant.');
}

// Convert a .docx to .pdf using LibreOffice headless, with a hard timeout.
function ConvertDocxToPdf($docxPath, $outDir) {
    $binary = ResolveLibreOfficeBinary();
    $loProfile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lo_profile_' . substr(md5($docxPath), 0, 10);

    $cmd = escapeshellarg($binary)
         . ' --headless --norestore --convert-to pdf'
         . ' --outdir ' . escapeshellarg($outDir)
         . ' --env:UserInstallation=file:///' . str_replace('\\', '/', $loProfile)
         . ' ' . escapeshellarg($docxPath);

    $process = proc_open($cmd, [1 => ['pipe','w'], 2 => ['pipe','w']], $pipes);
    if (!is_resource($process)) {
        throw new RuntimeException('Could not start LibreOffice (proc_open failed).');
    }
    stream_set_blocking($pipes[1], false);
    stream_set_blocking($pipes[2], false);

    $timeout = 120;
    $start = microtime(true);
    $stdout = ''; $stderr = '';
    $running = true;
    while ($running) {
        $status = proc_get_status($process);
        if (!$status['running']) { $running = false; }
        else if ((microtime(true) - $start) > $timeout) {
            proc_terminate($process);
            throw new RuntimeException('LibreOffice timed out after ' . $timeout . 's. stderr: ' . $stderr);
        } else {
            $stdout .= stream_get_contents($pipes[1]);
            $stderr .= stream_get_contents($pipes[2]);
            usleep(50000);
        }
    }
    fclose($pipes[1]); fclose($pipes[2]);
    $exitCode = proc_close($process);

    $base = basename($docxPath, '.docx');
    $pdf = $outDir . DIRECTORY_SEPARATOR . $base . '.pdf';
    if (!file_exists($pdf)) { $pdf = $outDir . DIRECTORY_SEPARATOR . $base . '.docx.pdf'; }
    if (!file_exists($pdf)) {
        throw new RuntimeException('LibreOffice produced no PDF (exit ' . $exitCode . '). stderr: ' . $stderr);
    }
    return $pdf;
}

// Fill tokens in a .docx by rewriting word/document.xml, writing a new .docx.
function FillDocxTokens($templateDocx, $tokenMap, $filledDocxOut) {
    // Read the whole template zip into memory
    $srcZip = new ZipArchive();
    if ($srcZip->open($templateDocx) !== true) {
        throw new RuntimeException('Could not open template as a .docx (zip): ' . $templateDocx);
    }
    $members = [];
    for ($i = 0; $i < $srcZip->numFiles; $i++) {
        $name = $srcZip->getNameIndex($i);
        $members[$name] = $srcZip->getFromName($name);
    }
    $srcZip->close();

    $docKey = 'word/document.xml';
    if (!isset($members[$docKey]) || $members[$docKey] === false) {
        throw new RuntimeException('word/document.xml not found in template.');
    }

    $filledXml = FillTokensAcrossParagraphs($members[$docKey], $tokenMap);

    // Write a brand-new zip with the modified document.xml
    $outZip = new ZipArchive();
    if ($outZip->open($filledDocxOut, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException('Could not create filled .docx: ' . $filledDocxOut);
    }
    foreach ($members as $name => $content) {
        $newContent = ($name === $docKey) ? $filledXml : $content;
        $outZip->addFromString($name, $newContent);
    }
    $outZip->close();
}



// Token-fill across ALL <w:p> paragraphs (handles tokens split across <w:r> runs).
function FillTokensAcrossParagraphs($docXml, $tokenMap) {
    $prev = libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $dom->loadXML($docXml);
    foreach (libxml_get_errors() as $err) { /* non-fatal namespace warnings are OK */ }
    libxml_use_internal_errors($prev);

    $W_NS = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';
    $paragraphs = $dom->getElementsByTagNameNS($W_NS, 'p');
    $n = $paragraphs->length;
    for ($i = 0; $i < $n; $i++) {
        $para = $paragraphs->item($i);
        if (!$para) { continue; }
        $runs = $para->getElementsByTagNameNS($W_NS, 't');
        $count = $runs->length;
        if ($count === 0) { continue; }
        $textNodes = [];
        for ($j = 0; $j < $count; $j++) { $textNodes[] = $runs->item($j); }
        FillTokensInRuns($textNodes, $tokenMap);
    }
    return $dom->saveXML();
}

// Replaces [[TOKEN]] values inside a list of <w:t> nodes. The value is spliced
// into the FIRST run overlapping the token (preserves that run's formatting).
function FillTokensInRuns($textNodes, $tokenMap) {
    $texts = [];
    foreach ($textNodes as $node) { $texts[] = (string)$node->textContent; }
    $combined = implode('', $texts);

    foreach ($tokenMap as $token => $value) {
        $key = '[[[' . $token . ']]]';
        $pos = strpos($combined, $key);
        if ($pos === false) { continue; }
        if ($value === '' || $value === null) { $value = ''; }

        $start = $pos;
        $end   = $pos + strlen($key) - 1;

        $newTexts = array_fill(0, count($textNodes), '');
        $cursor = 0;
        $valuePlaced = false;
        foreach ($textNodes as $idx => $node) {
            $len = strlen($texts[$idx]);
            $segStart = $cursor;
            $segEnd   = $cursor + $len - 1;
            $before = ($segStart < $start) ? substr($texts[$idx], 0, $start - $segStart) : '';
            $after  = ($segEnd   > $end)   ? substr($texts[$idx], $end - $segStart + 1) : '';
            if (!$valuePlaced && $segStart <= $start && $segEnd >= $start) {
                $newTexts[$idx] = $before . $value . $after;
                $valuePlaced = true;
            } else {
                $newTexts[$idx] = $before . $after;
            }
            $cursor += $len;
        }
        foreach ($newTexts as $idx => $t) {
            $node = $textNodes[$idx];
            $node->textContent = $t;
            $node->setAttribute('xml:space', 'preserve');
        }
        $combined = implode('', $newTexts);
    }
}

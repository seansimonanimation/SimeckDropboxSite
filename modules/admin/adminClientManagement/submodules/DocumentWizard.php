<?php
/**
 * Document Wizard submodule — island body HTML only.
 * Receives: $clientEmail, $clientFirstname, $clientLastname, $adminUsername, $dateGenerated
 * No full page shell, no SpawnFloatingIsland() call.
 */
$clientNamePreFill = htmlspecialchars(($clientFirstname ?? '') . ' ' . ($clientLastname ?? ''));
$clientEmailValue  = htmlspecialchars($clientEmail ?? '');
$adminUsernameValue= htmlspecialchars($adminUsername ?? '');
$dateGeneratedValue= htmlspecialchars($dateGenerated ?? '');
?>

<style>
.dw-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 16px;
    border-bottom: 1px solid var(--color-border, #ccc);
    padding-bottom: 8px;
}
.dw-tab-btn {
    background: var(--color-bg-raised, #f0f0f0);
    border: 1px solid var(--color-border, #ccc);
    padding: 6px 12px;
    cursor: pointer;
    font-family: var(--font-sans, sans-serif);
    font-size: 0.88rem;
}
.dw-tab-btn.dw-tab-active {
    background: var(--color-bg, #fff);
    border-bottom: 2px solid var(--color-heading, #000);
    margin-bottom: -1px;
}
.dw-tab-panel {
    display: none;
    animation: dw-fadein 150ms ease;
}
.dw-tab-panel.show {
    display: block;
}

@keyframes dw-fadein {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
}
.dw-form-group {
    margin-bottom: 14px;
}
.dw-form-group label {
    display: block;
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 4px;
    color: var(--color-heading, #000);
}
.dw-form-group input[type="text"],
.dw-form-group input[type="email"],
.dw-form-group input[type="date"],
.dw-form-group input[type="number"],
.dw-form-group textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 8px 10px;
    border: 1px solid var(--color-border-bright, #999);
    border-radius: var(--radius-sm, 4px);
    background: var(--color-bg-raised, #f5f5f5);
    color: var(--color-text, #000);
    font-family: var(--font-sans, sans-serif);
    font-size: 0.88rem;
}
.dw-form-group textarea {
    height: 96px;
    resize: vertical;
}
.dw-form-group input[type="hidden"] {
    display: none;
}
.dw-btn-generate {
    background: var(--color-heading, #000);
    color: #fff;
    border: none;
    padding: 10px 20px;
    font-size: 0.9rem;
    cursor: pointer;
    border-radius: var(--radius-sm, 4px);
    font-weight: 600;
}
.dw-btn-generate:hover {
    opacity: 0.9;
}
.dw-status {
    margin-top: 12px;
    padding: 10px;
    border-radius: var(--radius-sm, 4px);
    font-size: 0.85rem;
    display: none;
}
.dw-status.success { background: #e8f5e9; color: #2e7d32; border: 1px solid #81c784; }
.dw-status.error { background: #ffebee; color: #c62828; border: 1px solid #e57373; }
.dw-download-link {
    display: inline-block;
    margin-top: 8px;
    color: var(--color-heading, #000);
    text-decoration: underline;
    cursor: pointer;
}
.dw-stub {
    color: var(--color-text-dim, #666);
    font-style: italic;
    padding: 20px;
    text-align: center;
}
</style>

<div class="dw-container">
    <div class="dw-tabs">
        <button type="button" class="dw-tab-btn dw-tab-active" data-target="dw-panel-service-contract">Service Contract</button>
        <button type="button" class="dw-tab-btn" data-target="dw-panel-addendum">Service Contract Addendum</button>
        <button type="button" class="dw-tab-btn" data-target="dw-panel-invoice">Invoice</button>
        <button type="button" class="dw-tab-btn" data-target="dw-panel-nda">NDA</button>
        <button type="button" class="dw-tab-btn" data-target="dw-panel-receipt">Receipt</button>
        <button type="button" class="dw-tab-btn" data-target="dw-panel-notices">Notices</button>
    </div>

    <!-- Service Contract -->
    <div id="dw-panel-service-contract" class="dw-tab-panel show">
        <form id="dw-service-contract-form" method="POST">
            <input type="hidden" name="action" value="generateServiceContract">
            <input type="hidden" name="clientEmail" value="<?= $clientEmailValue ?>">
            <input type="hidden" name="adminUsername" value="<?= $adminUsernameValue ?>">
            <input type="hidden" name="dateGenerated" value="<?= $dateGeneratedValue ?>">

            <div class="dw-form-group">
                <label>Client Name <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[CLIENTNAME]]])</span></label>
                <input type="text" name="clientName" value="<?= $clientNamePreFill ?>" required>
            </div>

            <div class="dw-form-group">
                <label>Client Email <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[CLIENTEMAIL]]])</span></label>
                <input type="email" name="clientEmail" value="<?= $clientEmailValue ?>" readonly>
            </div>
            <div class="dw-form-group">
                <label>Client Address <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[CLIENTADDRESS]]])</span></label>
                <textarea name="clientAddress" required></textarea>
            </div>
            <div class="dw-form-group">
                <label>Effective Date <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[EFFECTIVEDATE]]])</span></label>
                <input type="date" name="effectiveDate" required>
            </div>

            <div class="dw-form-group">
                <label>PoC Email <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[PoCEMAIL]]])</span></label>
                <input type="email" name="pocEmail" required>
            </div>
            <div class="dw-form-group">
                <label>PoC Signature (display name) <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[PoCSIGNATURE]]])</span></label>
                <input type="text" name="pocSignature" required>
            </div>
            <div class="dw-form-group">
                <label>Project Name <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[PROJECTNAME]]])</span></label>
                <input type="text" name="projectName" required>
            </div>
            <div class="dw-form-group">
                <label>Project Description <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[PROJECTDESCRIPTION]]])</span></label>
                <textarea name="projectDescription" required></textarea>
            </div>

            <div class="dw-form-group">
                <label>Total Fees <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[TOTALFEES]]])</span></label>
                <input type="number" step="0.01" name="totalFees" min="0" required>
            </div>

            <div class="dw-form-group">
                <label>Payment Method <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[PAYMENTMETHOD]]])</span></label>
                <input type="text" name="paymentMethod" required>
            </div>

            <div class="dw-form-group">
                <label>Update Meeting Frequency <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[UPDATEMEETINGFREQUENCY]]])</span></label>
                <input type="text" name="updateMeetingFrequency" required>
            </div>

            <div class="dw-form-group">
                <label>Admin Username <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[USERNAME]]])</span></label>
                <input type="text" name="adminUsername" value="<?= $adminUsernameValue ?>" readonly>
            </div>
            <div class="dw-form-group">
                <label>User Title <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[USERTITLE]]])</span></label>
                <input type="text" name="userTitle" required>
            </div>
            <div class="dw-form-group">
                <label>Date Generated <span style="font-weight:normal;font-size:0.8rem;color:var(--color-text-dim, #666);">([[[DATEGENERATED]]])</span></label>
                <input type="text" name="dateGenerated" value="<?= $dateGeneratedValue ?>" readonly>
            </div>

            <button type="submit" class="dw-btn-generate">Generate Service Contract</button>
        </form>
        <div id="dw-status" class="dw-status"></div>
    </div>

    <!-- Stubs -->
    <div id="dw-panel-addendum" class="dw-tab-panel"><p class="dw-stub">🚧 Service Contract Addendum — Not yet implemented.</p></div>
    <div id="dw-panel-invoice" class="dw-tab-panel"><p class="dw-stub">🚧 Invoice — Not yet implemented.</p></div>
    <div id="dw-panel-nda" class="dw-tab-panel"><p class="dw-stub">🚧 NDA — Not yet implemented.</p></div>
    <div id="dw-panel-receipt" class="dw-tab-panel"><p class="dw-stub">🚧 Receipt — Not yet implemented.</p></div>
    <div id="dw-panel-notices" class="dw-tab-panel"><p class="dw-stub">🚧 Notices — Not yet implemented.</p></div>
</div>

<script>
(function() {
    // Local-safe HTML escaper so we don't depend on a global that may not be loaded here.
    function htmlEscape(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function(c) {
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[c];
        });
    }
    // Tab switching
    document.querySelectorAll('.dw-tab-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.dw-tab-btn').forEach(function(b) { b.classList.remove('dw-tab-active'); });
            document.querySelectorAll('.dw-tab-panel').forEach(function(p) { p.style.display = 'none'; });
            btn.classList.add('dw-tab-active');
            var target = document.getElementById(btn.dataset.target);
            if (target) target.style.display = 'block';
        });
    });

// Service Contract form submit
var form = document.getElementById('dw-service-contract-form');
if (form) {
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        var status = document.getElementById('dw-status');
        var formData = new FormData(form);
        status.className = 'dw-status';
        status.style.display = 'block';
        status.textContent = 'Generating contract…';

        try {
            var resp = await fetch('modules/admin/adminClientManagement/endpoints/generateServiceContractEndpoint.php', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            });

            var data = await resp.json();

            if (data.success) {
                status.className = 'dw-status success';
                status.innerHTML = '✅ Contract generated: <strong>' + htmlEscape(data.fileName) + '</strong><br>' +
                    '<a href="' + htmlEscape(data.downloadUrl) + '" class="dw-download-link" target="_blank" rel="noopener">Download PDF</a>' +
                    '<div style="margin-top:6px;font-size:0.78rem;color:var(--color-text-dim,#666);">Client card updated — close this island to see it.</div>';
                // Refresh the client card behind the island so the new PDF shows up.
                // The island lives outside #content, so refreshContent() won't touch this message.
                if (typeof refreshContent === 'function') {
                    refreshContent().catch(function (e) { console.warn('Card refresh failed:', e); });
                }
            } else {

                status.className = 'dw-status error';
                status.textContent = 'Error: ' + (data.error || 'unknown');
            }
        } catch (err) {
            status.className = 'dw-status error';
            status.textContent = 'Request failed: ' + err.message;
        }
    });
}});

</script>


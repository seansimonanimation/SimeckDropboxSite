// ── AJAX helper ──
async function ajaxGet(url) {
    return fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
}

// ── Refresh #content in-place ──
async function refreshContent() {
    const resp = await fetch(window.location.href, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
    const html = await resp.text();
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');
    const newContent = doc.querySelector('#content');
    if (newContent) {
        document.querySelector('#content').innerHTML = newContent.innerHTML;
    }
    initClientPageListeners();
}

// ── Inline field save (triggered on change) ──
async function saveClientField(email, field, value) {
    await ajaxGet('?field=' + encodeURIComponent(field)
        + '&email=' + encodeURIComponent(email)
        + '&value=' + encodeURIComponent(value));
    await refreshContent();
}

// ── Toggle active status ──
async function toggleClientActive(email) {
    await ajaxGet('?toggleActive=' + encodeURIComponent(email));
    await refreshContent();
}

// ── Project assignment ──
async function addClientProject(email, pid) {
    if (!pid) return;
    await ajaxGet('?addClientToProject=' + encodeURIComponent(email) + ',' + encodeURIComponent(pid));
    await refreshContent();
}

async function removeClientProject(email, pid) {
    await ajaxGet('?removeClientFromProject=' + encodeURIComponent(email) + ',' + encodeURIComponent(pid));
    await refreshContent();
}

// ── Delete document ──
async function deleteClientDocument(docId) {
    await ajaxGet('?deleteDoc=' + docId);
    await refreshContent();
}

// ── Upload document via AJAX ──
async function uploadClientDocument(clientId, file) {
    const formData = new FormData();
    formData.append('uploaded_file', file);
    formData.append('client_id', clientId);
    await fetch(window.location.href, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    });
    await refreshContent();
}

// ── Bind all event listeners ──
function initClientPageListeners() {
    // Inline editable fields (text inputs, selects)
    document.querySelectorAll('.client-editable').forEach(el => {
        // Remove old listener to avoid duplicates by cloning
        const newEl = el.cloneNode(true);
        el.parentNode.replaceChild(newEl, el);
        newEl.addEventListener('change', function() {
            const email = this.dataset.email;
            const field = this.dataset.field;
            const value = this.value;
            saveClientField(email, field, value);
        });
    });

    // Toggle active status
    document.querySelectorAll('.toggle-client-status').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            toggleClientActive(this.dataset.email);
        });
    });

    // Delete document
    document.querySelectorAll('.delete-client-document').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            deleteClientDocument(this.dataset.docId);
        });
    });

    // Upload file button
    document.querySelectorAll('.upload-file-button').forEach(btn => {
        btn.addEventListener('click', function() {
            const clientId = this.dataset.clientId;
            const fileInput = document.getElementById('clientFileUploadInput');
            fileInput.dataset.clientId = clientId;
            fileInput.click();
        });
    });
    // Document Wizard button
    document.querySelectorAll('.document-wizard-button').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var clientId = this.dataset.clientId;
            fetch('?action=loadDocumentWizard&clientId=' + encodeURIComponent(clientId), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r) { return r.text(); })
            .then(function(html) {
                // Remove any previously-opened Document Wizard island (locate via the unique form id)
                var prevForm = document.getElementById('dw-service-contract-form');
                if (prevForm) {
                    var prev = prevForm.closest('.floating-island') || prevForm;
                    prev.remove();
                }

                document.body.insertAdjacentHTML('beforeend', html);

                // Bind directly here (this script is already running) — do NOT
                // rely on injected <script> tags, which browsers do not execute.
                var formEl = document.getElementById('dw-service-contract-form');
                var island = formEl && formEl.closest('.floating-island');
                if (island) { initDocumentWizard(island); }
            })
        })
    })

    



    // File selected → upload
    const fileInput = document.getElementById('clientFileUploadInput');
    if (fileInput) {
        const newInput = fileInput.cloneNode(true);
        fileInput.parentNode.replaceChild(newInput, fileInput);
        newInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                uploadClientDocument(this.dataset.clientId, this.files[0]);
            }
            this.value = '';
        });
    }

    // Create client form
    const createForm = document.getElementById('createClientForm');
    if (createForm) {
        createForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const email = this.querySelector('[name="email"]').value;
            const firstname = this.querySelector('[name="firstname"]').value;
            const lastname = this.querySelector('[name="lastname"]').value;
            const poc = this.querySelector('[name="point_of_contact"]').value;
            const pid = this.querySelector('[name="pid"]').value;
            await ajaxGet('?CreateClient=1&email=' + encodeURIComponent(email)
                + '&firstname=' + encodeURIComponent(firstname)
                + '&lastname=' + encodeURIComponent(lastname)
                + '&point_of_contact=' + encodeURIComponent(poc)
                + '&pid=' + encodeURIComponent(pid));
            await refreshContent();
        });
    }

    // Search form (AJAX)
    const searchForm = document.querySelector('.client-search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const searchTerm = this.querySelector('[name="searchClient"]').value;
            await ajaxGet('?searchClient=' + encodeURIComponent(searchTerm));
            await refreshContent();
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    initClientPageListeners();
});
// ── Document Wizard island behavior (tabs + service-contract submit) ──
// Bound from a known-executing context; does NOT rely on injected <script> tags.
function initDocumentWizard(island) {
    function htmlEscape(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function(c) {
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[c];
        });
    }

    // Tab switching (scoped to this island)
    island.querySelectorAll('.dw-tab-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            island.querySelectorAll('.dw-tab-btn').forEach(function(b) { b.classList.remove('dw-tab-active'); });
            island.querySelectorAll('.dw-tab-panel').forEach(function(p) { p.style.display = 'none'; });
            btn.classList.add('dw-tab-active');
            var target = island.querySelector('#' + btn.dataset.target);
            if (target) target.style.display = 'block';
        });
    });

    // Service Contract form submit (AJAX)
    var form = island.querySelector('#dw-service-contract-form');
    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            var status = island.querySelector('#dw-status');
            var formData = new FormData(form);

            if (status) { status.className = 'dw-status'; status.style.display = 'block'; status.textContent = 'Generating contract…'; }

            var endpoint = 'modules/admin/adminClientManagement/endpoints/generateServiceContractEndpoint.php';
            console.log('[DocumentWizard] submit →', endpoint);
            console.log('[DocumentWizard] FormData =', JSON.stringify(Object.fromEntries(formData.entries())));

            try {
                var resp = await fetch(endpoint, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                });
                var raw = await resp.text();
                console.log('[DocumentWizard] HTTP', resp.status, 'RAW =', raw);
                var data;
                try { data = JSON.parse(raw); }
                catch (pe) { throw new Error('Non-JSON response: ' + raw.slice(0, 300)); }
                console.log('[DocumentWizard] PARSED =', JSON.stringify(data));

                if (data.success) {
                    console.log('[DocumentWizard] SUCCESS → refreshContent()');
                    if (status) {
                        status.className = 'dw-status success';
                        status.innerHTML = '✅ "' + htmlEscape(data.fileName) + '" filed to the client. Refreshing card…' +
                            '<div style="margin-top:6px;font-size:0.78rem;color:var(--color-text-dim,#666);">Close this island to see the updated card.</div>';
                    }
                    if (typeof refreshContent === 'function') {
                        refreshContent()
                            .then(function(){ console.log('[DocumentWizard] refreshContent RESOLVED'); })
                            .catch(function (err) { console.warn('[DocumentWizard] refreshContent REJECTED:', err); });
                    } else {
                        console.warn('[DocumentWizard] refreshContent is NOT a function — card will not update');
                    }
                } else {
                    console.error('[DocumentWizard] FAIL:', data.error);
                    if (status) { status.className = 'dw-status error'; status.textContent = 'Error: ' + (data.error || 'unknown'); }
                }
            } catch (err) {
                console.error('[DocumentWizard] CATCH:', err);
                if (status) { status.className = 'dw-status error'; status.textContent = 'Request failed: ' + err.message; }
            }
        });
    }
}

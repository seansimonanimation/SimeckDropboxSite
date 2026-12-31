<?php
/**
 * @module adminSettings
 * @name Settings
 * @role admin
 * @nav-text Platform Settings
 * @nav-icon settings
 * @nav-order 99
 */
include_once __ROOT__ . '/libraries/session.php';
include_once __ROOT__ . '/libraries/db.php';
include_once __ROOT__ . '/libraries/artistmanagementlib.php';
include_once __ROOT__ . '/libraries/documentFieldsLib.php';

// ════════════════════════════════════════════════════════════
//  HANDLERS
// ════════════════════════════════════════════════════════════

// Add a new secondary role
if (isset($_GET['add_secondary_role']) && isset($_GET['role_name']) && isset($_GET['display_name'])) {
    $roleName = trim($_GET['role_name']);
    $displayName = trim($_GET['display_name']);
    if ($roleName !== '' && $displayName !== '') {
        $result = AddDefinedSecondaryRole($roleName, $displayName);
        if (!$result) {
            $error = 'Role "' . htmlspecialchars($roleName) . '" already exists.';
        }
    }
    RefreshPortal();
}

// Remove a secondary role
if (isset($_GET['remove_secondary_role']) && isset($_GET['id'])) {
    RemoveDefinedSecondaryRole((int)$_GET['id']);
}
?>

<link rel="stylesheet" href="/css/moduleStyle.css">
<div class="module">
    <div class="module-header">
        <h1>Platform Settings</h1>
    </div>
    <div class="module-grid">

        <!-- ════════════════════════════════════════════════ -->
        <!--  SECONDARY ROLES MANAGEMENT CARD                -->
        <!-- ════════════════════════════════════════════════ -->
        <div class="module-card module-card--span-1">
            <h2>Secondary Roles</h2>
            <p>Define the available secondary roles that can be assigned to artists.</p>

            <?php if (isset($error)): ?>
                <div style="color:red; font-weight:bold;"><?= $error ?></div>
            <?php endif; ?>

            <!-- Add new role form -->
            <form method="GET" style="margin-bottom:1rem;">
                <input type="hidden" name="add_secondary_role" value="1" />
                <input class="module-input" type="text" name="role_name" placeholder="Role name (e.g. marketing)" required style="width:100%; margin-bottom:0.5rem;" />
                <input class="module-input" type="text" name="display_name" placeholder="Display name (e.g. Marketing)" required style="width:100%; margin-bottom:0.5rem;" />
                <button class="module-button" type="submit">Add Role</button>
            </form>

            <!-- Existing roles list -->
            <?php
            $roles = GetAllDefinedSecondaryRoles();
            if (empty($roles)): ?>
                <p style="color:#888;">No secondary roles defined yet.</p>
            <?php else: ?>
                <table style="width:100%; border-collapse: collapse; overflow-x: auto; display: block;">
                    <thead>
                        <tr>
                            <th style="text-align:left; border-bottom:1px solid #444;">Role Name</th>
                            <th style="text-align:left; border-bottom:1px solid #444;">Display Name</th>
                            <th style="border-bottom:1px solid #444;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($roles as $role): ?>
                        <tr>
                            <td style="padding:0.3rem 0;"><?= htmlspecialchars($role['role_name']) ?></td>
                            <td style="padding:0.3rem 0;"><?= htmlspecialchars($role['display_name']) ?></td>
                            <td style="padding:0.3rem 0;">
                                <a href="?remove_secondary_role=1&id="<?= $role['id'] ?>" ...>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            
        </div>
        <!-- ════════════════════════════════════════════════ -->
        <!--  DOCUMENT GENERATOR OPTIONS CARD                -->
        <!-- ════════════════════════════════════════════════ -->
        <style>
            .docgen-parent-row, .docgen-field-row {
                display: flex; align-items: center; gap: 8px;
                padding: 6px 0; border-bottom: 1px solid rgba(128,128,128,0.18);
            }
            .docgen-parent-open {
                flex: 1; text-align: left; background: transparent; border: none;
                color: inherit; font: inherit; cursor: pointer; padding: 4px 6px; border-radius: 6px;
            }
            .docgen-parent-open:hover { background: rgba(128,128,128,0.14); }
            .docgen-parent-name { font-weight: 600; }
            .docgen-parent-token, .docgen-field-token { opacity: .5; font-size: .75rem; font-family: monospace; }
            .docgen-parent-delete, .docgen-field-delete {
                background: transparent; border: none; cursor: pointer; color: #e05555;
                font-size: 1rem; line-height: 1; padding: 4px 8px; border-radius: 6px;
            }
            .docgen-parent-delete:hover, .docgen-field-delete:hover { background: rgba(224,85,85,0.14); }
            .docgen-field-name { flex: 1; }
            .docgen-field-type { opacity: .72; font-size: .85rem; white-space: nowrap; }
            .docgen-empty { opacity: .6; font-style: italic; padding: 8px 0; margin: 0; }
            .docgen-addfield-form { margin-top: 12px; display: grid; gap: 8px; }
            .docgen-addfield-form .module-input, .docgen-addfield-form select { width: 100%; }
        </style>

        <div class="module-card module-card--span-1">
            <h2>Document Generator Options</h2>
            <p>Manage the document types the generator can build, and the fields each one carries.</p>

            <div id="docgen-parent-list" class="docgen-parent-list">
                <?= RenderParentListHTML(DBConnect()) ?>
            </div>

            <form id="docgen-add-parent" style="margin-top:1rem;">
                <input type="text" name="nice_name" class="module-input"
                       placeholder="New document type (e.g. Artist Contract)" required
                       style="width:100%; margin-bottom:0.5rem;">
                <button type="submit" class="module-button">+ Add Type</button>
            </form>
        </div>

        <script>
        (function () {
            var listEl = document.querySelector('#docgen-parent-list');
            if (!listEl) return;
            var form      = document.querySelector('#docgen-add-parent');
            var EP        = 'libraries/endpoints/documentFieldsEndpoint.php';

            // Add a new document type
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var name = form.querySelector('input[name=nice_name]').value.trim();
                if (!name) return;
                Helpers.post(EP, { action: 'add_parent', nice_name: name })
                    .then(function (r) {
                        if (r.success) { listEl.innerHTML = r.list_html; form.reset(); }
                        else { Helpers.alertIsland('Add failed', r.error || 'Unknown error', 'error'); }
                    })
                    .catch(function (err) { Helpers.alertIsland('Add failed', err.message, 'error'); });
            });

            // Open island / delete parent (event-delegated)
            listEl.addEventListener('click', function (e) {
                var openBtn = e.target.closest('.docgen-parent-open');
                var openBtn = e.target.closest('.docgen-parent-open');
                if (openBtn) {
                    var token = openBtn.getAttribute('data-token');
                    Helpers.post(EP, { action: 'get_island', parent: token })
                        .then(function (r) {
                            if (r.success) {
                                document.querySelectorAll('.floating-island').forEach(function (n) {
                                    if (n.querySelector('.docgen-island')) n.remove();   // one island at a time
                                });
                                injectIslandHTML(r.island_html);
                            } else {
                                Helpers.alertIsland('Open failed', r.error || 'Unknown error', 'error');
                            }
                        })
                        .catch(function (err) { Helpers.alertIsland('Open failed', err.message, 'error'); });
                    return;
                }

                var delBtn = e.target.closest('.docgen-parent-delete');
                if (delBtn) {
                    var token = delBtn.getAttribute('data-token');
                    var name  = delBtn.getAttribute('data-name');
                    Helpers.confirm('Delete "' + name + '" and ALL of its fields? This cannot be undone.')
                        .then(function (ok) {
                            if (!ok) return;
                            Helpers.post(EP, { action: 'delete_parent', token: token })
                                .then(function (r) {
                                    if (r.success) { listEl.innerHTML = r.list_html; }
                                    else { Helpers.alertIsland('Delete failed', r.error || 'Unknown error', 'error'); }
                                })
                                .catch(function (err) { Helpers.alertIsland('Delete failed', err.message, 'error'); });
                        });
                }
            });
        })();
        </script>

    </div>
    <script>
(function() {
    // Bind Helpers.confirm to delete-secondary-role links
    document.querySelectorAll('a[href*="remove_secondary_role"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            var deleteUrl = this.getAttribute('href');
            var roleName = this.closest('tr').querySelector('td').textContent.trim();
            Helpers.confirm('Delete role "' + roleName + '"?')
                .then(function(confirmed) {
                    if (confirmed) {
                        window.location.href = deleteUrl;
                    }
                });
        });
    });
})();
function injectIslandHTML(html) {
    var tmp = document.createElement('div');
    tmp.innerHTML = html;
    // Re-create every <script> (at any depth) so it runs once inserted into the live document
    Array.prototype.slice.call(tmp.querySelectorAll('script')).forEach(function (old) {
        var s = document.createElement('script');
        for (var i = 0; i < old.attributes.length; i++) s.setAttribute(old.attributes[i].name, old.attributes[i].value);
        s.textContent = old.textContent;
        old.parentNode.replaceChild(s, old);
    });
    while (tmp.firstChild) document.body.appendChild(tmp.firstChild);
}

</script>

</div>

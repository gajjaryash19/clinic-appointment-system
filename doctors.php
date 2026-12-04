<?php
require_once __DIR__ . '/config/db.php';

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $specialization = trim($_POST['specialization'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '' || $specialization === '' || $phone === '') {
            setFlash('error', 'Name, specialization, and phone are required.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO doctors (name, specialization, phone, email) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $specialization, $phone, $email !== '' ? $email : null]);
            setFlash('success', "Doctor \"{$name}\" added successfully.");
        }
        redirectTo('doctors.php');
    }

    if ($action === 'edit') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $specialization = trim($_POST['specialization'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($id <= 0 || $name === '' || $specialization === '' || $phone === '') {
            setFlash('error', 'Invalid doctor details provided.');
        } else {
            $stmt = $pdo->prepare('UPDATE doctors SET name = ?, specialization = ?, phone = ?, email = ? WHERE id = ?');
            $stmt->execute([$name, $specialization, $phone, $email !== '' ? $email : null, $id]);
            setFlash('success', "Doctor \"{$name}\" updated successfully.");
        }
        redirectTo('doctors.php');
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM doctors WHERE id = ?');
            $stmt->execute([$id]);
            setFlash('success', 'Doctor deleted successfully.');
        } else {
            setFlash('error', 'Invalid doctor selected.');
        }
        redirectTo('doctors.php');
    }
}

$doctors = $pdo->query('SELECT * FROM doctors ORDER BY name ASC')->fetchAll();

$pageTitle = 'Doctors';
$activePage = 'doctors';
require __DIR__ . '/includes/header.php';
?>

<div class="toolbar">
    <input type="search" class="search-input" placeholder="Search doctors by name or specialization..." data-table-search="doctorsTable">
    <button type="button" class="btn btn-primary" data-open-modal="addDoctorModal">+ Add New Doctor</button>
</div>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">All Doctors (<?= count($doctors) ?>)</h2>
    </div>
    <div class="table-responsive">
        <?php if (empty($doctors)): ?>
            <div class="empty-state">No doctors found. Add your first doctor to get started.</div>
        <?php else: ?>
            <table id="doctorsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Doctor Name</th>
                        <th>Specialization</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($doctors as $doc): ?>
                        <tr data-search-row>
                            <td>#<?= (int) $doc['id'] ?></td>
                            <td><strong><?= e($doc['name']) ?></strong></td>
                            <td><span class="badge badge-spec"><?= e($doc['specialization']) ?></span></td>
                            <td><?= e($doc['phone']) ?></td>
                            <td><?= e($doc['email'] ?: '—') ?></td>
                            <td>
                                <div class="actions-cell">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-secondary js-edit-doctor"
                                        data-id="<?= (int) $doc['id'] ?>"
                                        data-name="<?= e($doc['name']) ?>"
                                        data-specialization="<?= e($doc['specialization']) ?>"
                                        data-phone="<?= e($doc['phone']) ?>"
                                        data-email="<?= e($doc['email'] ?? '') ?>"
                                    >Edit</button>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-confirm-action="delete"
                                        data-confirm-id="<?= (int) $doc['id'] ?>"
                                        data-confirm-title="Delete Doctor"
                                        data-confirm-message="Delete <?= e($doc['name']) ?>? Any appointments assigned to this doctor will also be removed."
                                        data-confirm-label="Delete"
                                    >Delete</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>

<!-- Add Doctor Modal -->
<div class="modal-overlay" id="addDoctorModal" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="addDoctorTitle">
        <div class="modal-header">
            <h2 id="addDoctorTitle">Add New Doctor</h2>
            <button type="button" class="modal-close" data-close-modal="addDoctorModal" aria-label="Close">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="addDocName">Full Name *</label>
                        <input type="text" id="addDocName" name="name" placeholder="e.g. Dr. Aarav Sharma" required>
                    </div>
                    <div class="form-group">
                        <label for="addDocSpec">Specialization *</label>
                        <input type="text" id="addDocSpec" name="specialization" placeholder="e.g. Cardiology" required>
                    </div>
                    <div class="form-group">
                        <label for="addDocPhone">Phone *</label>
                        <input type="tel" id="addDocPhone" name="phone" placeholder="e.g. 555-0101" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="addDocEmail">Email</label>
                        <input type="email" id="addDocEmail" name="email" placeholder="doctor@clinic.local">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="addDoctorModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Doctor</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Doctor Modal -->
<div class="modal-overlay" id="editDoctorModal" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="editDoctorTitle">
        <div class="modal-header">
            <h2 id="editDoctorTitle">Edit Doctor Details</h2>
            <button type="button" class="modal-close" data-close-modal="editDoctorModal" aria-label="Close">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editDocId">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="editDocName">Full Name *</label>
                        <input type="text" id="editDocName" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="editDocSpec">Specialization *</label>
                        <input type="text" id="editDocSpec" name="specialization" required>
                    </div>
                    <div class="form-group">
                        <label for="editDocPhone">Phone *</label>
                        <input type="tel" id="editDocPhone" name="phone" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="editDocEmail">Email</label>
                        <input type="email" id="editDocEmail" name="email">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="editDoctorModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Doctor</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-edit-doctor').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('editDocId').value = btn.dataset.id;
            document.getElementById('editDocName').value = btn.dataset.name;
            document.getElementById('editDocSpec').value = btn.dataset.specialization;
            document.getElementById('editDocPhone').value = btn.dataset.phone;
            document.getElementById('editDocEmail').value = btn.dataset.email;
            window.openModal('editDoctorModal');
        });
    });

    if (new URLSearchParams(window.location.search).get('open') === 'add') {
        window.openModal('addDoctorModal');
    }
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>

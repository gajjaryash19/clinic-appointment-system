<?php
require_once __DIR__ . '/config/db.php';

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $age = $_POST['age'] !== '' ? (int) $_POST['age'] : null;
        $gender = in_array($_POST['gender'] ?? '', ['Male', 'Female', 'Other'], true) ? $_POST['gender'] : 'Other';
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($name === '' || $phone === '') {
            setFlash('error', 'Patient name and phone are required.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO patients (name, age, gender, phone, email, address) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $name,
                $age,
                $gender,
                $phone,
                $email !== '' ? $email : null,
                $address !== '' ? $address : null,
            ]);
            setFlash('success', "Patient \"{$name}\" registered successfully.");
        }
        redirectTo('patients.php');
    }

    if ($action === 'edit') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $age = $_POST['age'] !== '' ? (int) $_POST['age'] : null;
        $gender = in_array($_POST['gender'] ?? '', ['Male', 'Female', 'Other'], true) ? $_POST['gender'] : 'Other';
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($id <= 0 || $name === '' || $phone === '') {
            setFlash('error', 'Invalid patient details provided.');
        } else {
            $stmt = $pdo->prepare('UPDATE patients SET name = ?, age = ?, gender = ?, phone = ?, email = ?, address = ? WHERE id = ?');
            $stmt->execute([
                $name,
                $age,
                $gender,
                $phone,
                $email !== '' ? $email : null,
                $address !== '' ? $address : null,
                $id,
            ]);
            setFlash('success', "Patient \"{$name}\" updated successfully.");
        }
        redirectTo('patients.php');
    }
}

$patients = $pdo->query('SELECT * FROM patients ORDER BY name ASC')->fetchAll();

$pageTitle = 'Patients';
$activePage = 'patients';
require __DIR__ . '/includes/header.php';
?>

<div class="toolbar">
    <input type="search" class="search-input" placeholder="Search patients by name or phone..." data-table-search="patientsTable">
    <button type="button" class="btn btn-primary" data-open-modal="addPatientModal">+ Register New Patient</button>
</div>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">All Patients (<?= count($patients) ?>)</h2>
    </div>
    <div class="table-responsive">
        <?php if (empty($patients)): ?>
            <div class="empty-state">No patients registered yet.</div>
        <?php else: ?>
            <table id="patientsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient Name</th>
                        <th>Age / Gender</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $patient): ?>
                        <tr data-search-row>
                            <td>#<?= (int) $patient['id'] ?></td>
                            <td><strong><?= e($patient['name']) ?></strong></td>
                            <td>
                                <?= $patient['age'] !== null ? e($patient['age']) . ' yrs' : '—' ?>
                                / <?= e($patient['gender']) ?>
                            </td>
                            <td><?= e($patient['phone']) ?></td>
                            <td><?= e($patient['email'] ?: '—') ?></td>
                            <td><?= e($patient['address'] ?: '—') ?></td>
                            <td>
                                <div class="actions-cell">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-secondary js-edit-patient"
                                        data-id="<?= (int) $patient['id'] ?>"
                                        data-name="<?= e($patient['name']) ?>"
                                        data-age="<?= e($patient['age'] ?? '') ?>"
                                        data-gender="<?= e($patient['gender']) ?>"
                                        data-phone="<?= e($patient['phone']) ?>"
                                        data-email="<?= e($patient['email'] ?? '') ?>"
                                        data-address="<?= e($patient['address'] ?? '') ?>"
                                    >Edit</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>

<!-- Register Patient Modal -->
<div class="modal-overlay" id="addPatientModal" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="addPatientTitle">
        <div class="modal-header">
            <h2 id="addPatientTitle">Register New Patient</h2>
            <button type="button" class="modal-close" data-close-modal="addPatientModal" aria-label="Close">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="addPatName">Full Name *</label>
                        <input type="text" id="addPatName" name="name" placeholder="e.g. Ananya Verma" required>
                    </div>
                    <div class="form-group">
                        <label for="addPatAge">Age</label>
                        <input type="number" id="addPatAge" name="age" min="0" max="130" placeholder="e.g. 29">
                    </div>
                    <div class="form-group">
                        <label for="addPatGender">Gender</label>
                        <select id="addPatGender" name="gender">
                            <option value="Female">Female</option>
                            <option value="Male">Male</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="addPatPhone">Phone *</label>
                        <input type="tel" id="addPatPhone" name="phone" placeholder="e.g. 555-0201" required>
                    </div>
                    <div class="form-group">
                        <label for="addPatEmail">Email</label>
                        <input type="email" id="addPatEmail" name="email" placeholder="patient@example.com">
                    </div>
                    <div class="form-group full-width">
                        <label for="addPatAddress">Address</label>
                        <input type="text" id="addPatAddress" name="address" placeholder="Street address">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="addPatientModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Register Patient</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Patient Modal -->
<div class="modal-overlay" id="editPatientModal" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="editPatientTitle">
        <div class="modal-header">
            <h2 id="editPatientTitle">Edit Patient Details</h2>
            <button type="button" class="modal-close" data-close-modal="editPatientModal" aria-label="Close">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editPatId">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="editPatName">Full Name *</label>
                        <input type="text" id="editPatName" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="editPatAge">Age</label>
                        <input type="number" id="editPatAge" name="age" min="0" max="130">
                    </div>
                    <div class="form-group">
                        <label for="editPatGender">Gender</label>
                        <select id="editPatGender" name="gender">
                            <option value="Female">Female</option>
                            <option value="Male">Male</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editPatPhone">Phone *</label>
                        <input type="tel" id="editPatPhone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="editPatEmail">Email</label>
                        <input type="email" id="editPatEmail" name="email">
                    </div>
                    <div class="form-group full-width">
                        <label for="editPatAddress">Address</label>
                        <input type="text" id="editPatAddress" name="address">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="editPatientModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Patient</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-edit-patient').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('editPatId').value = btn.dataset.id;
            document.getElementById('editPatName').value = btn.dataset.name;
            document.getElementById('editPatAge').value = btn.dataset.age;
            document.getElementById('editPatGender').value = btn.dataset.gender;
            document.getElementById('editPatPhone').value = btn.dataset.phone;
            document.getElementById('editPatEmail').value = btn.dataset.email;
            document.getElementById('editPatAddress').value = btn.dataset.address;
            window.openModal('editPatientModal');
        });
    });

    if (new URLSearchParams(window.location.search).get('open') === 'add') {
        window.openModal('addPatientModal');
    }
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>

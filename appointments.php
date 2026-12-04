<?php
require_once __DIR__ . '/config/db.php';

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'book') {
        $doctorId = (int) ($_POST['doctor_id'] ?? 0);
        $patientId = (int) ($_POST['patient_id'] ?? 0);
        $date = trim($_POST['appointment_date'] ?? '');
        $time = trim($_POST['appointment_time'] ?? '');
        $reason = trim($_POST['reason'] ?? '');

        if ($doctorId <= 0 || $patientId <= 0 || $date === '' || $time === '') {
            setFlash('error', 'Please select a doctor, patient, date, and time.');
        } else {
            $stmt = $pdo->prepare('
                INSERT INTO appointments (doctor_id, patient_id, appointment_date, appointment_time, reason, status)
                VALUES (?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$doctorId, $patientId, $date, $time, $reason !== '' ? $reason : null, 'Scheduled']);
            setFlash('success', 'Appointment booked successfully.');
        }
        redirectTo('appointments.php');
    }

    if ($action === 'update_status') {
        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if ($id > 0 && in_array($status, ['Scheduled', 'Completed', 'Cancelled'], true)) {
            $stmt = $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?');
            $stmt->execute([$status, $id]);
            setFlash('success', "Appointment #{$id} marked as {$status}.");
        } else {
            setFlash('error', 'Invalid appointment status update.');
        }
        redirectTo('appointments.php' . (!empty($_POST['return_query']) ? '?' . $_POST['return_query'] : ''));
    }

    if ($action === 'cancel') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE appointments SET status = 'Cancelled' WHERE id = ?");
            $stmt->execute([$id]);
            setFlash('success', "Appointment #{$id} cancelled.");
        } else {
            setFlash('error', 'Invalid appointment selected.');
        }
        redirectTo('appointments.php');
    }
}

$doctors = $pdo->query('SELECT id, name, specialization FROM doctors ORDER BY name ASC')->fetchAll();
$patients = $pdo->query('SELECT id, name FROM patients ORDER BY name ASC')->fetchAll();

// Filter parameters
$filterDoctor = isset($_GET['doctor_id']) && $_GET['doctor_id'] !== '' ? (int) $_GET['doctor_id'] : null;
$filterPatient = isset($_GET['patient_id']) && $_GET['patient_id'] !== '' ? (int) $_GET['patient_id'] : null;
$filterDate = trim($_GET['date'] ?? '');

$conditions = [];
$params = [];

if ($filterDoctor !== null) {
    $conditions[] = 'a.doctor_id = ?';
    $params[] = $filterDoctor;
}
if ($filterPatient !== null) {
    $conditions[] = 'a.patient_id = ?';
    $params[] = $filterPatient;
}
if ($filterDate !== '') {
    $conditions[] = 'a.appointment_date = ?';
    $params[] = $filterDate;
}

$sql = "
    SELECT
        a.id,
        a.appointment_date,
        a.appointment_time,
        a.reason,
        a.status,
        d.name AS doctor_name,
        d.specialization,
        p.name AS patient_name
    FROM appointments a
    INNER JOIN doctors d ON a.doctor_id = d.id
    INNER JOIN patients p ON a.patient_id = p.id
";

if (!empty($conditions)) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= ' ORDER BY a.appointment_date DESC, a.appointment_time ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll();

$currentQuery = http_build_query(array_filter([
    'doctor_id'  => $filterDoctor,
    'patient_id' => $filterPatient,
    'date'       => $filterDate !== '' ? $filterDate : null,
], static fn($v) => $v !== null));

$pageTitle = 'Appointments';
$activePage = 'appointments';
require __DIR__ . '/includes/header.php';
?>

<div class="toolbar">
    <div></div>
    <button type="button" class="btn btn-primary" data-open-modal="bookAppointmentModal">+ Book Appointment</button>
</div>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">Filter Appointments</h2>
    </div>
    <div class="card-body">
        <form method="GET" class="filter-form">
            <div class="form-group">
                <label for="filterDoctor">By Doctor</label>
                <select id="filterDoctor" name="doctor_id">
                    <option value="">All Doctors</option>
                    <?php foreach ($doctors as $doc): ?>
                        <option value="<?= (int) $doc['id'] ?>" <?= $filterDoctor === (int) $doc['id'] ? 'selected' : '' ?>>
                            <?= e($doc['name']) ?> (<?= e($doc['specialization']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="filterPatient">By Patient</label>
                <select id="filterPatient" name="patient_id">
                    <option value="">All Patients</option>
                    <?php foreach ($patients as $pat): ?>
                        <option value="<?= (int) $pat['id'] ?>" <?= $filterPatient === (int) $pat['id'] ? 'selected' : '' ?>>
                            <?= e($pat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="filterDate">By Date</label>
                <input type="date" id="filterDate" name="date" value="<?= e($filterDate) ?>">
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Apply Filter</button>
                <a href="appointments.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</section>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">Appointments List (<?= count($appointments) ?>)</h2>
    </div>
    <div class="table-responsive">
        <?php if (empty($appointments)): ?>
            <div class="empty-state">No appointments match the selected criteria.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date &amp; Time</th>
                        <th>Doctor</th>
                        <th>Patient</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Update / Cancel</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appt): ?>
                        <?php $badgeClass = 'badge-' . strtolower($appt['status']); ?>
                        <tr>
                            <td>#<?= (int) $appt['id'] ?></td>
                            <td>
                                <strong><?= e(date('M j, Y', strtotime($appt['appointment_date']))) ?></strong><br>
                                <span style="color: var(--text-muted); font-size: 0.84rem;">
                                    <?= e(date('g:i A', strtotime($appt['appointment_time']))) ?>
                                </span>
                            </td>
                            <td>
                                <strong><?= e($appt['doctor_name']) ?></strong><br>
                                <span class="badge badge-spec"><?= e($appt['specialization']) ?></span>
                            </td>
                            <td><strong><?= e($appt['patient_name']) ?></strong></td>
                            <td><?= e($appt['reason'] ?: '—') ?></td>
                            <td><span class="badge <?= e($badgeClass) ?>"><?= e($appt['status']) ?></span></td>
                            <td>
                                <div class="actions-cell">
                                    <form method="POST" class="inline-form">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="id" value="<?= (int) $appt['id'] ?>">
                                        <input type="hidden" name="return_query" value="<?= e($currentQuery) ?>">
                                        <select name="status" class="status-select" aria-label="Change appointment status" onchange="this.form.submit()">
                                            <?php foreach (['Scheduled', 'Completed', 'Cancelled'] as $st): ?>
                                                <option value="<?= $st ?>" <?= $appt['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                    <?php if ($appt['status'] !== 'Cancelled'): ?>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-confirm-action="cancel"
                                            data-confirm-id="<?= (int) $appt['id'] ?>"
                                            data-confirm-title="Cancel Appointment"
                                            data-confirm-message="Cancel appointment #<?= (int) $appt['id'] ?> for <?= e($appt['patient_name']) ?> with <?= e($appt['doctor_name']) ?>?"
                                            data-confirm-label="Cancel Appointment"
                                        >Cancel</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>

<!-- Book Appointment Modal -->
<div class="modal-overlay" id="bookAppointmentModal" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="bookAppointmentTitle">
        <div class="modal-header">
            <h2 id="bookAppointmentTitle">Book Appointment</h2>
            <button type="button" class="modal-close" data-close-modal="bookAppointmentModal" aria-label="Close">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="book">
            <div class="modal-body">
                <?php if (empty($doctors) || empty($patients)): ?>
                    <p style="color: var(--danger); margin: 0;">
                        Please add at least one doctor and one patient before booking an appointment.
                    </p>
                <?php else: ?>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="bookDoctor">Doctor *</label>
                            <select id="bookDoctor" name="doctor_id" required>
                                <option value="">Select a doctor...</option>
                                <?php foreach ($doctors as $doc): ?>
                                    <option value="<?= (int) $doc['id'] ?>">
                                        <?= e($doc['name']) ?> — <?= e($doc['specialization']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label for="bookPatient">Patient *</label>
                            <select id="bookPatient" name="patient_id" required>
                                <option value="">Select a patient...</option>
                                <?php foreach ($patients as $pat): ?>
                                    <option value="<?= (int) $pat['id'] ?>"><?= e($pat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="bookDate">Date *</label>
                            <input type="date" id="bookDate" name="appointment_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="bookTime">Time *</label>
                            <input type="time" id="bookTime" name="appointment_time" value="10:00" required>
                        </div>
                        <div class="form-group full-width">
                            <label for="bookReason">Reason / Notes</label>
                            <textarea id="bookReason" name="reason" rows="2" placeholder="e.g. Routine consultation"></textarea>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="bookAppointmentModal">Close</button>
                <?php if (!empty($doctors) && !empty($patients)): ?>
                    <button type="submit" class="btn btn-primary">Book Appointment</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (new URLSearchParams(window.location.search).get('open') === 'book') {
        window.openModal('bookAppointmentModal');
    }
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>

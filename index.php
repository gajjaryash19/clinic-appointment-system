<?php
require_once __DIR__ . '/config/db.php';

$pdo = getDB();

$totalDoctors = (int) $pdo->query('SELECT COUNT(*) FROM doctors')->fetchColumn();
$totalPatients = (int) $pdo->query('SELECT COUNT(*) FROM patients')->fetchColumn();
$todayAppointmentsCount = (int) $pdo->query('SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()')->fetchColumn();

$todayStmt = $pdo->query("
    SELECT
        a.id,
        a.appointment_time,
        a.reason,
        a.status,
        d.name AS doctor_name,
        d.specialization,
        p.name AS patient_name
    FROM appointments a
    INNER JOIN doctors d ON a.doctor_id = d.id
    INNER JOIN patients p ON a.patient_id = p.id
    WHERE a.appointment_date = CURDATE()
    ORDER BY a.appointment_time ASC
");
$todayAppointments = $todayStmt->fetchAll();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>

<section class="welcome-banner">
    <div>
        <h2>Good <?= date('G') < 12 ? 'morning' : (date('G') < 18 ? 'afternoon' : 'evening') ?>.</h2>
        <p>Here is what is happening at the clinic today.</p>
    </div>
    <a href="appointments.php?open=book" class="btn btn-primary">Book an appointment</a>
</section>

<section class="stats-grid" aria-label="Clinic Overview">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Doctors</div>
            <div class="stat-value"><?= $totalDoctors ?></div>
        </div>
        <div class="stat-icon teal" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M16 11h6"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Total Patients</div>
            <div class="stat-value"><?= $totalPatients ?></div>
        </div>
        <div class="stat-icon blue" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Today's Appointments</div>
            <div class="stat-value"><?= $todayAppointmentsCount ?></div>
        </div>
        <div class="stat-icon amber" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        </div>
    </div>
</section>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">Quick Actions</h2>
    </div>
    <div class="card-body">
        <div class="quick-actions">
            <a href="appointments.php?open=book" class="btn btn-primary">+ Book Appointment</a>
            <a href="doctors.php?open=add" class="btn btn-secondary">+ Add Doctor</a>
            <a href="patients.php?open=add" class="btn btn-secondary">+ Register Patient</a>
        </div>
    </div>
</section>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">Today's Schedule (<?= date('M j, Y') ?>)</h2>
        <a href="appointments.php" class="btn btn-sm btn-secondary">View All Appointments</a>
    </div>
    <div class="table-responsive">
        <?php if (empty($todayAppointments)): ?>
            <div class="empty-state">No appointments scheduled for today.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Specialization</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($todayAppointments as $appt): ?>
                        <?php $badgeClass = 'badge-' . strtolower($appt['status']); ?>
                        <tr>
                            <td><?= e(date('g:i A', strtotime($appt['appointment_time']))) ?></td>
                            <td><strong><?= e($appt['patient_name']) ?></strong></td>
                            <td><?= e($appt['doctor_name']) ?></td>
                            <td><span class="badge badge-spec"><?= e($appt['specialization']) ?></span></td>
                            <td><?= e($appt['reason'] ?: '—') ?></td>
                            <td><span class="badge <?= e($badgeClass) ?>"><?= e($appt['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

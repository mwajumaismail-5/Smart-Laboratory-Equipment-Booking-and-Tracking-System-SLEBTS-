<?php require_role(['admin']); $bookings = $model->bookings(); $borrowings = $model->borrowings(); $maintenance = $model->maintenance(); ?>
<section class="content-grid">
    <article class="panel"><h2>Borrowing Report</h2><p class="metric"><?= count($borrowings) ?></p><p class="muted">Total issued equipment records.</p></article>
    <article class="panel"><h2>Request Report</h2><p class="metric"><?= count($bookings) ?></p><p class="muted">Total student booking requests.</p></article>
    <article class="panel"><h2>Maintenance Report</h2><p class="metric"><?= count($maintenance) ?></p><p class="muted">Total maintenance activities.</p></article>
</section>
<section class="panel"><h2>Recent Booking Activities</h2><div class="table-wrap"><table><thead><tr><th>Student</th><th>Equipment</th><th>Date</th><th>Status</th></tr></thead><tbody><?php foreach ($bookings as $b): ?><tr><td><?= e($b['student_name']) ?></td><td><?= e($b['equipment_name']) ?></td><td><?= e($b['request_date']) ?></td><td><span class="badge"><?= e($b['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></section>

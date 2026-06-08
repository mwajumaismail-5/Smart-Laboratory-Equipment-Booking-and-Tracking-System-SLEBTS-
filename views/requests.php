<?php require_role(['admin','technician']); $bookings = $model->bookings(); ?>
<section class="panel">
    <h2>Equipment Requests</h2>
    <div class="table-wrap"><table><thead><tr><th>Student</th><th>Equipment</th><th>Borrow</th><th>Return</th><th>Status</th><th>Purpose</th><th>Manage</th></tr></thead><tbody>
    <?php foreach ($bookings as $b): ?>
        <tr><td><?= e($b['student_name']) ?></td><td><?= e($b['equipment_name']) ?></td><td><?= e($b['borrow_date']) ?></td><td><?= e($b['return_date']) ?></td><td><span class="badge"><?= e($b['status']) ?></span></td><td><?= e($b['purpose']) ?></td>
        <td class="actions">
            <form method="post"><input type="hidden" name="action" value="update_booking"><input type="hidden" name="id" value="<?= e($b['id']) ?>"><input type="hidden" name="status" value="Approved"><button class="btn small">Approve</button></form>
            <form method="post"><input type="hidden" name="action" value="update_booking"><input type="hidden" name="id" value="<?= e($b['id']) ?>"><input type="hidden" name="status" value="Rejected"><button class="btn small danger">Reject</button></form>
            <?php if ($b['status'] === 'Approved'): ?><form method="post" class="issue-form"><input type="hidden" name="action" value="issue_equipment"><input type="hidden" name="booking_id" value="<?= e($b['id']) ?>"><input type="hidden" name="borrow_date" value="<?= e($b['borrow_date']) ?>"><input type="hidden" name="return_date" value="<?= e($b['return_date']) ?>"><input type="hidden" name="condition" value="Good"><button class="btn small secondary">Issue</button></form><?php endif; ?>
        </td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>

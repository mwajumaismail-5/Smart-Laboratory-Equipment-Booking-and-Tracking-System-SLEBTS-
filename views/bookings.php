<?php require_role(['student']); $studentId = $model->studentIdForUser($user['id']); $equipment = $model->equipment(); $bookings = $model->bookings($studentId); ?>
<section class="panel">
    <h2>Submit Booking Request</h2>
    <form method="post" class="grid-form">
        <input type="hidden" name="action" value="create_booking">
        <label>Equipment<select required name="equipment_id"><?php foreach ($equipment as $item): ?><option value="<?= e($item['id']) ?>" <?= (($_GET['equipment'] ?? '') == $item['id']) ? 'selected' : '' ?>><?= e($item['name']) ?> (<?= e($item['available_quantity']) ?> available)</option><?php endforeach; ?></select></label>
        <label>Borrowing Date<input required type="date" name="borrow_date"></label>
        <label>Expected Return<input required type="date" name="return_date"></label>
        <label class="wide">Purpose<textarea required name="purpose"></textarea></label>
        <button class="btn primary" type="submit">Submit Request</button>
    </form>
</section>
<section class="panel">
    <h2>Request Status and History</h2>
    <div class="table-wrap"><table><thead><tr><th>Equipment</th><th>Request Date</th><th>Borrow</th><th>Return</th><th>Status</th><th>Purpose</th></tr></thead><tbody>
    <?php foreach ($bookings as $b): ?><tr><td><?= e($b['equipment_name']) ?></td><td><?= e($b['request_date']) ?></td><td><?= e($b['borrow_date']) ?></td><td><?= e($b['return_date']) ?></td><td><span class="badge"><?= e($b['status']) ?></span></td><td><?= e($b['purpose']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
</section>
<section class="panel">
    <h2>Report Damaged Equipment</h2>
    <form method="post" class="grid-form">
        <input type="hidden" name="action" value="report_damage">
        <label>Equipment<select required name="equipment_id"><?php foreach ($equipment as $item): ?><option value="<?= e($item['id']) ?>"><?= e($item['name']) ?></option><?php endforeach; ?></select></label>
        <label class="wide">Damage Description<textarea required name="description"></textarea></label>
        <button class="btn secondary" type="submit">Submit Damage Report</button>
    </form>
</section>

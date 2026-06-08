<?php require_role(['admin','technician']); $borrowings = $model->borrowings(); ?>
<section class="panel">
    <h2>Borrowing and Return Tracking</h2>
    <div class="table-wrap"><table><thead><tr><th>Student</th><th>Equipment</th><th>Borrow Date</th><th>Expected Return</th><th>Actual Return</th><th>Condition</th><th>Return</th></tr></thead><tbody>
    <?php foreach ($borrowings as $b): ?>
        <tr><td><?= e($b['student_name']) ?></td><td><?= e($b['equipment_name']) ?></td><td><?= e($b['borrow_date']) ?></td><td><?= e($b['return_date']) ?></td><td><?= e($b['actual_return_date'] ?: 'Not returned') ?></td><td><?= e($b['condition']) ?></td>
        <td><?php if (!$b['actual_return_date']): ?><form method="post" class="return-form"><input type="hidden" name="action" value="return_equipment"><input type="hidden" name="id" value="<?= e($b['id']) ?>"><input type="date" required name="actual_return_date"><select name="condition"><option>Good</option><option>Damaged</option><option>Under maintenance</option></select><input name="notes" placeholder="Notes"><button class="btn small secondary">Record</button></form><?php else: ?><span class="badge">Returned</span><?php endif; ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>

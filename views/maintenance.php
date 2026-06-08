<?php require_role(['admin','technician']); $records = $model->maintenance(); $equipment = $model->equipment(); $editing = isset($_GET['edit']) ? $model->one('maintenance', (int) $_GET['edit']) : null; ?>
<section class="panel">
    <h2><?= $editing ? 'Edit Maintenance' : 'Add Maintenance Record' ?></h2>
    <form method="post" class="grid-form">
        <input type="hidden" name="action" value="save_maintenance"><input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
        <label>Equipment<select name="equipment_id"><?php foreach ($equipment as $item): ?><option value="<?= e($item['id']) ?>" <?= (($editing['equipment_id'] ?? '') == $item['id']) ? 'selected' : '' ?>><?= e($item['name']) ?></option><?php endforeach; ?></select></label>
        <label>Date<input required type="date" name="maintenance_date" value="<?= e($editing['maintenance_date'] ?? date('Y-m-d')) ?>"></label>
        <label>Status<select name="status"><option>Under maintenance</option><option>Fixed</option></select></label>
        <label class="wide">Problem Description<textarea required name="description"><?= e($editing['description'] ?? '') ?></textarea></label>
        <button class="btn primary">Save Record</button>
    </form>
</section>
<section class="panel"><h2>Maintenance Records</h2><div class="table-wrap"><table><thead><tr><th>Equipment</th><th>Description</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($records as $r): ?><tr><td><?= e($r['equipment_name']) ?></td><td><?= e($r['description']) ?></td><td><?= e($r['maintenance_date']) ?></td><td><span class="badge"><?= e($r['status']) ?></span></td><td class="actions"><a class="btn small" href="index.php?page=maintenance&edit=<?= e($r['id']) ?>">Edit</a><form method="post"><input type="hidden" name="action" value="delete_maintenance"><input type="hidden" name="id" value="<?= e($r['id']) ?>"><button class="btn small danger" data-confirm="Delete this record?">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></section>

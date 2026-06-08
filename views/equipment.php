<?php
$categories = $model->all('categories', 'name');
$equipment = $model->equipment($_GET['search'] ?? '', $_GET['category'] ?? '');
$editing = isset($_GET['edit']) ? $model->one('equipment', (int) $_GET['edit']) : null;
?>
<section class="toolbar-panel">
    <form class="inline-form" method="get">
        <input type="hidden" name="page" value="equipment">
        <input name="search" placeholder="Search equipment, location, description" value="<?= e($_GET['search'] ?? '') ?>">
        <select name="category"><option value="">All categories</option><?php foreach ($categories as $c): ?><option value="<?= e($c['id']) ?>" <?= (($_GET['category'] ?? '') == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
        <button class="btn secondary" type="submit">Search</button>
    </form>
</section>
<?php if (in_array($user['role'], ['admin','technician'], true)): ?>
<section class="panel">
    <h2><?= $editing ? 'Edit Equipment' : 'Add Equipment' ?></h2>
    <form method="post" class="grid-form">
        <input type="hidden" name="action" value="save_equipment">
        <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
        <label>Name<input required name="name" value="<?= e($editing['name'] ?? '') ?>"></label>
        <label>Category<select required name="category_id"><?php foreach ($categories as $c): ?><option value="<?= e($c['id']) ?>" <?= (($editing['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></label>
        <label>Quantity<input required type="number" min="0" name="quantity" value="<?= e($editing['quantity'] ?? '') ?>"></label>
        <label>Available<input required type="number" min="0" name="available_quantity" value="<?= e($editing['available_quantity'] ?? '') ?>"></label>
        <label>Condition<select name="condition"><option>Good</option><option>Damaged</option><option>Under maintenance</option></select></label>
        <label>Location<input required name="location" value="<?= e($editing['location'] ?? '') ?>"></label>
        <label class="wide">Description<textarea name="description"><?= e($editing['description'] ?? '') ?></textarea></label>
        <button class="btn primary" type="submit">Save Equipment</button>
    </form>
</section>
<?php endif; ?>
<section class="panel">
    <h2>Equipment Catalogue</h2>
    <div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Qty</th><th>Available</th><th>Condition</th><th>Location</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($equipment as $row): ?>
        <tr>
            <td>EQ-<?= e(str_pad($row['id'], 4, '0', STR_PAD_LEFT)) ?></td><td><?= e($row['name']) ?></td><td><?= e($row['category_name']) ?></td><td><?= e($row['quantity']) ?></td><td><?= e($row['available_quantity']) ?></td><td><span class="badge"><?= e($row['condition']) ?></span></td><td><?= e($row['location']) ?></td>
            <td class="actions">
                <?php if ($user['role'] === 'student' && (int) $row['available_quantity'] > 0): ?><a class="btn small" href="index.php?page=bookings&equipment=<?= e($row['id']) ?>">Request</a><?php endif; ?>
                <?php if (in_array($user['role'], ['admin','technician'], true)): ?><a class="btn small" href="index.php?page=equipment&edit=<?= e($row['id']) ?>">Edit</a><?php endif; ?>
                <?php if ($user['role'] === 'admin'): ?><form method="post"><input type="hidden" name="action" value="delete_equipment"><input type="hidden" name="id" value="<?= e($row['id']) ?>"><button class="btn small danger" data-confirm="Delete this equipment?">Delete</button></form><?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>

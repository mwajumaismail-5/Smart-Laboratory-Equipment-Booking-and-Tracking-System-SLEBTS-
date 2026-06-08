<?php $counts = $model->counts(); $notes = $user['role'] === 'student' ? $model->notifications($user['id']) : []; ?>
<section class="stats-grid">
    <?php foreach ([['Total Equipment','equipment'],['Available','available'],['Borrowed','borrowed'],['Pending Requests','pending'],['Damaged','damaged'],['Maintenance','maintenance']] as $item): ?>
        <article class="stat-card">
            <span><?= e($item[0]) ?></span>
            <strong><?= e($counts[$item[1]]) ?></strong>
        </article>
    <?php endforeach; ?>
</section>
<section class="content-grid">
    <article class="panel">
        <h2>Operational Overview</h2>
        <div class="bar-list">
            <div><span style="width:<?= min(100, $counts['available'] * 8) ?>%"></span><label>Available stock</label></div>
            <div><span style="width:<?= min(100, $counts['borrowed'] * 12) ?>%"></span><label>Borrowed stock</label></div>
            <div><span style="width:<?= min(100, $counts['pending'] * 18) ?>%"></span><label>Pending requests</label></div>
        </div>
    </article>
    <article class="panel">
        <h2><?= $user['role'] === 'student' ? 'Notifications' : 'System Activity' ?></h2>
        <?php if ($user['role'] === 'student'): ?>
            <?php foreach ($notes as $note): ?><p class="activity"><?= e($note['message']) ?></p><?php endforeach; ?>
            <?php if (!$notes): ?><p class="muted">No notifications yet.</p><?php endif; ?>
        <?php else: ?>
            <p class="activity">Laboratory stock and request activity is ready for daily review.</p>
            <p class="activity">Use the sidebar to approve requests, issue equipment, record returns, and manage maintenance.</p>
        <?php endif; ?>
    </article>
</section>

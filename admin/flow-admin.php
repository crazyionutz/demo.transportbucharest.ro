<?php
declare(strict_types=1);

/** v1.4 admin screens for the basic demo flow: statuses & assignment, vehicles & drivers, outbox & reset. */

function flow_is_owner_admin(): bool
{
    $id = (int)($_SESSION['admin_id'] ?? 0);
    if ($id <= 0) { return false; }
    return $id === (int)q('SELECT MIN(id) FROM ' . t('admins'))->fetchColumn();
}

/** Screens the public demo admin may not open (passwords, e-mails, demo settings). */
function flow_blocked_for_demo_admin(): array { return ['email', 'account', 'demo-baseline']; }

function flow_admin_booking_post(array $b): void
{
    $statuses = flow_statuses();
    $status = post('status', 12);
    if (!isset($statuses[$status])) { flash('Unknown status.', 'err'); redirect(admin_url('booking', ['id' => $b['id']])); }
    $driver = (int)post('driver_id', 10) ?: null;
    $vehicle = (int)post('vehicle_id', 10) ?: null;
    if ($driver && !q('SELECT 1 FROM ' . t('drivers') . ' WHERE id = ?', [$driver])->fetchColumn()) { $driver = null; }
    if ($vehicle && !q('SELECT 1 FROM ' . t('vehicles') . ' WHERE id = ?', [$vehicle])->fetchColumn()) { $vehicle = null; }
    $price = preg_replace('/[^0-9.,€ A-Za-z]/u', '', post('price', 20));
    if ($status === 'assigned' && (!$driver || !$vehicle)) { flash('Choose a driver and a vehicle before setting “Driver assigned”.', 'err'); redirect(admin_url('booking', ['id' => $b['id']])); }
    q('UPDATE ' . t('bookings') . ' SET status = ?, driver_id = ?, vehicle_id = ?, price = ?, updated_at = NOW() WHERE id = ?', [$status, $driver, $vehicle, $price, $b['id']]);
    $msg = 'Booking ' . $b['ref'] . ' saved.';
    if ($status !== $b['status']) {
        $nb = q('SELECT * FROM ' . t('bookings') . ' WHERE id = ?', [$b['id']])->fetch();
        if ($nb && flow_is_demo_address((string)$nb['email'])) {
            flow_notify_status($nb, $status);
            $msg .= ' The client notification was simulated (see Demo outbox & reset).';
        } else {
            $msg .= ' No notification: visitor bookings have no stored contact data in the demo.';
        }
    }
    flash($msg);
    redirect(admin_url('booking', ['id' => $b['id']]));
}

function flow_admin_booking_panel(array $b): string
{
    $drivers = q('SELECT id, name FROM ' . t('drivers') . ' WHERE active = 1 ORDER BY name')->fetchAll();
    $vehicles = q('SELECT id, name, plate, seats FROM ' . t('vehicles') . ' WHERE active = 1 ORDER BY name')->fetchAll();
    $h = '<section class="panel"><h2>Status &amp; assignment ' . flow_status_badge((string)$b['status']) . '</h2><form method="post" class="aform">' . csrf_field() . '<input type="hidden" name="do" value="flow">';
    $h .= '<div class="grid-2"><label>Status <select name="status">';
    foreach (flow_statuses() as $k => $l) { $h .= '<option value="' . e($k) . '"' . ($b['status'] === $k ? ' selected' : '') . '>' . e($l) . '</option>'; }
    $h .= '</select></label><label>Price <input name="price" maxlength="20" value="' . e((string)$b['price']) . '" placeholder="e.g. 30 €"></label>';
    $h .= '<label>Driver <select name="driver_id"><option value="">—</option>';
    foreach ($drivers as $d) { $h .= '<option value="' . (int)$d['id'] . '"' . ((int)$b['driver_id'] === (int)$d['id'] ? ' selected' : '') . '>' . e($d['name']) . '</option>'; }
    $h .= '</select></label><label>Vehicle <select name="vehicle_id"><option value="">—</option>';
    foreach ($vehicles as $v) { $h .= '<option value="' . (int)$v['id'] . '"' . ((int)$b['vehicle_id'] === (int)$v['id'] ? ' selected' : '') . '>' . e($v['name'] . ' · ' . $v['plate'] . ' · ' . $v['seats'] . ' seats') . '</option>'; }
    $h .= '</select></label></div><p class="muted small">Payment: ' . e($b['payment'] ?: 'not paid') . '. ' . (DEMO_MODE ? 'Changing the status of a demo-client booking writes a simulated e-mail to the outbox; nothing is really sent.' : 'Statuses and assignments are your own working notes; no e-mail is sent when you change them.') . '</p>';
    $h .= '<button class="btn" type="submit">Save status</button></form></section>';
    return $h;
}

function sec_fleet(bool $isPost): void
{
    if ($isPost) {
        $do = post('do', 20);
        if ($do === 'add_vehicle' && post('name', 120) !== '') {
            q('INSERT INTO ' . t('vehicles') . ' (name, plate, seats, active) VALUES (?, ?, ?, 1)', [post('name', 120), strtoupper(post('plate', 20)), max(1, min(60, (int)post('seats', 3)))]);
            flash('Vehicle added.');
        } elseif ($do === 'add_driver' && post('name', 120) !== '') {
            q('INSERT INTO ' . t('drivers') . ' (name, phone, languages, active) VALUES (?, ?, ?, 1)', [post('name', 120), post('phone', 40), post('languages', 80)]);
            flash('Driver added.');
        } elseif (in_array($do, ['toggle_vehicle', 'toggle_driver', 'del_vehicle', 'del_driver'], true)) {
            $tbl = str_ends_with($do, 'vehicle') ? 'vehicles' : 'drivers';
            $col = $tbl === 'vehicles' ? 'vehicle_id' : 'driver_id';
            $id = (int)post('id', 10);
            if (str_starts_with($do, 'toggle')) { q('UPDATE ' . t($tbl) . ' SET active = 1 - active WHERE id = ?', [$id]); flash('Saved.'); }
            else { q('UPDATE ' . t('bookings') . " SET $col = NULL WHERE $col = ?", [$id]); q('DELETE FROM ' . t($tbl) . ' WHERE id = ?', [$id]); flash('Deleted.'); }
        } else { flash('Write a name first.', 'err'); }
        redirect(admin_url('fleet'));
    }
    $veh = q('SELECT * FROM ' . t('vehicles') . ' ORDER BY id')->fetchAll();
    $drv = q('SELECT * FROM ' . t('drivers') . ' ORDER BY id')->fetchAll();
    admin_head('Vehicles & drivers', 'fleet');
    $tog = fn($do, $id, $label) => '<form method="post" class="inline">' . csrf_field() . '<input type="hidden" name="do" value="' . $do . '"><input type="hidden" name="id" value="' . (int)$id . '"><button class="btn btn-sm btn-light" type="submit">' . e($label) . '</button></form>';
    ?>
    <p class="muted"><?= DEMO_MODE ? 'Demo: vehicles and drivers are simple records that the operator assigns to bookings. Drivers do not have their own login in the demo (the full version has a driver app).' : 'Vehicles and drivers are simple records that you assign to bookings. Drivers do not have their own login.' ?></p>
    <div class="grid-2">
    <section class="panel"><h2>Vehicles</h2>
      <table class="list cards2"><thead><tr><th>Vehicle</th><th>Plate</th><th>Seats</th><th></th></tr></thead><tbody>
      <?php foreach ($veh as $v): ?><tr<?= $v['active'] ? '' : ' class="muted"' ?>><td><?= e($v['name']) ?></td><td><?= e($v['plate']) ?></td><td><?= (int)$v['seats'] ?></td>
        <td><?= $tog('toggle_vehicle', $v['id'], $v['active'] ? 'Hide' : 'Show') ?> <?= confirm_btn('Delete', admin_url('fleet'), ['do' => 'del_vehicle', 'id' => $v['id']], 'Delete this vehicle?') ?></td></tr><?php endforeach; ?>
      </tbody></table>
      <form method="post" class="aform"><?= csrf_field() ?><input type="hidden" name="do" value="add_vehicle">
        <label>Vehicle <input name="name" maxlength="120" required placeholder="e.g. Toyota Corolla (sedan)"></label>
        <label>Plate <input name="plate" maxlength="20" placeholder="B 404 DEM"></label>
        <label>Seats <input type="number" name="seats" min="1" max="60" value="4"></label>
        <button class="btn" type="submit">Add vehicle</button></form>
    </section>
    <section class="panel"><h2>Drivers</h2>
      <table class="list cards2"><thead><tr><th>Driver</th><th>Phone</th><th>Languages</th><th></th></tr></thead><tbody>
      <?php foreach ($drv as $d): ?><tr<?= $d['active'] ? '' : ' class="muted"' ?>><td><?= e($d['name']) ?></td><td><?= e($d['phone']) ?></td><td><?= e($d['languages']) ?></td>
        <td><?= $tog('toggle_driver', $d['id'], $d['active'] ? 'Hide' : 'Show') ?> <?= confirm_btn('Delete', admin_url('fleet'), ['do' => 'del_driver', 'id' => $d['id']], 'Delete this driver?') ?></td></tr><?php endforeach; ?>
      </tbody></table>
      <form method="post" class="aform"><?= csrf_field() ?><input type="hidden" name="do" value="add_driver">
        <label>Name <input name="name" maxlength="120" required placeholder="Fictitious name"></label>
        <label>Phone <input name="phone" maxlength="40" placeholder="+40 700 000 009"></label>
        <label>Languages <input name="languages" maxlength="80" placeholder="RO, EN"></label>
        <button class="btn" type="submit">Add driver</button></form>
      <?php if (DEMO_MODE): ?><p class="muted small">Please use fictitious names only. Demo data resets daily.</p><?php endif; ?>
    </section>
    </div>
    <?php
    admin_foot();
}

function sec_outbox(bool $isPost): void
{
    if ($isPost && post('do') === 'reset') {
        $last = (int)($_SESSION['flow_reset_at'] ?? 0);
        if (time() - $last < 30) { flash('The demo was just reset. Wait a few seconds.', 'err'); redirect(admin_url('outbox')); }
        $_SESSION['flow_reset_at'] = time();
        flow_reset_all();
        flash('Demo data reset to the seed state (bookings, vehicles, drivers, outbox' . (demo_baseline_exists() ? ', and the saved demo baseline' : '') . ').');
        redirect(admin_url('outbox'));
    }
    $rows = q('SELECT * FROM ' . t('outbox') . ' ORDER BY created_at DESC, id DESC LIMIT 200')->fetchAll();
    admin_head('Demo outbox & reset', 'outbox');
    $s = flow_state();
    ?>
    <div class="panel"><p><strong>No real e-mail or payment leaves this demo.</strong> Every message the system would send is listed here instead (simulated).</p>
    <p class="muted small">Demo data resets daily (Datele demo se resetează zilnic) — last seed: <?= e(isset($s['seeded_at']) ? date('Y-m-d H:i', (int)$s['seeded_at']) : '—') ?> (server time). Changes are also reverted 30 minutes after the first change when a demo baseline is saved.</p>
    <?= confirm_btn('Reset demo data now', admin_url('outbox'), ['do' => 'reset'], 'Reset all demo data to the seed state now? Everything changed since the last reset is lost.', 'btn-danger') ?>
    </div>
    <div class="table-wrap"><table class="list cards2">
      <thead><tr><th>Time</th><th>To</th><th>Subject / message</th><th>Booking</th></tr></thead><tbody>
      <?php foreach ($rows as $r): ?><tr><td><?= e(substr($r['created_at'], 0, 16)) ?></td><td><?= e($r['recipient']) ?></td>
        <td><strong><?= e($r['subject']) ?></strong><br><small class="muted"><?= nl2br(e($r['body'])) ?></small></td><td><?= e($r['booking_ref']) ?></td></tr><?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="5" class="muted">The outbox is empty.</td></tr><?php endif; ?>
      </tbody></table></div>
    <?php
    admin_foot();
}

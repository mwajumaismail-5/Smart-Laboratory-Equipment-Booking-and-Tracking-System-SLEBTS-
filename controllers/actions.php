<?php
$action = $_POST['action'] ?? '';

try {
    if ($action === 'login') {
        $user = $model->findUserByEmail(trim($_POST['email']));
        if ($user && password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
            redirect_to('dashboard');
        }
        flash('danger', 'Invalid email or password.');
        redirect_to('login');
    }

    if ($action === 'register') {
        $db->beginTransaction();
        $stmt = $db->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([trim($_POST['name']), trim($_POST['email']), password_hash($_POST['password'], PASSWORD_DEFAULT), 'student']);
        $userId = (int) $db->lastInsertId();
        $stmt = $db->prepare('INSERT INTO students (user_id, student_number, course, year) VALUES (?, ?, ?, ?)');
        $stmt->execute([$userId, trim($_POST['student_number']), trim($_POST['course']), (int) $_POST['year']]);
        $db->commit();
        flash('success', 'Account created. You can now sign in.');
        redirect_to('login');
    }

    require_login();

    if ($action === 'save_user') {
        require_role(['admin']);
        $id = (int) ($_POST['id'] ?? 0);
        if ($id) {
            $sql = $_POST['password'] ? 'UPDATE users SET name=?, email=?, role=?, password=? WHERE id=?' : 'UPDATE users SET name=?, email=?, role=? WHERE id=?';
            $params = $_POST['password']
                ? [$_POST['name'], $_POST['email'], $_POST['role'], password_hash($_POST['password'], PASSWORD_DEFAULT), $id]
                : [$_POST['name'], $_POST['email'], $_POST['role'], $id];
            $db->prepare($sql)->execute($params);
        } else {
            $db->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)')->execute([$_POST['name'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['role']]);
        }
        flash('success', 'User saved successfully.');
        redirect_to('users');
    }

    if ($action === 'delete_user') {
        require_role(['admin']);
        $model->delete('users', (int) $_POST['id']);
        flash('success', 'User deleted.');
        redirect_to('users');
    }

    if ($action === 'save_student') {
        require_role(['admin']);
        $id = (int) ($_POST['id'] ?? 0);
        $db->prepare('UPDATE students SET student_number=?, course=?, year=? WHERE id=?')->execute([$_POST['student_number'], $_POST['course'], (int) $_POST['year'], $id]);
        flash('success', 'Student profile updated.');
        redirect_to('students');
    }

    if ($action === 'save_technician') {
        require_role(['admin']);
        $id = (int) ($_POST['id'] ?? 0);
        if ($id) {
            $db->prepare('UPDATE technicians SET department=? WHERE id=?')->execute([$_POST['department'], $id]);
        } else {
            $db->prepare('INSERT INTO technicians (user_id, department) VALUES (?, ?)')->execute([(int) $_POST['user_id'], $_POST['department']]);
        }
        flash('success', 'Technician record saved.');
        redirect_to('technicians');
    }

    if ($action === 'save_category') {
        require_role(['admin']);
        $id = (int) ($_POST['id'] ?? 0);
        if ($id) {
            $db->prepare('UPDATE categories SET name=? WHERE id=?')->execute([$_POST['name'], $id]);
        } else {
            $db->prepare('INSERT INTO categories (name) VALUES (?)')->execute([$_POST['name']]);
        }
        flash('success', 'Category saved.');
        redirect_to('categories');
    }

    if ($action === 'delete_category') {
        require_role(['admin']);
        $model->delete('categories', (int) $_POST['id']);
        flash('success', 'Category deleted.');
        redirect_to('categories');
    }

    if ($action === 'save_equipment') {
        require_role(['admin', 'technician']);
        $id = (int) ($_POST['id'] ?? 0);
        $categoryName = $model->one('categories', (int) $_POST['category_id'])['name'] ?? '';
        $params = [$_POST['name'], (int) $_POST['category_id'], $categoryName, $_POST['description'], (int) $_POST['quantity'], (int) $_POST['available_quantity'], $_POST['condition'], $_POST['location']];
        if ($id) {
            $params[] = $id;
            $db->prepare('UPDATE equipment SET name=?, category_id=?, category=?, description=?, quantity=?, available_quantity=?, `condition`=?, location=? WHERE id=?')->execute($params);
        } else {
            $db->prepare('INSERT INTO equipment (name, category_id, category, description, quantity, available_quantity, `condition`, location) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')->execute($params);
        }
        flash('success', 'Equipment saved successfully.');
        redirect_to('equipment');
    }

    if ($action === 'delete_equipment') {
        require_role(['admin']);
        $model->delete('equipment', (int) $_POST['id']);
        flash('success', 'Equipment deleted.');
        redirect_to('equipment');
    }

    if ($action === 'create_booking') {
        require_role(['student']);
        $studentId = $model->studentIdForUser(current_user()['id']);
        $db->prepare("INSERT INTO bookings (student_id, equipment_id, request_date, borrow_date, return_date, status, purpose) VALUES (?, ?, CURDATE(), ?, ?, 'Pending', ?)")->execute([$studentId, (int) $_POST['equipment_id'], $_POST['borrow_date'], $_POST['return_date'], $_POST['purpose']]);
        flash('success', 'Booking request submitted.');
        redirect_to('bookings');
    }

    if ($action === 'update_booking') {
        require_role(['admin', 'technician']);
        $bookingId = (int) $_POST['id'];
        $status = $_POST['status'];
        $booking = $model->one('bookings', $bookingId);
        $db->prepare('UPDATE bookings SET status=? WHERE id=?')->execute([$status, $bookingId]);
        $student = $model->one('students', (int) $booking['student_id']);
        $equipment = $model->one('equipment', (int) $booking['equipment_id']);
        if ($status === 'Approved') {
            $model->createNotification((int) $student['user_id'], "Your request for {$equipment['name']} was approved.");
        }
        if ($status === 'Rejected') {
            $model->createNotification((int) $student['user_id'], "Your request for {$equipment['name']} was rejected.");
        }
        flash('success', 'Request status updated.');
        redirect_to('requests');
    }

    if ($action === 'issue_equipment') {
        require_role(['admin', 'technician']);
        $booking = $model->one('bookings', (int) $_POST['booking_id']);
        $equipment = $model->one('equipment', (int) $booking['equipment_id']);
        if ((int) $equipment['available_quantity'] < 1) {
            flash('danger', 'No available quantity for this equipment.');
            redirect_to('requests');
        }
        $db->beginTransaction();
        $db->prepare('INSERT INTO borrowings (booking_id, borrow_date, return_date, `condition`) VALUES (?, ?, ?, ?)')->execute([(int) $_POST['booking_id'], $_POST['borrow_date'], $_POST['return_date'], $_POST['condition']]);
        $db->prepare('UPDATE equipment SET available_quantity = available_quantity - 1 WHERE id=?')->execute([(int) $booking['equipment_id']]);
        $db->prepare("UPDATE bookings SET status='Approved' WHERE id=?")->execute([(int) $_POST['booking_id']]);
        $db->commit();
        flash('success', 'Equipment issued and stock updated.');
        redirect_to('borrowings');
    }

    if ($action === 'return_equipment') {
        require_role(['admin', 'technician']);
        $borrowing = $model->one('borrowings', (int) $_POST['id']);
        $booking = $model->one('bookings', (int) $borrowing['booking_id']);
        $db->beginTransaction();
        $db->prepare('UPDATE borrowings SET actual_return_date=?, `condition`=?, notes=? WHERE id=?')->execute([$_POST['actual_return_date'], $_POST['condition'], $_POST['notes'], (int) $_POST['id']]);
        $db->prepare("UPDATE bookings SET status='Returned' WHERE id=?")->execute([(int) $borrowing['booking_id']]);
        $db->prepare('UPDATE equipment SET available_quantity = LEAST(quantity, available_quantity + 1), `condition`=? WHERE id=?')->execute([$_POST['condition'], (int) $booking['equipment_id']]);
        $db->commit();
        flash('success', 'Return recorded and availability updated.');
        redirect_to('borrowings');
    }

    if ($action === 'save_maintenance') {
        require_role(['admin', 'technician']);
        $id = (int) ($_POST['id'] ?? 0);
        if ($id) {
            $db->prepare('UPDATE maintenance SET equipment_id=?, description=?, maintenance_date=?, status=? WHERE id=?')->execute([(int) $_POST['equipment_id'], $_POST['description'], $_POST['maintenance_date'], $_POST['status'], $id]);
        } else {
            $db->prepare('INSERT INTO maintenance (equipment_id, description, maintenance_date, status) VALUES (?, ?, ?, ?)')->execute([(int) $_POST['equipment_id'], $_POST['description'], $_POST['maintenance_date'], $_POST['status']]);
        }
        flash('success', 'Maintenance record saved.');
        redirect_to('maintenance');
    }

    if ($action === 'delete_maintenance') {
        require_role(['admin', 'technician']);
        $model->delete('maintenance', (int) $_POST['id']);
        flash('success', 'Maintenance record deleted.');
        redirect_to('maintenance');
    }

    if ($action === 'report_damage') {
        require_role(['student']);
        $db->prepare("INSERT INTO maintenance (equipment_id, description, maintenance_date, status) VALUES (?, ?, CURDATE(), 'Under maintenance')")->execute([(int) $_POST['equipment_id'], $_POST['description']]);
        $db->prepare("UPDATE equipment SET `condition`='Damaged' WHERE id=?")->execute([(int) $_POST['equipment_id']]);
        flash('success', 'Damage report sent to the laboratory team.');
        redirect_to('bookings');
    }
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    flash('danger', 'Action failed: ' . $e->getMessage());
    redirect_to($_GET['page'] ?? 'dashboard');
}

redirect_to('dashboard');

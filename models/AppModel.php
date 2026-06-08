<?php
class AppModel
{
    public function __construct(private PDO $db) {}

    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function counts(): array
    {
        return [
            'equipment' => (int) $this->db->query('SELECT COUNT(*) FROM equipment')->fetchColumn(),
            'available' => (int) $this->db->query('SELECT COALESCE(SUM(available_quantity),0) FROM equipment')->fetchColumn(),
            'borrowed' => (int) $this->db->query('SELECT COALESCE(SUM(quantity - available_quantity),0) FROM equipment')->fetchColumn(),
            'pending' => (int) $this->db->query("SELECT COUNT(*) FROM bookings WHERE status='Pending'")->fetchColumn(),
            'damaged' => (int) $this->db->query("SELECT COUNT(*) FROM equipment WHERE `condition`='Damaged'")->fetchColumn(),
            'maintenance' => (int) $this->db->query('SELECT COUNT(*) FROM maintenance')->fetchColumn(),
        ];
    }

    public function all(string $table, string $order = 'id DESC'): array
    {
        return $this->db->query("SELECT * FROM {$table} ORDER BY {$order}")->fetchAll();
    }

    public function one(string $table, int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function delete(string $table, int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function users(): array
    {
        return $this->db->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
    }

    public function students(): array
    {
        return $this->db->query('SELECT s.*, u.name, u.email FROM students s JOIN users u ON u.id=s.user_id ORDER BY s.id DESC')->fetchAll();
    }

    public function technicians(): array
    {
        return $this->db->query('SELECT t.*, u.name, u.email FROM technicians t JOIN users u ON u.id=t.user_id ORDER BY t.id DESC')->fetchAll();
    }

    public function equipment(string $search = '', string $category = ''): array
    {
        $sql = 'SELECT e.*, c.name AS category_name FROM equipment e LEFT JOIN categories c ON c.id=e.category_id WHERE 1=1';
        $params = [];
        if ($search !== '') {
            $sql .= ' AND (e.name LIKE ? OR e.description LIKE ? OR e.location LIKE ?)';
            array_push($params, "%{$search}%", "%{$search}%", "%{$search}%");
        }
        if ($category !== '') {
            $sql .= ' AND e.category_id = ?';
            $params[] = $category;
        }
        $sql .= ' ORDER BY e.name';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function bookings(?int $studentId = null): array
    {
        $sql = "SELECT b.*, u.name AS student_name, e.name AS equipment_name
                FROM bookings b
                JOIN students s ON s.id=b.student_id
                JOIN users u ON u.id=s.user_id
                JOIN equipment e ON e.id=b.equipment_id";
        $params = [];
        if ($studentId) {
            $sql .= ' WHERE b.student_id = ?';
            $params[] = $studentId;
        }
        $sql .= ' ORDER BY b.request_date DESC, b.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function borrowings(?int $studentId = null): array
    {
        $sql = "SELECT br.*, b.status, u.name AS student_name, e.name AS equipment_name
                FROM borrowings br
                JOIN bookings b ON b.id=br.booking_id
                JOIN students s ON s.id=b.student_id
                JOIN users u ON u.id=s.user_id
                JOIN equipment e ON e.id=b.equipment_id";
        $params = [];
        if ($studentId) {
            $sql .= ' WHERE b.student_id = ?';
            $params[] = $studentId;
        }
        $sql .= ' ORDER BY br.borrow_date DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function maintenance(): array
    {
        return $this->db->query('SELECT m.*, e.name AS equipment_name FROM maintenance m JOIN equipment e ON e.id=m.equipment_id ORDER BY m.maintenance_date DESC, m.id DESC')->fetchAll();
    }

    public function notifications(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY id DESC LIMIT 10');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function studentIdForUser(int $userId): ?int
    {
        $stmt = $this->db->prepare('SELECT id FROM students WHERE user_id=?');
        $stmt->execute([$userId]);
        $id = $stmt->fetchColumn();
        return $id ? (int) $id : null;
    }

    public function createNotification(int $userId, string $message): void
    {
        $stmt = $this->db->prepare("INSERT INTO notifications (user_id, message, status) VALUES (?, ?, 'Unread')");
        $stmt->execute([$userId, $message]);
    }
}

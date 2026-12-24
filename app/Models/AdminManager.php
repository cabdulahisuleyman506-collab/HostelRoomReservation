<?php

declare(strict_types=1);

require_once PROJECT_ROOT . '/app/Core/RoomImages.php';

final class AdminConflict extends RuntimeException {}
final class AdminNotFound extends RuntimeException {}

final class AdminManager
{
    public function __construct(private PDO $pdo) {}

    public function authenticate(string $username, string $password): ?int
    {
        $q = $this->pdo->prepare('SELECT id, password_hash FROM admins WHERE username = ? LIMIT 1');
        $q->execute([$username]);
        $admin = $q->fetch();
        if (!$admin || !password_verify($password, $admin['password_hash'])) return null;
        return (int) $admin['id'];
    }

    public function exists(int $id): bool
    {
        $q=$this->pdo->prepare('SELECT id FROM admins WHERE id=?');
        $q->execute([$id]);
        return $q->fetchColumn() !== false;
    }

    public function dashboard(): array
    {
        $q=$this->pdo->prepare('SELECT COUNT(*) AS total, COALESCE(SUM(is_active = 1), 0) AS active FROM rooms'); $q->execute(); $roomCounts=$q->fetch();
        $q=$this->pdo->prepare("SELECT COUNT(*) AS total, COALESCE(SUM(status = 'pending'), 0) AS pending FROM reservations"); $q->execute(); $requestCounts=$q->fetch();
        $q=$this->pdo->prepare('SELECT r.id, r.reference_code, r.guest_name, r.check_in, r.check_out, r.guest_count, r.status, r.created_at, rooms.name AS room_name FROM reservations r JOIN rooms ON rooms.id = r.room_id ORDER BY r.created_at DESC, r.id DESC LIMIT 5'); $q->execute(); $recent=$q->fetchAll();
        return ['rooms'=>$roomCounts, 'requests'=>$requestCounts, 'recent'=>$recent];
    }

    public function rooms(): array
    {
        $q=$this->pdo->prepare('SELECT id, name, room_type, capacity, price_per_night, image_path, is_active FROM rooms ORDER BY id'); $q->execute(); return $q->fetchAll();
    }

    public function room(int $id): ?array
    {
        $q=$this->pdo->prepare('SELECT id, name, room_type, description, capacity, price_per_night, image_path, is_active FROM rooms WHERE id = ?');
        $q->execute([$id]); return $q->fetch() ?: null;
    }

    public function saveRoom(?int $id, array $data): void
    {
        if ($id === null) {
            $q=$this->pdo->prepare('INSERT INTO rooms (name, room_type, description, capacity, price_per_night, image_path, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $q->execute([$data['name'],$data['room_type'],$data['description'],$data['capacity'],$data['price_per_night'],$data['image_path'] ?: null,$data['is_active']]);
            return;
        }
        $this->pdo->beginTransaction();
        try {
            $q=$this->pdo->prepare('SELECT id FROM rooms WHERE id = ? FOR UPDATE'); $q->execute([$id]);
            if (!$q->fetch()) throw new AdminNotFound('Room not found.');
            $q=$this->pdo->prepare('UPDATE rooms SET name=?, room_type=?, description=?, capacity=?, price_per_night=?, image_path=?, is_active=? WHERE id=?');
            $q->execute([$data['name'],$data['room_type'],$data['description'],$data['capacity'],$data['price_per_night'],$data['image_path'] ?: null,$data['is_active'],$id]);
            $this->pdo->commit();
        } catch (Throwable $e) { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); throw $e; }
    }

    public function deleteRoom(int $id): void
    {
        $this->pdo->beginTransaction();
        try {
            $q=$this->pdo->prepare('SELECT id FROM rooms WHERE id=? FOR UPDATE'); $q->execute([$id]);
            if (!$q->fetch()) throw new AdminNotFound('Room not found.');
            $q=$this->pdo->prepare('SELECT id FROM reservations WHERE room_id=? LIMIT 1 FOR UPDATE'); $q->execute([$id]);
            if ($q->fetch()) throw new AdminConflict('This room has reservation history. Deactivate it instead.');
            $q=$this->pdo->prepare('DELETE FROM rooms WHERE id=?'); $q->execute([$id]); $this->pdo->commit();
        } catch (Throwable $e) { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); throw $e; }
    }

    public function requests(string $search = '', string $status = ''): array
    {
        $sql='SELECT r.id, r.reference_code, r.guest_name, r.check_in, r.check_out, r.guest_count, r.status, r.created_at, rooms.name AS room_name FROM reservations r JOIN rooms ON rooms.id=r.room_id WHERE 1=1';
        $params=[];
        if ($search !== '') { $sql .= " AND (r.guest_name LIKE ? ESCAPE '!' OR r.reference_code LIKE ? ESCAPE '!')"; $term='%'.str_replace(['!','%','_'],['!!','!%','!_'],$search).'%'; $params[]=$term; $params[]=$term; }
        if ($status !== '') { $sql .= ' AND r.status = ?'; $params[]=$status; }
        $sql .= ' ORDER BY r.created_at DESC, r.id DESC';
        $q=$this->pdo->prepare($sql); $q->execute($params); return $q->fetchAll();
    }

    public function request(int $id): ?array
    {
        $q=$this->pdo->prepare('SELECT r.*, rooms.name AS room_name, rooms.image_path AS room_image_path FROM reservations r JOIN rooms ON rooms.id=r.room_id WHERE r.id=?'); $q->execute([$id]); return $q->fetch() ?: null;
    }

    public function changeStatus(int $id, string $status): void
    {
        $this->pdo->beginTransaction();
        try {
            $q=$this->pdo->prepare('SELECT room_id FROM reservations WHERE id=?'); $q->execute([$id]); $roomId=$q->fetchColumn();
            if ($roomId === false) throw new AdminNotFound('Request not found.');
            // Always lock the room first, matching guest reservation creation.
            $q=$this->pdo->prepare('SELECT is_active, capacity FROM rooms WHERE id=? FOR UPDATE'); $q->execute([$roomId]); $room=$q->fetch();
            if (!$room) throw new AdminNotFound('Room not found.');
            $q=$this->pdo->prepare('SELECT room_id, status, check_in, check_out, guest_count FROM reservations WHERE id=? FOR UPDATE'); $q->execute([$id]); $request=$q->fetch();
            if (!$request || (int)$request['room_id'] !== (int)$roomId) throw new AdminNotFound('Request not found.');
            $transitions=['pending'=>['approved','rejected','cancelled'], 'approved'=>['cancelled'], 'rejected'=>[], 'cancelled'=>[]];
            if (!in_array($status, $transitions[$request['status']] ?? [], true)) throw new AdminConflict('That status change is not available.');
            if ($status === 'approved') {
                if (!(int)$room['is_active'] || (int)$request['guest_count'] > (int)$room['capacity']) throw new AdminConflict('The room is inactive or its capacity is too small.');
                $q=$this->pdo->prepare("SELECT id FROM reservations WHERE room_id=? AND id<>? AND status IN ('pending','approved') AND check_in<? AND check_out>? LIMIT 1 FOR UPDATE");
                $q->execute([$roomId,$id,$request['check_out'],$request['check_in']]);
                if ($q->fetch()) throw new AdminConflict('These dates overlap another pending or approved reservation.');
            }
            $q=$this->pdo->prepare('UPDATE reservations SET status=? WHERE id=?'); $q->execute([$status,$id]); $this->pdo->commit();
        } catch (Throwable $e) { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); throw $e; }
    }
}

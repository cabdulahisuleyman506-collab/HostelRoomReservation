<?php

declare(strict_types=1);

final class Member
{
    public function __construct(private PDO $pdo) {}

    public function register(string $name, string $email, string $password): int
    {
        $hash=password_hash($password, PASSWORD_DEFAULT);
        if ($hash === false) throw new RuntimeException('Password hashing failed.');
        $q=$this->pdo->prepare('INSERT INTO members (name,email,password_hash) VALUES (?,?,?)');
        $q->execute([$name,$email,$hash]);
        return (int)$this->pdo->lastInsertId();
    }

    public function authenticate(string $email, string $password): ?int
    {
        $q=$this->pdo->prepare('SELECT id,password_hash FROM members WHERE email=? LIMIT 1');
        $q->execute([$email]); $member=$q->fetch();
        if (!$member || !password_verify($password, $member['password_hash'])) return null;
        return (int)$member['id'];
    }

    public function find(int $id): ?array
    {
        $q=$this->pdo->prepare('SELECT id,name,email FROM members WHERE id=?');
        $q->execute([$id]); return $q->fetch() ?: null;
    }

    public function reservations(int $id): array
    {
        $q=$this->pdo->prepare('SELECT r.id,r.reference_code,r.check_in,r.check_out,r.guest_count,r.status,r.created_at,rooms.name AS room_name FROM reservations r JOIN rooms ON rooms.id=r.room_id WHERE r.member_id=? ORDER BY r.created_at DESC,r.id DESC');
        $q->execute([$id]); return $q->fetchAll();
    }

    public function cancelPending(int $memberId, int $reservationId): bool
    {
        $this->pdo->beginTransaction();
        try {
            $q=$this->pdo->prepare('SELECT room_id FROM reservations WHERE id=? AND member_id=?');
            $q->execute([$reservationId,$memberId]); $roomId=$q->fetchColumn();
            if ($roomId === false) { $this->pdo->rollBack(); return false; }
            // Match the room-first lock order used by guest creation and admin updates.
            $q=$this->pdo->prepare('SELECT id FROM rooms WHERE id=? FOR UPDATE'); $q->execute([$roomId]);
            if (!$q->fetch()) { $this->pdo->rollBack(); return false; }
            $q=$this->pdo->prepare("UPDATE reservations SET status='cancelled' WHERE id=? AND member_id=? AND status='pending'");
            $q->execute([$reservationId,$memberId]); $changed=$q->rowCount()===1;
            $this->pdo->commit(); return $changed;
        } catch (Throwable $error) { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); throw $error; }
    }
}

<?php

declare(strict_types=1);

final class ReservationConflict extends RuntimeException {}
final class ReservationRoomUnavailable extends RuntimeException {}

final class Reservation
{
    public function __construct(private PDO $pdo) {}

    public function create(int $roomId, array $data, ?int $memberId = null): string
    {
        $this->pdo->beginTransaction();
        try {
            // All reservation writers must lock the room before checking availability.
            $roomQuery = $this->pdo->prepare('SELECT capacity, is_active FROM rooms WHERE id = ? FOR UPDATE');
            $roomQuery->execute([$roomId]);
            $room = $roomQuery->fetch();
            if (!$room || !(int) $room['is_active'] || (int) $data['guests'] > (int) $room['capacity']) {
                throw new ReservationRoomUnavailable('Room is unavailable.');
            }
            $overlap = $this->pdo->prepare("SELECT id FROM reservations WHERE room_id = ? AND status IN ('pending', 'approved') AND check_in < ? AND check_out > ? LIMIT 1 FOR UPDATE");
            $overlap->execute([$roomId, $data['checkout'], $data['checkin']]);
            if ($overlap->fetch()) throw new ReservationConflict('Dates overlap.');

            $insert = $this->pdo->prepare($memberId === null
                ? "INSERT INTO reservations (reference_code, room_id, guest_name, guest_email, guest_phone, check_in, check_out, guest_count, status, special_request) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)"
                : "INSERT INTO reservations (reference_code, room_id, member_id, guest_name, guest_email, guest_phone, check_in, check_out, guest_count, status, special_request) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)");
            for ($attempt = 0; $attempt < 3; $attempt++) {
                $reference = 'HV-' . strtoupper(bin2hex(random_bytes(8)));
                try {
                    $params = [$reference, $roomId];
                    if ($memberId !== null) $params[] = $memberId;
                    array_push($params, $data['name'], $data['email'], $data['phone'] !== '' ? $data['phone'] : null, $data['checkin'], $data['checkout'], (int) $data['guests'], $data['notes'] !== '' ? $data['notes'] : null);
                    $insert->execute($params);
                    $this->pdo->commit();
                    return $reference;
                } catch (PDOException $error) {
                    if ((int) ($error->errorInfo[1] ?? 0) !== 1062 || $attempt === 2) throw $error;
                }
            }
            throw new RuntimeException('Unable to create reservation.');
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $error;
        }
    }
}

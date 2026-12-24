<?php

declare(strict_types=1);

require_once PROJECT_ROOT . '/app/Core/RoomImages.php';

final class Room
{
    public function __construct(private PDO $pdo) {}

    public function active(string $type = '', ?int $guests = null, ?int $limit = null): array
    {
        $sql = 'SELECT id, name, room_type, description, capacity, price_per_night, image_path FROM rooms WHERE is_active = 1';
        if ($type !== '') $sql .= ' AND room_type = :type';
        if ($guests !== null) $sql .= ' AND capacity >= :guests';
        $sql .= ' ORDER BY id';
        if ($limit !== null) $sql .= ' LIMIT :room_limit';
        $statement = $this->pdo->prepare($sql);
        if ($type !== '') $statement->bindValue(':type', $type, PDO::PARAM_STR);
        if ($guests !== null) $statement->bindValue(':guests', $guests, PDO::PARAM_INT);
        if ($limit !== null) $statement->bindValue(':room_limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return array_map([$this, 'format'], $statement->fetchAll());
    }

    public function findActive(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, name, room_type, description, capacity, price_per_night, image_path FROM rooms WHERE id = :id AND is_active = 1');
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
        $room = $statement->fetch();
        return $room ? $this->format($room) : null;
    }

    public function types(): array
    {
        $statement = $this->pdo->prepare('SELECT DISTINCT room_type FROM rooms WHERE is_active = 1 ORDER BY room_type');
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    private function format(array $room): array
    {
        $image = RoomImages::forRoom((string) $room['name'], $room['image_path'] ?? null);
        return ['id'=>(string) $room['id'], 'name'=>$room['name'], 'type'=>$room['room_type'], 'desc'=>$room['description'], 'capacity'=>(int) $room['capacity'], 'price'=>$room['price_per_night'], 'image_path'=>$image['path'], 'image_alt'=>$image['alt'], 'gallery'=>$image['gallery'], 'tags'=>[]];
    }
}

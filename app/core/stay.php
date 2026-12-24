<?php
declare(strict_types=1);

final class Stay
{
    public static function nights(string $checkin, string $checkout): ?int
    {
        $a = DateTimeImmutable::createFromFormat('!Y-m-d', $checkin);
        $b = DateTimeImmutable::createFromFormat('!Y-m-d', $checkout);
        if (!$a || !$b || $a->format('Y-m-d') !== $checkin || $b->format('Y-m-d') !== $checkout || $checkin < date('Y-m-d') || $checkout <= $checkin) return null;
        return (int) $a->diff($b)->days;
    }

    public static function total(string $price, int $nights): string
    {
        if (!preg_match('/^(\d+)(?:\.(\d{1,2}))?$/D', $price, $matches)) throw new InvalidArgumentException('Invalid room price.');
        $cents = ((int) $matches[1] * 100 + (int) str_pad($matches[2] ?? '', 2, '0')) * $nights;
        return intdiv($cents, 100) . '.' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }
}

<?php

declare(strict_types=1);

namespace app\modules\Loan\valueObjects;

use app\helpers\To;
use app\modules\Common\valueObjects\JsonPayload;

/**
 * An on-site reservation of an item, with the item and user names resolved.
 */
final readonly class LoanReservationRow implements JsonPayload
{
    public function __construct(
        public int $id,
        public int $itemId,
        public string $itemName,
        public int $userId,
        public string $userName,
        public string $reservationDate,
        public string $startTime,
        public string $endTime,
        public int $quantityReserved,
        public string $notes,
        public string $status,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        return new self(
            id: To::int($row['Id'] ?? 0),
            itemId: To::int($row['ItemId'] ?? 0),
            itemName: To::str($row['ItemName'] ?? ''),
            userId: To::int($row['UserId'] ?? 0),
            userName: To::str($row['UserName'] ?? ''),
            reservationDate: To::str($row['ReservationDate'] ?? ''),
            startTime: To::str($row['StartTime'] ?? ''),
            endTime: To::str($row['EndTime'] ?? ''),
            quantityReserved: To::int($row['QuantityReserved'] ?? 1),
            notes: To::str($row['Notes'] ?? ''),
            status: To::str($row['Status'] ?? ''),
        );
    }
}

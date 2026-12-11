<?php

declare(strict_types=1);

namespace AustinW\UsaGym\Data;

/**
 * The meet record of a sanction (GET /sanction/{id}). Only the fields a caller reads today.
 */
final readonly class SanctionDetails
{
    public function __construct(
        public int $sanctionId,
        public ?string $name,
        public ?string $meetDirectorId,
        public ?string $meetDirectorEmail,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $text = fn (string $key): ?string => isset($data[$key]) && trim((string) $data[$key]) !== '' ? trim((string) $data[$key]) : null;

        return new self(
            sanctionId: (int) ($data['SanctionID'] ?? 0),
            name: $text('Name'),
            meetDirectorId: $text('MeetDirectorID'),
            meetDirectorEmail: $text('MeetDirectorEmail'),
        );
    }
}

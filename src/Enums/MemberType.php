<?php

declare(strict_types=1);

namespace AustinW\UsaGym\Enums;

enum MemberType: string
{
    case Athlete = 'ATHL';
    case CompetitiveCoach = 'CCOACH';
    case Judge = 'JUDGE';

    // Deprecated types (kept for backward compatibility with historical data),
    // except PRO and JPRO: every coach list row (reservations/coach) carries one
    case Instructor = 'INST';           // Deprecated 21/22 season
    case JuniorProfessional = 'JPRO';   // Junior coach, 16 or 17
    case Professional = 'PRO';          // Professional member
    case InternationalCoach = 'IFCO';   // Deprecated 21/22 season
    case InternationalJudge = 'IFJO';   // Deprecated 21/22 season
    case InternationalAthlete = 'IFAT'; // Deprecated 21/22 season
    case InternationalTrainee = 'INTR'; // Deprecated 20/21 season

    // A list row whose type this SDK does not know (or that has none)
    case Unknown = 'UNKNOWN';

    /**
     * Read an API value; anything unrecognised, missing or non-scalar is Unknown
     */
    public static function orUnknown(mixed $value): self
    {
        return (is_scalar($value) ? self::tryFrom((string) $value) : null) ?? self::Unknown;
    }

    /**
     * Get the display name
     */
    public function label(): string
    {
        return match ($this) {
            self::Athlete => 'Athlete',
            self::CompetitiveCoach => 'Competitive Coach',
            self::Judge => 'Judge',
            self::Instructor => 'Instructor (Deprecated)',
            self::JuniorProfessional => 'Junior Professional',
            self::Professional => 'Professional',
            self::InternationalCoach => 'International Coach (Deprecated)',
            self::InternationalJudge => 'International Judge (Deprecated)',
            self::InternationalAthlete => 'International Athlete (Deprecated)',
            self::InternationalTrainee => 'International Trainee (Deprecated)',
            self::Unknown => 'Unknown',
        };
    }

    /**
     * Check if this is a deprecated member type
     */
    public function isDeprecated(): bool
    {
        return in_array($this, [
            self::Instructor,
            self::InternationalCoach,
            self::InternationalJudge,
            self::InternationalAthlete,
            self::InternationalTrainee,
        ]);
    }

    /**
     * Check if this member type represents an athlete
     */
    public function isAthlete(): bool
    {
        return in_array($this, [
            self::Athlete,
            self::InternationalAthlete,
            self::InternationalTrainee,
        ]);
    }

    /**
     * Check if this member type represents a coach
     */
    public function isCoach(): bool
    {
        return in_array($this, [
            self::CompetitiveCoach,
            self::Professional,
            self::JuniorProfessional,
            self::Instructor,
            self::InternationalCoach,
        ]);
    }

    /**
     * Check if this member type is a junior coach (16 or 17)
     */
    public function isJuniorCoach(): bool
    {
        return $this === self::JuniorProfessional;
    }

    /**
     * Check if this member type represents a judge
     */
    public function isJudge(): bool
    {
        return in_array($this, [
            self::Judge,
            self::InternationalJudge,
        ]);
    }
}

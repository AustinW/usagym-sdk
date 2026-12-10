<?php

declare(strict_types=1);

use AustinW\UsaGym\Data\CoachReservation;
use AustinW\UsaGym\Enums\MemberStatus;
use AustinW\UsaGym\Enums\MemberType;

// Coach list rows (GET /sanction/{id}/reservations/coach) carry PRO or JPRO.
// JPRO is a junior coach of 16 or 17. Fixture data is invented.
it('reads a JPRO coach list row as a junior coach', function () {
    $type = CoachReservation::fromArray([...loadFixture('coach.json'), 'MemberType' => 'JPRO'])->memberType;

    expect($type)->toBe(MemberType::JuniorProfessional);
    expect($type->isCoach())->toBeTrue();
    expect($type->isJuniorCoach())->toBeTrue();
    expect($type->isJudge())->toBeFalse();
    expect($type->isDeprecated())->toBeFalse();
});

it('reads a PRO coach list row as an adult coach', function () {
    $type = CoachReservation::fromArray([...loadFixture('coach.json'), 'MemberType' => 'PRO'])->memberType;

    expect($type)->toBe(MemberType::Professional);
    expect($type->isCoach())->toBeTrue();
    expect($type->isJuniorCoach())->toBeFalse();
    expect($type->isJudge())->toBeFalse();
    expect($type->isDeprecated())->toBeFalse();
});

it('reads the "Not a member" status as not in good standing', function () {
    $status = CoachReservation::fromArray([...loadFixture('coach.json'), 'Status' => 'Not a member'])->status;

    expect($status)->toBe(MemberStatus::NotAMember);
    expect($status->isGoodStanding())->toBeFalse();
    expect($status->canParticipate())->toBeFalse();
});

it('does not throw on a list row with an unknown status', function () {
    $coach = CoachReservation::fromArray([...loadFixture('coach.json'), 'Status' => 'Retired']);

    expect($coach->status)->toBeNull();
    expect($coach->statusRaw)->toBe('Retired');
    expect($coach->memberType)->toBe(MemberType::CompetitiveCoach);
});

it('marks only JPRO as a junior coach', function () {
    $juniors = array_filter(MemberType::cases(), fn (MemberType $type) => $type->isJuniorCoach());

    expect(array_values($juniors))->toBe([MemberType::JuniorProfessional]);
});

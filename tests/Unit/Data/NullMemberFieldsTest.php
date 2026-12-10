<?php

declare(strict_types=1);

use AustinW\UsaGym\Data\AthleteReservation;
use AustinW\UsaGym\Data\CoachReservation;
use AustinW\UsaGym\Data\GroupReservation;
use AustinW\UsaGym\Data\JudgeReservation;
use AustinW\UsaGym\Data\VerificationResult;

// Live shape of a refused member (2026-11): HTTP 200, one row, MemberType null,
// Eligible 0, IneligibleReason "Wrong Member Type" or "Invalid Member Number".
it('builds a verification result when USAG refuses the member', function (string $reason) {
    $result = VerificationResult::fromArray([
        'MemberID' => '5550001', 'LastName' => '', 'FirstName' => '', 'USCitizen' => '',
        'ClubID' => [''], 'ClubAbbrev' => [null], 'ClubName' => [''], 'ClubStatus' => [''],
        'InternationalClub' => [''], 'Discipline' => [''], 'MemberType' => null,
        'InternationalMember' => '', 'Eligible' => 0, 'IneligibleReason' => $reason,
    ]);

    expect($result->eligible)->toBeFalse();
    expect($result->ineligibleReason)->toBe($reason);
    expect($result->memberType)->toBeNull();
    expect($result->memberTypeRaw)->toBeNull();
})->with(['Wrong Member Type', 'Invalid Member Number']);

it('reads a null or absent member type or status as null', function (string $class, string $fixture, string $key, string $property) {
    $null = [...loadFixture($fixture), $key => null];
    $absent = loadFixture($fixture);
    unset($absent[$key]);

    foreach ([$null, $absent] as $data) {
        $dto = $class::fromArray($data);

        expect($dto->{$property})->toBeNull();
        expect($dto->{$property.'Raw'})->toBeNull();
    }
})->with([
    [VerificationResult::class, 'verification.json', 'MemberType', 'memberType'],
    [AthleteReservation::class, 'athlete.json', 'MemberType', 'memberType'],
    [AthleteReservation::class, 'athlete.json', 'Status', 'status'],
    [CoachReservation::class, 'coach.json', 'MemberType', 'memberType'],
    [CoachReservation::class, 'coach.json', 'Status', 'status'],
    [JudgeReservation::class, 'judge.json', 'MemberType', 'memberType'],
    [JudgeReservation::class, 'judge.json', 'Status', 'status'],
    [GroupReservation::class, 'group.json', 'Status', 'status'],
]);

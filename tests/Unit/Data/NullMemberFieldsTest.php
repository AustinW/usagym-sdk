<?php

declare(strict_types=1);

use AustinW\UsaGym\Data\AthleteReservation;
use AustinW\UsaGym\Data\CoachReservation;
use AustinW\UsaGym\Data\GroupReservation;
use AustinW\UsaGym\Data\JudgeReservation;
use AustinW\UsaGym\Data\VerificationResult;
use AustinW\UsaGym\Enums\MemberStatus;
use AustinW\UsaGym\Enums\MemberType;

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

it('reads a null or absent verification member type as null', function () {
    $null = [...loadFixture('verification.json'), 'MemberType' => null];
    $absent = loadFixture('verification.json');
    unset($absent['MemberType']);

    foreach ([$null, $absent] as $data) {
        $result = VerificationResult::fromArray($data);

        expect($result->memberType)->toBeNull();
        expect($result->memberTypeRaw)->toBeNull();
    }
});

// List rows keep a non-null type and status: a missing value reads as Unknown.
it('reads a null or absent list-row member type or status as Unknown', function (string $class, string $fixture, string $key, string $property) {
    $null = [...loadFixture($fixture), $key => null];
    $absent = loadFixture($fixture);
    unset($absent[$key]);

    foreach ([$null, $absent] as $data) {
        $dto = $class::fromArray($data);

        expect($dto->{$property})->toBe($key === 'Status' ? MemberStatus::Unknown : MemberType::Unknown);
        expect($dto->{$property.'Raw'})->toBeNull();
    }
})->with([
    [AthleteReservation::class, 'athlete.json', 'MemberType', 'memberType'],
    [AthleteReservation::class, 'athlete.json', 'Status', 'status'],
    [CoachReservation::class, 'coach.json', 'MemberType', 'memberType'],
    [CoachReservation::class, 'coach.json', 'Status', 'status'],
    [JudgeReservation::class, 'judge.json', 'MemberType', 'memberType'],
    [JudgeReservation::class, 'judge.json', 'Status', 'status'],
    [GroupReservation::class, 'group.json', 'Status', 'status'],
]);

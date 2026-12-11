<?php

declare(strict_types=1);

use AustinW\UsaGym\UsaGym;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use AustinW\UsaGym\Exceptions\ApiException;
use AustinW\UsaGym\Exceptions\AuthenticationException;
use AustinW\UsaGym\Requests\Reservations\GetClubsRequest;
use AustinW\UsaGym\Requests\Reservations\GetCoachesRequest;

/*
 * A caller stores these lists and marks people gone when they drop off. So a list it cannot trust
 * must throw, never read as empty: a refusal keeps its HTTP status even with a body that is not JSON,
 * and a 200 with no `data.reservations` is an error, not an empty list.
 */
function reservations(array $responses): \AustinW\UsaGym\Resources\ReservationResource
{
    $connector = new UsaGym('test-user', 'test-pass');
    $connector->withMockClient(new MockClient($responses));

    return $connector->sanctions(58025)->reservations();
}

it('keeps the 403 status when the refusal body is plain text', function () {
    $reservations = reservations([
        GetCoachesRequest::class => MockResponse::make('Scorsync is not set as a scoring system', 403, ['Content-Type' => 'text/plain']),
    ]);

    expect(fn () => $reservations->coaches())->toThrow(AuthenticationException::class);

    try {
        $reservations->coaches();
    } catch (AuthenticationException $e) {
        expect($e->getCode())->toBe(403)->and($e->getData())->toBeNull();
    }
});

it('throws when a coach list answer has no reservations key', function () {
    $reservations = reservations([GetCoachesRequest::class => MockResponse::make(['status' => 'success', 'data' => []], 200)]);

    expect(fn () => $reservations->coaches())->toThrow(ApiException::class, 'without data.reservations');
});

it('throws when a club list answer has no reservations key', function () {
    $reservations = reservations([GetClubsRequest::class => MockResponse::make(['status' => 'success'], 200)]);

    expect(fn () => $reservations->clubs())->toThrow(ApiException::class, 'without data.reservations');
});

it('still reads an empty list as empty', function () {
    $reservations = reservations([
        GetCoachesRequest::class => MockResponse::make(['data' => ['reservations' => []]], 200),
        GetClubsRequest::class => MockResponse::make(['data' => ['reservations' => []]], 200),
    ]);

    expect($reservations->coaches())->toBe([])->and($reservations->clubs())->toBe([]);
});

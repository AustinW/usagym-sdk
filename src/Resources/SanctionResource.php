<?php

declare(strict_types=1);

namespace AustinW\UsaGym\Resources;

use AustinW\UsaGym\UsaGym;
use AustinW\UsaGym\Data\SanctionDetails;
use AustinW\UsaGym\Concerns\ResolvesDtoOrThrows;
use AustinW\UsaGym\Requests\Sanction\GetSanctionRequest;

/**
 * Resource for sanction-specific operations
 */
class SanctionResource
{
    use ResolvesDtoOrThrows;

    public function __construct(
        protected readonly UsaGym $connector,
        protected readonly int $sanctionId,
    ) {}

    /**
     * Get the sanction ID
     */
    public function getSanctionId(): int
    {
        return $this->sanctionId;
    }

    /**
     * The meet record of this sanction, with the meet director
     *
     * @throws \AustinW\UsaGym\Exceptions\UsaGymException
     */
    public function details(): SanctionDetails
    {
        return $this->resolveDto($this->connector->send(new GetSanctionRequest($this->sanctionId)));
    }

    /**
     * Access reservation endpoints
     */
    public function reservations(): ReservationResource
    {
        return new ReservationResource($this->connector, $this->sanctionId);
    }

    /**
     * Access verification endpoints
     */
    public function verification(): VerificationResource
    {
        return new VerificationResource($this->connector, $this->sanctionId);
    }
}

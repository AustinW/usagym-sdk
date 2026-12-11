<?php

declare(strict_types=1);

namespace AustinW\UsaGym\Requests\Sanction;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use AustinW\UsaGym\Data\SanctionDetails;
use AustinW\UsaGym\Exceptions\ApiException;

/**
 * Get the meet record of a sanction
 *
 * @see https://api.usagym.org/v4/sanction/{sanctionId}
 */
class GetSanctionRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $sanctionId,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/sanction/{$this->sanctionId}";
    }

    public function createDtoFromResponse(Response $response): SanctionDetails
    {
        $data = $response->json('data');

        if (! is_array($data)) {
            throw new ApiException('USA Gymnastics API answered without data.', $response, null, $response->status());
        }

        return SanctionDetails::fromArray($data);
    }
}

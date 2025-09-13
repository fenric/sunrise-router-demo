<?php

declare(strict_types=1);

namespace App\Controller;

use Psr\Http\Message\ResponseInterface;
use Sunrise\Http\Message\Response\JsonResponse;
use Sunrise\Http\Router\Annotation as Routing;

#[Routing\PathPrefix('/api/v1')]
final readonly class PingPongController
{
    #[Routing\GetApiRoute('ping', '/ping')]
    public function ping(): ResponseInterface
    {
        return new JsonResponse(200, 'pong');
    }
}

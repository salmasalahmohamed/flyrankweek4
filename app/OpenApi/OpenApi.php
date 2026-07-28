<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'FlyRank Authentication API',
    description: 'API documentation'
)]
#[OA\Server(
    url: 'http://localhost:8000',
    description: 'Local Server'
)]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'apiKey',
    in: 'header',
    name: 'Authorization',
    description: 'Bearer Token'
)]
class OpenApi
{
}

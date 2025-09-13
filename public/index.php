<?php

declare(strict_types=1);

use Sunrise\Http\Message\ServerRequestFactory;
use Sunrise\Http\Router\Loader\DescriptorLoader;
use Sunrise\Http\Router\ReferenceResolver;
use Sunrise\Http\Router\Router;
use function Sunrise\Http\Router\emit;

require_once __DIR__ . '/../vendor/autoload.php';

$controllers = [
    __DIR__ . '/../src/Controller',
];

// \Psr\Container\ContainerInterface
$container = null;

// \Psr\SimpleCache\CacheInterface
$cache = null;

// \Sunrise\Http\Router\Middleware\ErrorHandlingMiddleware
$middlewares = [
];

// \Sunrise\Http\Router\Middleware\PayloadDecodingMiddleware
// \Sunrise\Http\Router\Middleware\StringTrimmingMiddleware
// https://github.com/sunrise-studio-development/doctrine-bridge/blob/master/src/Integration/Router/Middleware/RequestTerminationMiddleware.php
$routeMiddlewares = [
];

// \Sunrise\Http\Router\ParameterResolver\DefaultValueParameterResolver
// \Sunrise\Http\Router\ParameterResolver\DependencyInjectionParameterResolver
// \Sunrise\Http\Router\ParameterResolver\DirectInjectionParameterResolver
// \Sunrise\Http\Router\ParameterResolver\RequestBodyParameterResolver
// \Sunrise\Http\Router\ParameterResolver\RequestCookieParameterResolver
// \Sunrise\Http\Router\ParameterResolver\RequestHeaderParameterResolver
// \Sunrise\Http\Router\ParameterResolver\RequestQueryParameterResolver
// \Sunrise\Http\Router\ParameterResolver\RequestVariableParameterResolver
// https://github.com/sunrise-studio-development/doctrine-bridge/blob/master/src/Integration/Router/ParameterResolver/RequestedEntityParameterResolver.php
$parameterResolvers = [
];

// \Sunrise\Http\Router\ResponseResolver\EmptyResponseResolver
// \Sunrise\Http\Router\ResponseResolver\EncodableResponseResolver
$responseResolvers = [
];

$router = new Router(
    ReferenceResolver::build($parameterResolvers, $responseResolvers, $container),
    [new DescriptorLoader($controllers, $cache)],
    $middlewares,
    $routeMiddlewares,
);

emit($router->handle(ServerRequestFactory::fromGlobals()));

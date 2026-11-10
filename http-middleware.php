<?php

declare(strict_types=1);

require dirname(__DIR__) . '/tests/bootstrap.php'; // Monorepo example; use vendor/autoload.php in an app.

use GalacticShrine\Ender\EventDispatcher\EventDispatcher;
use GalacticShrine\Ender\HttpFoundation\JsonResponse;
use GalacticShrine\Ender\HttpFoundation\Request;
use GalacticShrine\Ender\HttpFoundation\Response;
use GalacticShrine\Ender\HttpKernel\HttpKernel;
use GalacticShrine\Ender\HttpKernel\MiddlewareInterface;
use GalacticShrine\Ender\HttpKernel\RequestHandlerInterface;
use GalacticShrine\Ender\Routing\Router;

$Router = new Router();
$Router->Add(['GET'], '/health/live', static fn (): JsonResponse =>
    new JsonResponse(['status' => 'up']), 'health_live');
$Kernel = new HttpKernel($Router, Events: new EventDispatcher());
$Kernel->AddMiddleware(new class implements MiddlewareInterface {
    public function Process(Request $Request, RequestHandlerInterface $Next): Response {
        return $Next->Handle($Request)->WithHeader('x-ender-runtime', 'http');
    }
});
$Response = $Kernel->Handle(new Request('GET','/health/live'));
echo $Response->StatusCode . ' ' . $Response->Content . PHP_EOL;

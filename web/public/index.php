<?php

declare(strict_types=1);

require dirname(__DIR__, 3) . '/tests/bootstrap.php'; // Monorepo example only.

use GalacticShrine\Ender\HttpFoundation\Request;
use GalacticShrine\Ender\HttpFoundation\JsonResponse;
use GalacticShrine\Ender\HttpKernel\HttpKernel;
use GalacticShrine\Ender\Routing\Router;

$Router = new Router();
$Router->Add(['GET'], '/api/hello/{name}', static fn (Request $Request, array $Params): JsonResponse =>
    new JsonResponse(['message' => 'Hello ' . $Params['name']]));
(new HttpKernel($Router))->Handle(Request::FromGlobals())->Send();

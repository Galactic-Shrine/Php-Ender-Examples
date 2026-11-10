<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use GalacticShrine\Ender\Bridge\HttpSession\SessionMiddleware;
use GalacticShrine\Ender\Bridge\HttpSecurity\CsrfMiddleware;
use GalacticShrine\Ender\Csrf\CsrfTokenManager;
use GalacticShrine\Ender\Session\Session;
use GalacticShrine\Ender\Session\SessionManager;
use GalacticShrine\Ender\Session\Storage\FileSessionStorage;
use GalacticShrine\Ender\HttpFoundation\Request;
use GalacticShrine\Ender\HttpFoundation\Response;
use GalacticShrine\Ender\HttpKernel\HttpKernel;
use GalacticShrine\Ender\Routing\Router;

// Demo: run behind HTTPS; storage must be protected, and should be replaced
// with a transactionally locked store for concurrent production requests.
$Sessions = new SessionManager(new FileSessionStorage(dirname(__DIR__) . '/var/sessions'));
$Tokens = new CsrfTokenManager();
$Router = new Router();
$Router->Add(['GET'], '/profile', static function (Request $Request) use ($Tokens): Response {
    $Token = $Tokens->Generate($Request->Attribute(Session::class), 'POST:/profile');
    return new Response('<form method="POST" action="/profile"><input type="hidden" name="_csrf_token" value="'
        . htmlspecialchars($Token, ENT_QUOTES, 'UTF-8') . '"></form>');
});
$Router->Add(['POST'], '/profile', static fn (): Response => new Response('Updated'));
$Kernel = new HttpKernel($Router);
$Kernel->AddMiddleware(new SessionMiddleware($Sessions));
// CSRF accepts X-CSRF-Token or the _csrf_token form field on URL-encoded POSTs.
$Kernel->AddMiddleware(new CsrfMiddleware($Tokens));
$Kernel->Handle(Request::FromGlobals())->Send();

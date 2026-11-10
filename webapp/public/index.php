<?php
declare(strict_types=1);
require dirname(__DIR__, 3) . '/tests/bootstrap.php'; // Monorepo example before Packagist release.

use GalacticShrine\Ender\WebAppBundle\WebAppFactory;
use GalacticShrine\Ender\HttpFoundation\Request;

$Project = dirname(__DIR__);
$App = WebAppFactory::Create($Project, $Project . '/templates', LoadDotenv: false);
$App->Router()->Add(['GET'], '/', static fn () => $App->View('home.odyssey', ['title' => 'Welcome to Ender']));
try { $App->Handle(Request::FromGlobals())->Send(); }
finally { $App->Terminate(); }

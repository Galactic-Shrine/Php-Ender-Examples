<?php

declare(strict_types=1);

require dirname(__DIR__) . '/tests/bootstrap.php'; // Monorepo example only.

use GalacticShrine\Ender\DependencyInjection\Container;
use GalacticShrine\Ender\EventDispatcher\EventDispatcher;
use GalacticShrine\Ender\Plugin\PluginContext;
use GalacticShrine\Ender\Plugin\PluginInterface;
use GalacticShrine\Ender\Plugin\PluginManager;

$Events = new EventDispatcher();
$Plugins = new PluginManager(new Container(), $Events);
$Plugins->Register(new class implements PluginInterface {
    public function GetName(): string { return 'galactic-shrine/demo'; }
    public function GetDependencies(): array { return []; }
    public function Boot(PluginContext $Context): void {
        $Context->Listen(stdClass::class, static fn (stdClass $Event) => print('Received: ' . $Event->Message . PHP_EOL));
    }
    public function Shutdown(PluginContext $Context): void {}
});
$Plugins->Enable('galactic-shrine/demo');
$Events->Dispatch((object) ['Message' => 'Hello']);
$Plugins->DisableAll();

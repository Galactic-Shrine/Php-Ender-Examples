<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use GalacticShrine\Ender\Console\Application;
use GalacticShrine\Ender\Console\Output\StreamOutput;
use GalacticShrine\Ender\DoctrineConsole\MigrationsCommands;

$Application = new Application(static function (\Throwable $Error): void {
    // Private demo diagnostics; configure the application's own logger in deployment.
    fwrite(STDERR, $Error::class . ': ' . $Error->getMessage() . "\n");
});
MigrationsCommands::Register($Application, static fn () => require __DIR__ . '/cli-config.php');
exit($Application->Run(array_slice($argv, 1), new StreamOutput(STDOUT, STDERR)));

<?php

declare(strict_types=1);

require dirname(__DIR__) . '/tests/bootstrap.php'; // Monorepo example only.

use GalacticShrine\Ender\Console\Application;
use GalacticShrine\Ender\Console\Command\CommandInterface;
use GalacticShrine\Ender\Console\Output\OutputInterface;
use GalacticShrine\Ender\Console\Output\BufferedOutput;

$Application = new Application();
$Application->Add(new class implements CommandInterface {
    public function GetName(): string { return 'hello'; }
    public function GetDescription(): string { return 'Print an example message'; }
    public function Execute(array $Arguments, OutputInterface $Output): int {
        $Output->Writeln('Hello ' . ($Arguments[0] ?? 'Ender'));
        return 0;
    }
});
$Output = new BufferedOutput();
$Code = $Application->Run(array_slice($argv, 1), $Output);
fwrite(STDOUT, $Output->GetStdout());
fwrite(STDERR, $Output->GetStderr());
exit($Code);

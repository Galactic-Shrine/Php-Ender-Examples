<?php

declare(strict_types=1);

require dirname(__DIR__) . '/tests/bootstrap.php'; // Monorepo example only.

use GalacticShrine\Ender\Bridge\GsId\GsIdFactory;
use GalacticShrine\Ender\Messenger\EnvelopeFactory;
use GalacticShrine\Ender\Messenger\MessageBus;
use GalacticShrine\Ender\Messenger\Transport\InMemoryTransport;
use GalacticShrine\Ender\Worker\Worker;

if (!class_exists(\GalacticShrine\GsId\GsId::class)) {
    fwrite(STDERR, "This example requires galactic-shrine/gsid. Run Composer install first.\n");
    exit(2);
}

$Bus = new MessageBus();
$Bus->Register(stdClass::class, static function (stdClass $Message): void {
    echo 'Processed: ' . $Message->Name . PHP_EOL;
});

$Transport = new InMemoryTransport();
$Factory = new EnvelopeFactory(new GsIdFactory());
$Transport->Send($Factory->Wrap((object) ['Name' => 'Ender']));
$Report = (new Worker($Bus))->Run($Transport, 10);
echo 'Processed=' . $Report->Processed . ' Failed=' . $Report->Failed . PHP_EOL;

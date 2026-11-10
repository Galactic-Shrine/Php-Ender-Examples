<?php

declare(strict_types=1);

// Requires ender/messenger-sqlite, galactic-shrine/gsid, ext-pdo_sqlite, Composer autoload.
require dirname(__DIR__) . '/vendor/autoload.php';

use GalacticShrine\Ender\Bridge\GsId\GsIdFactory;
use GalacticShrine\Ender\Bridge\SQLiteMessenger\SqliteTransport;
use GalacticShrine\Ender\Messenger\EnvelopeFactory;
use GalacticShrine\Ender\Messenger\Serialization\JsonMessageCodec;

final readonly class QueueDemoMessage
{
    public function __construct(public string $Text) {}
}

$Codec = new JsonMessageCodec();
$Codec->Register('demo.text', QueueDemoMessage::class,
    static fn (QueueDemoMessage $Message): array => ['text' => $Message->Text],
    static fn (array $Data): QueueDemoMessage => new QueueDemoMessage($Data['text']));
$Ids = new GsIdFactory();
$Directory = dirname(__DIR__) . '/var';
if (!is_dir($Directory) && !mkdir($Directory, 0700, true) && !is_dir($Directory)) {
    throw new RuntimeException('Cannot create application data directory.');
}
$Database = new PDO('sqlite:' . $Directory . '/ender-queue.sqlite');
$Queue = new SqliteTransport($Database, $Ids, $Codec);
$Queue->Send((new EnvelopeFactory($Ids))->Wrap(new QueueDemoMessage('Hello from Ender')));
$Message = $Queue->Receive();
if ($Message !== null) {
    echo $Message->Message->Text . "\n";
    $Queue->Acknowledge($Message);
}

<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use GalacticShrine\Ender\Bridge\GsId\GsIdFactory;
use GalacticShrine\Ender\Security\Authorization\AuthorizationChecker;
use GalacticShrine\Ender\Security\Authorization\RolePermissionProvider;
use GalacticShrine\Ender\Security\Principal;

$Principal = new Principal((new GsIdFactory())->Generate(), ['ROLE_MODERATOR']);
$Permissions = new RolePermissionProvider();
$Permissions->SetRole('ROLE_MODERATOR', ['forum.topic.moderate']);
$Checker = new AuthorizationChecker($Permissions);
$Checker->Require($Principal, 'forum.topic.moderate');
echo "Access granted.\n";

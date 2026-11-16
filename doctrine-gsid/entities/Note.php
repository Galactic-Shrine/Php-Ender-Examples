<?php
declare(strict_types=1);
namespace EnderDemo\DoctrineGsId;

use Doctrine\ORM\Mapping as ORM;
use GalacticShrine\Ender\Bridge\GsId\GsIdIdentifier;
use GalacticShrine\Ender\DoctrineGsId\GsIdType;
use GalacticShrine\GsId\GsId;

#[ORM\Entity]
#[ORM\Table(name: 'demo_gsid_notes')]
class Note
{
    #[ORM\Id]
    #[ORM\Column(name: 'id', type: GsIdType::NAME)]
    public GsIdIdentifier $Id;

    #[ORM\Column(length: 120)]
    public string $Title;

    public function __construct(string $Title)
    {
        $this->Id = new GsIdIdentifier(GsId::newGsId());
        $this->Title = $Title;
    }
}

<?php
declare(strict_types=1);
namespace EnderDemo\Doctrine;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'demo_notes')]
class Note
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id', type: 'integer')]
    public ?int $Id = null;

    public function __construct(#[ORM\Column(name: 'title', length: 120)] public string $Title) {}
}

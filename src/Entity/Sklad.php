<?php

namespace App\Entity;

use App\Repository\SkladRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SkladRepository::class)]
class Sklad
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $oznaceni = null;

    #[ORM\Column]
    private ?int $kapacita = null;

    #[ORM\Column(length: 255)]
    private ?string $adresa = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $posledniInventura = null;

    #[ORM\Column]
    private array $regaly = [];
}
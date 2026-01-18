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

    // kapacita ve ctverecnich metrech
    #[ORM\Column]
    private ?int $kapacita = null;

    #[ORM\Column(length: 255)]
    private ?string $adresa = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $posledniInventura = null;

    // seznam regalu v danem skladu (pole)
    #[ORM\Column]
    private array $regaly = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOznaceni(): ?string
    {
        return $this->oznaceni;
    }

    public function setOznaceni(string $oznaceni): self
    {
        $this->oznaceni = $oznaceni;
        return $this;
    }

    public function getKapacita(): ?int
    {
        return $this->kapacita;
    }

    public function setKapacita(int $kapacita): self
    {
        $this->kapacita = $kapacita;

        return $this;
    }

    public function getAdresa(): ?string
    {
        return $this->adresa;
    }

    public function setAdresa(string $adresa): self
    {
        $this->adresa = $adresa;

        return $this;
    }

    public function getPosledniInventura(): ?\DateTimeInterface
    {
        return $this->posledniInventura;
    }

    public function setPosledniInventura(?\DateTimeInterface $datum): self
    {
        $this->posledniInventura = $datum;
        return $this;
    }

    public function getRegaly(): array
    {
        return $this->regaly;
    }

    public function setRegaly(array $regaly): self
    {
        $this->regaly = $regaly;

        return $this;
    }
}
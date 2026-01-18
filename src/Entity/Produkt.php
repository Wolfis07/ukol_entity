<?php

namespace App\Entity;

use App\Repository\ProduktRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProduktRepository::class)]
class Produkt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // nazev zbozi
    #[ORM\Column(length: 255)]
    private ?string $nazev = null;

    #[ORM\Column]
    private ?float $cena = null;

    // delsi popis, nemusi byt vyplneny
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $popis = null;

    #[ORM\Column]
    private ?bool $skladem = null;

    // kdy jsme to naskladnili
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datumNaskladneni = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazev(): ?string
    {
        return $this->nazev;
    }

    public function setNazev(string $nazev): self
    {
        $this->nazev = $nazev;

        return $this;
    }

    public function getCena(): ?float
    {
        return $this->cena;
    }

    public function setCena(float $cena): self
    {
        $this->cena = $cena;
        return $this;
    }

    public function getPopis(): ?string
    {
        return $this->popis;
    }

    public function setPopis(?string $popis): self
    {
        $this->popis = $popis;

        return $this;
    }

    public function isSkladem(): ?bool
    {
        return $this->skladem;
    }

    public function setSkladem(bool $skladem): self
    {
        $this->skladem = $skladem;

        return $this;
    }

    public function getDatumNaskladneni(): ?\DateTimeInterface
    {
        return $this->datumNaskladneni;
    }

    public function setDatumNaskladneni(?\DateTimeInterface $datumNaskladneni): self
    {
        $this->datumNaskladneni = $datumNaskladneni;

        return $this;
    }
}
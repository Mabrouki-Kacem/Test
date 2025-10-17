<?php

namespace App\Entity;

use App\Repository\UsineKacemMabroukiRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UsineKacemMabroukiRepository::class)]
class UsineKacemMabrouki
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?int $nbmateil = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateProduction = null;

    #[ORM\Column]
    private ?bool $status = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getNbmateil(): ?int
    {
        return $this->nbmateil;
    }

    public function setNbmateil(int $nbmateil): static
    {
        $this->nbmateil = $nbmateil;

        return $this;
    }

    public function getDateProduction(): ?\DateTime
    {
        return $this->dateProduction;
    }

    public function setDateProduction(\DateTime $dateProduction): static
    {
        $this->dateProduction = $dateProduction;

        return $this;
    }

    public function isStatus(): ?bool
    {
        return $this->status;
    }

    public function setStatus(bool $status): static
    {
        $this->status = $status;

        return $this;
    }
}

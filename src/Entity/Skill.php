<?php

namespace App\Entity;

use App\Repository\SkillRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SkillRepository::class)]
class Skill
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    private ?string $image = null;

    #[ORM\Column(nullable: true)]
    private ?int $adrenaline = null;

    #[ORM\Column(nullable: true)]
    private ?int $energy = null;

    #[ORM\Column(nullable: true)]
    private ?float $activation = null;

    #[ORM\Column(nullable: true)]
    private ?int $recharge = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $attribute = null;

    #[ORM\Column(length: 255)]
    private ?string $campaign = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): void
    {
        $this->image = $image;
    }

    public function getAdrenaline(): ?int
    {
        return $this->adrenaline;
    }

    public function setAdrenaline(?int $adrenaline): void
    {
        $this->adrenaline = $adrenaline;
    }

    public function getEnergy(): ?int
    {
        return $this->energy;
    }

    public function setEnergy(?int $energy): void
    {
        $this->energy = $energy;
    }

    public function getActivation(): ?float
    {
        return $this->activation;
    }

    public function setActivation(?float $activation): void
    {
        $this->activation = $activation;
    }

    public function getRecharge(): ?int
    {
        return $this->recharge;
    }

    public function setRecharge(?int $recharge): void
    {
        $this->recharge = $recharge;
    }

    public function getAttribute(): ?string
    {
        return $this->attribute;
    }

    public function setAttribute(?string $attribute): void
    {
        $this->attribute = $attribute;
    }

    public function getCampaign(): ?string
    {
        return $this->campaign;
    }

    public function setCampaign(string $campaign): void
    {
        $this->campaign = $campaign;
    }
}

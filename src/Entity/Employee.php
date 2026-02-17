<?php

namespace App\Entity;

use App\Repository\EmployeeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
class Employee
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(options: ['default' => 0])]
    private int $vacationDays = 0;

    #[ORM\Column(options: ['default' => false])]
    private bool $onVacation = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getVacationDays(): int
    {
        return $this->vacationDays;
    }

    public function setVacationDays(int $vacationDays): static
    {
        $this->vacationDays = $vacationDays;

        return $this;
    }

    public function isOnVacation(): bool
    {
        return $this->onVacation;
    }

    public function setOnVacation(bool $onVacation): static
    {
        $this->onVacation = $onVacation;

        return $this;
    }

    public function giveVacation(): static
    {
        $this->vacationDays++;
        $this->onVacation = true;

        return $this;
    }
}

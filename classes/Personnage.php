<?php
declare(strict_types=1);

class Personnage
{
    public function __construct(
        private int $id,
        private string $nom,
        private int $pv,
        private int $attaque,
        private int $defense,
        private int $victoires,
        private bool $critique = false,
    ) {
    }

    private function calculerDegats(int $attaque, int $defense): int
    {
        $this->critique = random_int(1, 100) <= 20;
        $degats = max(1, $attaque - $defense);
        return $this->critique ? $degats * 2 : $degats;
    }

    public function attaquer(Personnage $cible): int
    {
        return $this->calculerDegats($this->attaque, $cible->defense);
    }

    public function recevoirDegats(int $degats): void
    {
        $this->pv = max(0, $this->getPv() - $degats);
    }

    public function estVivant(): bool
    {
        return $this->getPv() > 0;
    }

    public function estCritique(): bool
    {
        return $this->critique;
    }

    // Getter
    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPv(): int
    {
        return $this->pv;
    }

}

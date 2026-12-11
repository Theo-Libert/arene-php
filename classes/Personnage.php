<?php
declare(strict_types=1);
// TODO : Importé d'un autre projet, vérifier si c'est bien le bon et correspond au projet

class Personnage
{
    public function __construct(
        private string $nom,
        private string $classe,
        private int $pv,
        private int $attaque,
        private int $defense,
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
    public function getNom(): string
    {
        return $this->nom;
    }

    public function getClasse(): string
    {
        return $this->classe;
    }

    public function getPv(): int
    {
        return $this->pv;
    }

}

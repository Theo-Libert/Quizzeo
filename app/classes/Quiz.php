<?php

class Quiz
{
    public function __construct(
        private string $id,
        private string $titre,
        private ?string $categorie,
        private bool $actif,
        private string $etat,
        private string $idUtilisateur,
    ) {}

    public function getId(): string { return $this->id; }
    public function getTitre(): string { return $this->titre; }
    public function getCategorie(): ?string { return $this->categorie; }
    public function estActif(): bool { return $this->actif; }
    public function getEtat(): string { return $this->etat; }
    public function getIdUtilisateur(): string { return $this->idUtilisateur; }
}
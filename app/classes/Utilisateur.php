<?php

class Utilisateur
{
    public function __construct(
        protected string $id,
        protected string $nom,
        protected ?string $prenom,
        protected string $mail,
        protected string $role,
        protected bool $compteActif = true,
    ) {}
    public function getId(): string { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): ?string { return $this->prenom; }
    public function getMail(): string { return $this->mail; }
    public function getRole(): string { return $this->role; }
    public function estActif(): bool { return $this->compteActif; }
}
<?php

class Utilisateur
{
    // Crée des variables pour le stockage des infos de l'utilisateur -> protected sert à transmettre ses infos aux classes ecole et entreprise
    public function __construct(
        protected string $id,
        protected string $nom,
        protected ?string $prenom,
        protected string $mail,
        protected string $role,
        protected bool $compteActif = true,
    ) {}
    // Fonctions pour récupérer les infos
    public function getId(): string { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): ?string { return $this->prenom; }
    public function getMail(): string { return $this->mail; }
    public function getRole(): string { return $this->role; }
    public function estActif(): bool { return $this->compteActif; }
    //Récupère une ligne et crée un objet Utilisateur
    public static function depuisLigne(array $ligne): Utilisateur
    {
        $classe = match ($ligne['role']) {
            'ecole'      => Ecole::class,
            'entreprise' => Entreprise::class,
            default      => Utilisateur::class,
        };

        return new $classe(
            $ligne['id_utilisateur'],
            $ligne['nom'],
            $ligne['prenom'],
            $ligne['mail'],
            $ligne['role'],
            (bool) $ligne['compte_actif'],
        );
    }
}
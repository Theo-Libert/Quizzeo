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
    //Recherche d'un utilisateur pour son mail -> vérifier si l'email est déjà utilisé (inscription)
    public static function trouverParMail(string $mail): ?Utilisateur
    {
        $pdo = Database::getConnexion();
        $stmt = $pdo->prepare('SELECT * FROM utilisateur WHERE mail = :mail');
        $stmt->execute(['mail' => $mail]);
        $ligne = $stmt->fetch();

        return $ligne ? self::depuisLigne($ligne) : null;
    }
    //Créer un nouvel utilisateur avec un prepare pour éviter les injections, fais un hash du mdp et créer un id unique
    public static function creer(string $nom, ?string $prenom, string $mail, string $mdp, string $role): Utilisateur
    {
        $id = uniqid('u_', true); 
        $pdo = Database::getConnexion();
        $stmt = $pdo->prepare(
            'INSERT INTO utilisateur (id_utilisateur, mail, prenom, nom, mdp, role, compte_actif, date_creation_utilisateur, last_activity)
             VALUES (:id, :mail, :prenom, :nom, :mdp, :role, 1, NOW(), NOW())'
        );
        $stmt->execute([
            'id'     => $id,
            'mail'   => $mail,
            'prenom' => $prenom,
            'nom'    => $nom,
            'mdp'    => password_hash($mdp, PASSWORD_DEFAULT),
            'role'   => $role,
        ]);

        return self::depuisLigne([
            'id_utilisateur' => $id,
            'nom'            => $nom,
            'prenom'         => $prenom,
            'mail'           => $mail,
            'role'           => $role,
            'compte_actif'   => 1,
        ]);
    }
    //Connexion d'un utilisateur -> vérifie si le mail et le mot de passe sont corrects et si le compte est actif
    public static function connecter(string $mail, string $mdp): ?Utilisateur
    {
        $pdo = Database::getConnexion();
        $stmt = $pdo->prepare('SELECT * FROM utilisateur WHERE mail = :mail');
        $stmt->execute(['mail' => $mail]);
        $ligne = $stmt->fetch();

        if (!$ligne || !password_verify($mdp, $ligne['mdp']) || !$ligne['compte_actif']) {
            return null;
        }

        $stmt = $pdo->prepare('UPDATE utilisateur SET last_activity = NOW() WHERE id_utilisateur = :id');
        $stmt->execute(['id' => $ligne['id_utilisateur']]);

        return self::depuisLigne($ligne);
    }
}
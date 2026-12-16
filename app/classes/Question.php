<?php

class Question
{
    public function __construct(
        protected int $id,
        protected string $titre,
        protected int $index,
        protected int $points,
        protected string $idQuiz,
    ) {}

    public function getId(): int { return $this->id; }
    public function getTitre(): string { return $this->titre; }
    public function getIndex(): int { return $this->index; }
    public function getPoints(): int { return $this->points; }
    public function getIdQuiz(): string { return $this->idQuiz; }
}
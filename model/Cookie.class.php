<?php
/**
 * La classe Cookie représente la notion de choix de cookies. Autrement dit,
 * le cookie représente l'ensemble des choix de l'utilisateurs, effectué concernant
 * les différents types de cookies.
 */
class Cookie {
    private int $utilisateur_id;
    private bool $read_cgu;
    private bool $necessary;
    private bool $functional;
    private bool $performance;
    private bool $ads;

    public function __construct(bool $read, bool $nec, bool $fun, bool $perf, bool $ads) {
        $this->utilisateur_id = -1;
        $this->read_cgu = $read;
        $this->necessary = $nec;
        $this->functional = $fun;
        $this->performance = $perf;
        $this->ads = $ads;
    }

    // GETTERS / SETTERS
    public function getUtilisateurId(): int { return $this->utilisateur_id; }
    public function getReadCGU(): bool      { return $this->read_cgu; }
    public function getNecessary(): bool    { return $this->necessary; }
    public function getFunctional(): bool   { return $this->functional; }
    public function getPerformance(): bool  { return $this->performance; }
    public function getAds(): bool          { return $this->ads; }

    public function setUtilisateurId(int $id): void {
        $this->utilisateur_id = $id;
    }
}
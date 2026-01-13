<?php
class Cookie {
    private int $utilisateur_id;
    private bool $read_cgu;
    private bool $necessary;
    private bool $functional;
    private bool $performance;
    private bool $ads;

    public function __construct(bool $read_cgu, bool $necessary, bool $functional, bool $performance, bool $ads)
    {
        $this->utilisateur_id = -1; //temporaire
        $this->read_cgu = $read_cgu;
        $this->necessary = $necessary;
        $this->functional = $functional;
        $this->performance = $performance;
        $this->ads = $ads;
    }

    public function getUtilisateurId(){
        return $this->utilisateur_id;
    }

    public function getReadCGU(){
        return $this->read_cgu;
    }

    public function getNecessary(){
        return $this->necessary;
    }
    
    public function getFunctional(){
        return $this->functional;
    }

    public function getPerformance(){
        return $this->performance;
    }
    
    public function getAds(){
        return $this->ads;
    }

    public function setUtilisateurId(int $id){
        $this->utilisateur_id = $id;
    }
}
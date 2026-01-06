<?php
class Famille{
    private int $id;
    private Utilisateur $personneAides;
    private array $aidants;
    private array $personnelsPro;
    private Utilisateur $aidantAdmin;
    private int $codeInvitation;

    public function __construct(Utilisateur $aidantAdmin)
    {
        $this->aidantAdmin = $aidantAdmin;
        $this->aidants = [];
        $this->personnelsPro = [];
        $this->codeInvitation = rand(100000, 999999);
    }

    public function getMembres(){
        /***** INUTILE *****/
    }

    public function getId(){
        return $this->id;
    }

    public function getAidants(){
        return $this->aidants;
    }

    public function getPersonnelsPro(){
        return $this->personnelsPro;
    }

    public function getAidantAdmin(){
        return $this->aidantAdmin;
    }

    public function getPersonneAides(){
        return $this->personneAides;
    }

    public function getCodeInvitation(){
        return $this->codeInvitation;
    }

    public function ajouterMembre(Utilisateur $user, Role $role){
        switch ($role) {
            case Role::AIDE:
                //Vérifier qu'il n'y a pas déjà une personne aidé
                if(!isset($this->personneAides)){
                    throw new Exception("La famille dispose déjà d'une personne à aider !");
                }else{
                    $this->personneAides = $user;
                    break;
                }

            case Role::AIDANT:
                $this->aidants[] = $user;
                break;

            case Role::PERSONNEL_PRO:
                $this->personnelsPro[] = $user;
                break;

            case Role::ADMIN:
                // Si il y a un admin (vivant) alors on peut pas ajouter d'admin.ù
                //S'il est mort, on peut ajouter un nouveau Admin.
                if(isset($this->aidantAdmin)){
                    $this->aidantAdmin = $user;
                    break;
                }else{
                    throw new Exception("La famille dispose déjà d'un aidant admin!");     
                }
        }
    }  
     
    public function supprimerMembre(Utilisateur $user, Role $role){
        
        if ($user === $this->aidantAdmin) {
            if(!$user->estVivant()){
                unset($this->aidantAdmin);
            }else{
                //Si l'Admin n'est pas mort, il ne peut pas être supprimé
                throw new Exception("Impossible de supprimer l'administrateur de la famille");
            }
        }

        // Supprimer la personne aidée
        if (isset($this->personneAides) && $user === $this->personneAides) {
            $this->personneAides = null;
            return;
        }

        // Supprimer un aidant
        foreach ($this->aidants as $index => $aidant) {
            if ($aidant === $user) {
                unset($this->aidants[$index]);
                $this->aidants = array_values($this->aidants);
                return;
            }
        }

        // Supprimer un personnel pro
        foreach ($this->personnelsPro as $index => $pro) {
            if ($pro === $user) {
                unset($this->personnelsPro[$index]);
                $this->personnelsPro = array_values($this->personnelsPro);
                return;
            }
        }

}}

/*

+ getMembres() : vector<String>
+ supprimerMembre(u: Utilisateur) : void
+ setCodeInvitation(code: String) : void

*/
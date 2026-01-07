<?php
class Famille{
    private int $id;
    private string $nom;
    private ?Utilisateur $personneAides = null;
    private array $aidants;
    private array $personnelsPro;
    private ?Utilisateur $aidantAdmin;
    private int $codeInvitation;

    public function __construct(Utilisateur $aidantAdmin, string $nom)
    {
        $this->aidantAdmin = $aidantAdmin;
        $this->nom = $nom;
        $this->aidants = [];
        $this->personnelsPro = [];
        $this->codeInvitation = rand(100000, 999999);
    }

    public function getMembres(){
        /***** INUTILE *****/

    }

    public function getId():int{
        return $this->id;
    }

    public function getNom():string{
        return $this->nom;
    }

    public function getAidants():array{
        return $this->aidants;
    }

    public function getPersonnelsPro():array{
        return $this->personnelsPro;
    }

    public function getAidantAdmin():Utilisateur|null{
        return $this->aidantAdmin;
    }

    public function getPersonneAides():Utilisateur|null{
        return $this->personneAides;
    }

    public function getCodeInvitation():int{
        return $this->codeInvitation;
    }

    public function ajouterMembre(Utilisateur $user, Role $role){
        switch ($role) {
            case Role::AIDE:
                //Vérifier qu'il n'y a pas déjà une personne aidé
                if(isset($this->personneAides)){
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
                // Si il y a un admin (vivant) alors on peut pas ajouter d'admin.
                //S'il est mort, on peut ajouter un nouveau Admin.
                if(!isset($this->aidantAdmin) || !$this->aidantAdmin->estVivant()){
                    $this->aidantAdmin = $user;
                    break;
                }else{
                    throw new Exception("La famille dispose déjà d'un aidant admin !");     
                }
        }
    }  
     
    public function supprimerMembre(Utilisateur $user, Role $role){
        switch ($role){

        case Role::ADMIN:
            // On ne peut supprimer l'admin que s'il est mort
            if ($user === $this->aidantAdmin) {
                if (!$user->estVivant()) {
                    $this->aidantAdmin = null;
                    return;
                }
                throw new Exception("Impossible de supprimer l'admin vivant");
            }
            break;

        case Role::AIDE:
            if (isset($this->personneAides) && $user === $this->personneAides) {
                unset($this->personneAides);
                return;
            }
            break;

        case Role::AIDANT:
            foreach ($this->aidants as $unAidant) {
                if ($unAidant === $user) {
                    unset($this->aidants[$unAidant]);
                    $this->aidants = array_values($this->aidants);
                    return;
                }
            }
            break;

        case Role::PERSONNEL_PRO:
            foreach ($this->personnelsPro as $pro) {
                if ($pro === $user) {
                    unset($this->personnelsPro[$pro]);
                    $this->personnelsPro = array_values($this->personnelsPro);
                    return;
                }
            }
            break;
    }
    throw new Exception("Le membre n'existe pas dans ce rôle"); 
    }

}
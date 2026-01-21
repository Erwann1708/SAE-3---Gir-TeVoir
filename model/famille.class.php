<?php
require_once(__DIR__ . '/Role.enum.php');

/**
 * La classe Famille représente la notion de famille d'utilisateur. Autrement dit,
 * une famille contient les différents types d'utilisateur possible ainsi qu'un
 * code d'invitation propre à la famille qui permet d'inviter les membres.
 */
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
        $aidantAdmin->ajouterFamille($this,ROLE::ADMIN);
        $this->nom = $nom;
        $this->aidants = [];
        $this->personnelsPro = [];
        $this->id = -1;  //Id par défaut est incrémenté ensuite dans la base de données
        $this->codeInvitation = rand(100000, 999999);
    }

    /* GETTERS / SETTERS */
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

    public function setId(int $id):void{
        $this->id = $id;
    }

    /**
     * Ajoute un nouveau membre avec le rôle choisie. 
     * Si il y a déjà un ADMIN, on refuse l'ajout
     * Si il y a déja un AIDANT, on refuse l'ajout
     */
    public function ajouterMembre(Utilisateur $user, Role $role){
        switch ($role) {
            case Role::AIDE:
                //Vérifier qu'il n'y a pas déjà une personne aidé
                if(isset($this->personneAides)){
                    throw new Exception("La famille dispose déjà d'une personne à aider !");
                }else{
                    $this->personneAides = $user;
                    $user->ajouterFamille($this,$role);
                    break;
                }

            case Role::AIDANT:
                $this->aidants[] = $user;
                $user->ajouterFamille($this,$role);
                break;

            /*case Role::PERSONNEL_PRO:
                $this->personnelsPro[] = $user;
                $user->ajouterFamille($this,$role);
                break;
            */
            case Role::ADMIN:
                // Si il y a un admin (vivant) alors on peut pas ajouter d'admin.
                //S'il est mort, on peut ajouter un nouveau Admin.
                if(!isset($this->aidantAdmin) || !$this->aidantAdmin->estVivant()){
                    $this->aidantAdmin = $user;
                    $user->ajouterFamille($this,$role);
                    break;
                }else{
                    throw new Exception("La famille dispose déjà d'un aidant admin !");     
                }
        }
    }  
     
    /**
     * Supprime l'utilisateur qui correspond au rôle.
     * Si l'ADMIN est vivant on ne peut pas le supprimer de la Famille
     * Sinon on peut le supprimer
     */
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
            foreach ($this->aidants as $index => $unAidant) {
            if ($unAidant === $user) {
                unset($this->aidants[$index]); //supprimer l'aidant
                $this->aidants = array_values($this->aidants); // réindexer
                return;
            }
        }

        /*case Role::PERSONNEL_PRO:
            foreach ($this->personnelsPro as $index => $pro) {
        if ($pro === $user) {
            unset($this->personnelsPro[$index]);
            $this->personnelsPro = array_values($this->personnelsPro);
            return;
        }
        }*/
        }
    throw new Exception("Le membre n'existe pas dans ce rôle"); 
    }

}
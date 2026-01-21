<?php
session_start();
include_once(__DIR__."/../framework/view.class.php");

// Récupération de la page demandée (par défaut 'mentions')
$page = $_GET['page'] ?? 'mentions';
$title = "Mentions Légales";
$content = "";

// --- CONTENU DES PAGES ---

if ($page === 'cgu') {
    $title = "Conditions Générales d'Utilisation";
    $content = "
    <h3>Objet</h3>
    <p>Les présentes Conditions Générales d’Utilisation ont pour objet de définir les modalités d’accès et d’utilisation de l’application web « GIR & te voir ». Cette application a pour but d’aider les aidants familiaux à gérer les aspects administratifs, budgétaires et documentaires liés à l’accompagnement d’une personne en perte d’autonomie.</p>

    <h3>Accès à l’application</h3>
    <p>L’application est accessible via un navigateur web sur téléphone portable et ordinateur. L’accès aux fonctionnalités nécessite la création d’un compte utilisateur. Différents profils existent :</p>
    <ul>
        <li>Aidant administrateur</li>
        <li>Aidant</li>
        <li>Personne aidée</li>
        <li>Professionnel de santé</li>
    </ul>
    <p>Les droits d’accès et les fonctionnalités disponibles dépendent du rôle attribué par l’aidant administrateur.</p>

    <h3>Inscription et compte utilisateur</h3>
    <p>Lors de l’inscription, l’utilisateur s’engage à fournir des informations exactes et à jour. Chaque utilisateur est responsable de la confidentialité de ses identifiants de connexion. Toute utilisation effectuée via un compte est réputée avoir été réalisée par son titulaire.</p>

    <h3>Utilisation des services</h3>
    <p>L’utilisateur s’engage à utiliser l’application uniquement dans le cadre prévu, à savoir :</p>
    <ul>
        <li>La gestion administrative (simulateur d’aides, alertes de renouvellement)</li>
        <li>La gestion budgétaire (saisie de recettes et dépenses)</li>
        <li>Le stockage et le partage de documents</li>
    </ul>
    <p>Toute utilisation abusive, frauduleuse ou contraire à la loi est strictement interdite.</p>

    <h3>Responsabilités</h3>
    <p>L’application « GIR & te voir » est un outil d’aide à la gestion. Les informations fournies (simulateur d’aides, budgets, documents) n’ont pas de valeur légale ou médicale.</p>
    <p>L’éditeur ne saurait être tenu responsable :</p>
    <ul>
        <li>D’erreurs de saisie par les utilisateurs ;</li>
        <li>De décisions prises sur la base des informations présentes dans l’application ;</li>
        <li>D’éventuelles interruptions temporaires du service.</li>
    </ul>

    <h3>Données personnelles</h3>
    <p>L’application traite des données personnelles et sensibles (santé, finances). Ces données sont :</p>
    <ul>
        <li>Stockées de manière sécurisée ;</li>
        <li>Accessibles uniquement aux utilisateurs autorisés ;</li>
        <li>Traitées conformément au Règlement Général sur la Protection des Données (RGPD).</li>
    </ul>
    <p>Les mots de passe sont chiffrés et les données sont cloisonnées par famille.</p>

    <h3>Droits des utilisateurs</h3>
    <p>Conformément au RGPD, chaque utilisateur dispose des droits suivants :</p>
    <ul>
        <li>Droit d’accès à ses données ;</li>
        <li>Droit de rectification ;</li>
        <li>Droit de transmission du statut administrateur après le décès dudit concerné.</li>
    </ul>
    <p>Toute demande peut être effectuée auprès de l’administrateur de l’application.</p>

    <h3>Modification et Acceptation</h3>
    <p>Les présentes CGU peuvent être modifiées à tout moment. L’utilisation de l’application implique l’acceptation pleine et entière des présentes Conditions Générales d’Utilisation.</p>
    ";

} elseif ($page === 'confidentialite') {
    $title = "Politique de Confidentialité";
    $content = "
    <h3>Article 1 : Préambule</h3>
    <p>La présente politique de confidentialité a pour but d'informer les utilisateurs de l'application <strong>GIR & te voir</strong> sur la manière dont sont collectées et traitées leurs données personnelles. Elle complète les mentions légales et les Conditions Générales d'Utilisation.</p>

    <h3>Article 2 : Principes de collecte (RGPD)</h3>
    <p>Conformément à l'article 5 du Règlement européen 2016/679, les données à caractère personnel sont :</p>
    <ul>
        <li>Traitées de manière licite, loyale et transparente ;</li>
        <li>Collectées pour des finalités déterminées, explicites et légitimes ;</li>
        <li>Adéquates, pertinentes et limitées à ce qui est nécessaire ;</li>
        <li>Traitées de façon à garantir une sécurité appropriée.</li>
    </ul>

    <h3>Article 3 : Données collectées</h3>
    <p>Dans le cadre de l'utilisation de l'application, nous collectons les catégories de données suivantes :</p>
    <ul>
        <li><strong>Identité :</strong> Nom, Prénom, Date de naissance, Adresse email, Mot de passe, Age;</li>
        <li><strong>Données de santé :</strong> Niveau de GIR, statut d'aidant, situation de handicap, Nationalité, Type d'hébergement;</li>
        <li><strong>Données financières :</strong> Revenus, budget, dépenses saisies ;</li>
        <li><strong>Documents :</strong> Fichiers téléchargés (PDF, Images) contenant des justificatifs administratifs ;</li>
        <li><strong>Données de connexion :</strong> Adresse IP, logs de connexion.</li>
    </ul>

    <h3>Article 4 : Finalité du traitement</h3>
    <p>Ces données sont collectées uniquement pour :</p>
    <ul>
        <li>La gestion de votre compte utilisateur et de l'espace famille ;</li>
        <li>Le calcul d'éligibilité aux aides via le simulateur ;</li>
        <li>Le suivi des démarches administratifs et la gestion des alertes de renouvellement ;</li>
        <li>Le stockage sécurisé de vos documents justificatifs.</li>
    </ul>
    <p>Aucune donnée n'est revendue à des tiers.</p>

    <h3>Article 5 : Hébergement des données</h3>
    <p>L'application et sa base de données sont actuellement hébergées en France. Les données sont stockées sur des serveurs sécurisés (Serveur Universitaire) .</p>

    <h3>Article 6 : Responsable du traitement</h3>
    <p>Le responsable du traitement des données est l'équipe projet <strong>GIR & te voir</strong>.</p>
    <p>Vous pouvez contacter la responsable par email pour toute question relative à vos données sur Noémie@Girtevoir.org.</p>

    <h3>Article 7 : Vos droits</h3>
    <p>Conformément au RGPD, vous disposez des droits suivants :</p>
    <ul>
        <li><strong>Droit d'accès et de rectification :</strong> Vous pouvez consulter et modifier vos informations via votre profil ;</li>
        <li><strong>Droit à l'effacement :</strong> Vous pouvez demander la suppression de votre compte et de tous vos documents ;</li>
        <li><strong>Droit à la limitation et à l'opposition</strong> du traitement ;</li>
        <li><strong>Droit à la portabilité</strong> de vos données.</li>
    </ul>

    <h3>Article 8 : Cookies</h3>
    <p>L'application utilise des <strong>cookies essentiels</strong> (cookies de session) nécessaires au maintien de votre connexion. Ces cookies ne nécessitent pas de consentement préalable.</p>

    <h3>Article 9 : Modification de la politique</h3>
    <p>L'éditeur se réserve le droit de modifier la présente Politique de Confidentialité à tout moment pour assurer sa conformité avec le droit en vigueur. L'utilisateur est invité à consulter cette page régulièrement.</p>
    ";
} else {
    // Par défaut : Mentions Légales
    $title = "Mentions Légales";
    $content = "
    <h3>Éditeur du site</h3>
    <p><strong>Nom de l'application :</strong> GIR & te voir</p>
    <p><strong>Responsable de publication :</strong> Noémie Guillaume</p>
    <p><strong>Adresse :</strong> 13 rue du codage</p>
    <p><strong>Contact :</strong> Noémie@Girtevoir.org</p>
    <p><strong>Numéro de TVA intracommunautaire :</strong> FR 38 121 726 267</p>
    <p><strong>Numéro de Siret :</strong> 564 143 879 00143</p>

    <h3>Hébergement</h3>
    <p>Le site est hébergé par :</p>
    <p><strong>Nom de l'hébergeur :</strong> IUT2 </p>
    <p><strong>Adresse :</strong> 2 Pl. Doyen Gosse, 38000 Grenoble</p>

    <h3>Propriété intellectuelle</h3>
    <p>L’ensemble de ce site relève de la législation française et internationale sur le droit d’auteur et la propriété intellectuelle. Tous les droits de reproduction sont réservés.</p>
    ";
}

//montre la page en question en fonction du lien donnée

$view = new View();
$view->assign('pageTitle', $title);
$view->assign('content', $content);
$view->display("legal.view.php");
?>
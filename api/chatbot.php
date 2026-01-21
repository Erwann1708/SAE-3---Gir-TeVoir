<?php
// Fichier : api/chatbot.php

session_start();
header('Content-Type: application/json');

// --- 1. SÉCURITÉ ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['reply' => "Méthode non autorisée."]);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['reply' => "Vous devez être connecté pour discuter."]);
    exit;
}

// --- 2. RÉCUPÉRATION DE L'HISTORIQUE ---
$input = json_decode(file_get_contents('php://input'), true);
$history = $input['history'] ?? [];

if (empty($history) || !is_array($history)) {
    echo json_encode(['reply' => "Je n'ai pas entendu votre message."]);
    exit;
}

// =======================================================================
// 3. CONTEXTE (AIDES + APP + DÉFINITIONS GIR)
// =======================================================================

// A. DÉFINITION CLAIRE DU GIR
$contexteDefinitions = "
DÉFINITION DU GIR (Groupe Iso-Ressources) :
- Le GIR correspond au niveau de perte d'autonomie d'une personne âgée.
- Il existe 6 niveaux de GIR (de 1 à 6) :
  * GIR 1 : Perte d'autonomie la plus forte (personne confinée au lit ou fauteuil, fonctions mentales altérées).
  * GIR 2 : Grande perte d'autonomie (besoin d'aide pour la plupart des actes de la vie).
  * GIR 3 & 4 : Perte d'autonomie partielle (besoin d'aide pour toilette, repas...).
  * GIR 5 & 6 : Personne autonome ou avec besoin d'aide ponctuel (ménage).
- Important : L'APA (Allocation Personnalisée d'Autonomie) n'est versée que pour les GIR 1, 2, 3 et 4.
";

// B. LISTE DES AIDES
$listeAides = [
    'Aide au Répit' => "Droit au repos pour les aidants (Loi ASV). Docs: Déclaration honneur, Décision incapacité.",
    'APA' => "Allocation personnalisée d'autonomie (+60 ans, GIR 1 à 4). Docs: CNI, Avis impôt, RIB, Certificat médical.",
    'AJPA' => "Allocation journalière du proche aidant (congé indemnisé). Docs: Attestation employeur, RIB.",
    'ASH' => "Aide sociale à l’hébergement (EHPAD). Docs: CNI, Justif domicile, Avis impôt.",
    'APL' => "Aide au logement (CAF/MSA). Docs: CNI, Bail, RIB, Ressources.",
    'Ma Prime Adapt\'' => "Financement travaux adaptation logement. Docs: Devis, Avis impôt.",
    'Statut Proche Aidant' => "Reconnaissance officielle. Aucun doc requis."
];

$contexteAides = "LISTE AIDES :\n";
foreach ($listeAides as $nom => $desc) { $contexteAides .= "- $nom : $desc\n"; }

// C. FONCTIONNEMENT APP
$contexteApp = "
FONCTIONNEMENT APP :
1. BUDGET : Ajouter dépense/revenu via boutons dédiés. Catégorie 'SALAIRE' s'affiche à part. Projets avec tirelire possible.
2. COMPTE : Rôles ADMIN (créateur famille) et MEMBRE. Seul ADMIN invite. Tout le monde peut créer une famille.
3. DOCUMENTS : Stockage PDF/Images possible.
";

// =======================================================================
// 4. CONFIGURATION MISTRAL
// =======================================================================
$apiKey = '7Lkyv9E68hU8dtBs3ciiZxh9x2UyWtal'; 
$apiUrl = 'https://api.mistral.ai/v1/chat/completions';

$prenom = $_SESSION['user_prenom'] ?? 'l\'utilisateur';

// Prompt Système (On injecte la définition du GIR ici)
$systemPrompt = "
Tu es l'assistant de l'app 'GIR & te voir'. Utilisateur: $prenom.
RÈGLES DE SÉCURITÉ :
1. PAS de conseil médical (renvoyer vers médecin/15).
2. PAS de conseil juridique.
3. Utilise uniquement les infos fournies ci-dessous.

DONNÉES DE RÉFÉRENCE :
$contexteDefinitions
$contexteAides
$contexteApp
";

$messagesMistral = [];
$messagesMistral[] = ['role' => 'system', 'content' => $systemPrompt];

// Historique (10 derniers messages)
$historyRecent = array_slice($history, -10); 
foreach ($historyRecent as $msg) {
    if (isset($msg['role']) && isset($msg['content']) && in_array($msg['role'], ['user', 'assistant'])) {
        $messagesMistral[] = [
            'role' => $msg['role'],
            'content' => htmlspecialchars($msg['content'])
        ];
    }
}

$data = [
    'model' => 'mistral-tiny',
    'messages' => $messagesMistral,
    'temperature' => 0.3, // On baisse encore la température pour qu'il soit très factuel
    'max_tokens' => 350
];

// --- 5. ENVOI REQUÊTE ---
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $responseData = json_decode($response, true);
    $reply = $responseData['choices'][0]['message']['content'] ?? "Pas de réponse.";
} else {
    $reply = "Erreur technique (Code $httpCode).";
}

echo json_encode(['reply' => $reply]);
?>
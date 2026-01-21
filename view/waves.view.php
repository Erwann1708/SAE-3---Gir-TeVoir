<style>
    /* --- 1. LE FOND DÉGRADÉ ANIMÉ --- */
    .app-background {
        position: fixed;
        top: 0; 
        left: 0; 
        width: 100%; 
        height: 100%;
        z-index: -2; 
        background-size: 400% 400%;
        animation: gradient 20s ease infinite;

        /* --- OPTION ACTIVÉE : "Lumière du Matin" (Blanc -> Jaune très pâle) --- */
        /* C'est celle que tu as demandée : très lumineux, tire sur le blanc */
       /*background-image: linear-gradient(315deg, #ffffff 0%, #fffdf2 40%, #fff9db 75%, #ffeaa7 100%);

        /* --- OPTION 2 : "Gris Perle & Peps" (Gris très clair avec une pointe de bleu) --- */
         /*background-image: linear-gradient(315deg, #ffffff 0%, #f1f2f6 50%, #dfe4ea 100%); */

        /* --- OPTION 3 : "Rose Poudré" (Blanc vers Rose très pâle) --- */
         background-image: linear-gradient(315deg, #ffffff 0%, #fbd5e2 50%, #f3c8c3 100%);*/
        
        /* --- OPTION 4 : "Original" (Violets) --- */
        /* background-image: linear-gradient(315deg, #6c5ce7 0%, #a29bfe 40%, #e056fd 70%, #ff79cb 100%); */
        /*Sable chaud*/
        /*background-image: linear-gradient(315deg, #ffffff 0%, #fffceb 40%, #fae5b0 75%, #e6cf8b 100%);*/
        
    }

    /* --- 2. LES VAGUES --- */
    .wave-container {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: -1; 
        pointer-events: none; 
    }

    /* Vagues blanches semi-transparentes */
    .wave {
        background: rgba(255, 255, 255, 0.3); /* Un peu plus opaque pour le contraste */
        border-radius: 1000% 1000% 0 0;
        position: absolute;
        width: 200%;
        height: 12em;
        animation: wave 10s -3s linear infinite;
        transform: translate3d(0, 0, 0);
        opacity: 0.8;
        bottom: 0;
        left: 0;
    }

    .wave:nth-of-type(2) {
        bottom: -1.25em;
        animation: wave 18s linear reverse infinite;
        opacity: 0.8;
    }

    .wave:nth-of-type(3) {
        bottom: -2.5em;
        animation: wave 20s -1s reverse infinite;
        opacity: 0.9;
    }

    /* --- ANIMATIONS --- */
    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes wave {
        2% { transform: translateX(1); }
        25% { transform: translateX(-25%); }
        50% { transform: translateX(-50%); }
        75% { transform: translateX(-25%); }
        100% { transform: translateX(1); }
    }
</style>

<div class="app-background"></div>

<div class="wave-container">
    <div class="wave"></div>
    <div class="wave"></div>
    <div class="wave"></div>
</div>
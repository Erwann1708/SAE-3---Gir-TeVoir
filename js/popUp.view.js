console.log("JS chargé");


function setCookie(name, value) {
    document.cookie = `${name}=${encodeURIComponent(value)}; SameSite=Lax`;
}

function getCookie(name) {
    const cookie = document.cookie
        .split("; ")
        .find(row => row.startsWith(name + "="));

    return cookie ? decodeURIComponent(cookie.split("=")[1]) : null;
}

/*--------------------------------------------------------------*/

document.addEventListener("DOMContentLoaded", () => {
    const popup = document.getElementById("cookie");
    const form = document.querySelector(".cgu");
    const refuseBtn = document.querySelector(".btn-refuse");

    console.log(popup, form, refuseBtn);
    
    if (!popup || !form || !refuseBtn) return;

    // Si déjà consenti → on ne montre pas la popup
    /*if (getCookie("cookieConsent")) {
        popup.style.display = "none";
        return;
    }*/

    // REFUSER (sauf nécessaires)
    refuseBtn.addEventListener("click", () => {
        const consent = {
        read: true,
        necessary: true,
        functional: false,
        performance: false,
        ads: false
        };

        setCookie("cookieConsent", JSON.stringify(consent));

        alert("Le site ne peut pas fonctionner correctement sans les cookies fonctionnels.\nVous devez quitter le site ou changer votre décision.");

        //popup.style.display = "none";
    });

    // VALIDER LE FORMULAIRE
    form.addEventListener("submit", (e) => {
        e.preventDefault();

        const consent = {
            read: true,
            necessary: true,
            functional: form.elements["functional"].checked,
            performance: form.elements["performance"].checked,
            ads: form.elements["ads"].checked
        };

        setCookie("cookieConsent", JSON.stringify(consent));
        popup.style.display = "none";
    });
});




document.addEventListener('DOMContentLoaded', function() {
    const flash = document.getElementById('flash-message');
    if (flash) {
        // Après 4 secondes, faire disparaître le message
        setTimeout(() => {
            flash.classList.add('fade-out');
        }, 4000);

        // Supprimer le div du DOM après la transition
        flash.addEventListener('transitionend', () => {
            flash.remove();
        });
    }
});

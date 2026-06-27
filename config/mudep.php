<?php

/**
 * Paramètres métier MUDEP (hors .env).
 */
return [

    /**
     * Rôles Spatie autorisés à accéder au back-office /admin.
     * Le rôle « membre » n’est pas listé : ces comptes vont vers l’espace membre.
     */
    'admin_panel_roles' => [
        'administrateur-general',
        'tresorier-general',
        'tresorier-regional',
        'commis-village',
        'commissaire-comptes',
        'bureau-executif',
        'gestionnaire-contenu',
    ],

];

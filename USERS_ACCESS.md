# Comptes utilisateurs et acces menus

Mot de passe commun a tous les comptes seeds : `password`

Connexion via **email** (pas de username separe).

## Administrateur

- **Nom :** Administrateur
- **Email :** `admin@example.com`
- **Mot de passe :** `password`
- **Role :** `admin`
- **Menus :** Dashboards, Mon profil, Utilisateurs, Sliders accueil, Doyennes, Rapports doyennes, Paroisses, Membres, Niya ya mwezi, Statistiques membres, Ressources, Photos & videos, Activites, Commentaires, Emissions Radio Maria, Documents, Biens & stock, Caisse, Contacts

## Charge Activites et Ressources

- **Nom :** Charge Activites et Ressources
- **Email :** `activites@example.com`
- **Mot de passe :** `password`
- **Role :** `activites_ressources`
- **Menus :** Dashboards, Mon profil, Sliders accueil, Ressources, Photos & videos, Activites, Commentaires

## Charge Radio Maria

- **Nom :** Charge Radio Maria
- **Email :** `radio@example.com`
- **Mot de passe :** `password`
- **Role :** `radio_maria`
- **Menus :** Dashboards, Mon profil, Emissions Radio Maria

## Gestionnaire Donnees

- **Nom :** Gestionnaire Donnees
- **Email :** `donnees@example.com`
- **Mot de passe :** `password`
- **Role :** `manager_donnees`
- **Menus :** Dashboards, Mon profil, Doyennes, Rapports doyennes, Paroisses, Membres, Niya ya mwezi, Statistiques membres, Contacts

## Secretariat

- **Nom :** Secretariat
- **Email :** `secretariat@example.com`
- **Mot de passe :** `password`
- **Role :** `secretariat`
- **Menus :** Dashboards, Mon profil, Doyennes, Rapports doyennes, Paroisses, Membres, Niya ya mwezi, Statistiques membres, Contacts, Documents
- **Note :** meme acces donnees que `manager_donnees`, plus Documents

## Zelateur

- **Nom :** Zelateur
- **Email :** `zelateur@example.com`
- **Mot de passe :** `password`
- **Role :** `zelateur`
- **Menus :** Acces complet (comme Administrateur) — Dashboards, Mon profil, Utilisateurs, Sliders accueil, Doyennes, Rapports doyennes, Paroisses, Membres, Niya ya mwezi, Statistiques membres, Ressources, Photos & videos, Activites, Commentaires, Emissions Radio Maria, Documents, Biens & stock, Caisse, Contacts

## Gestionnaire Stock (Biens & stock)

- **Nom :** Gestionnaire Stock
- **Email :** `stock@example.com`
- **Mot de passe :** `password`
- **Role :** `gestionnaire_stock`
- **Menus :** Dashboards, Mon profil, Biens & stock (`/admin/biens`)

## Tresorerie

- **Nom :** Tresorerie
- **Email :** `tresorerie@example.com`
- **Mot de passe :** `password`
- **Role :** `tresorerie`
- **Menus :** Dashboards, Mon profil, Caisse

## Notes

- Les menus publics du site (Accueil, A propos, Doyennes, Activites, Ressources, Radio Maria, Galerie, Contact) sont accessibles a tous sans connexion.
- Pour recreer ces comptes : `php artisan migrate` puis `php artisan db:seed`
- Pour activer automatiquement la Niya ya mwezi du mois : `php artisan niamwezi:activate-current` (planifie aussi chaque jour a 00:05)
- FFmpeg est requis pour compresser/convertir les emissions Radio Maria en `.mp4` lorsque le fichier depasse 40 Mo
- Les fichiers (images, PDF, TXT, audios) sont stockes directement dans `public/` (plus de lien `storage`) :
  - `public/sliders`, `public/activites`, `public/ressources`
  - `public/uploads/photovideo/photos`, `public/uploads/photovideo/videos`
  - Admin medias : URL `/admin/gestion-medias` (ne plus utiliser `/photovideo` — conflit dossier)
  - `public/emissions-radio-maria`, `public/documents-electroniques`
  - `public/rapports/doyennes`, `public/pieces-caisse`, `public/profile-photos`

## Vider le cache manuellement (si `php artisan` echoue en ligne)

Dans le gestionnaire de fichiers (cPanel) ou via FTP, **supprime le contenu** (pas les dossiers eux-memes) de :

1. `bootstrap/cache/`
   - supprimer : `config.php`, `routes-*.php`, `events.php`, `services.php` (si presents)
   - **garder** : `.gitignore`
2. `storage/framework/cache/data/`
   - supprimer tous les sous-dossiers / fichiers
3. `storage/framework/views/`
   - supprimer tous les fichiers `.php` compiles
4. `storage/framework/sessions/` (optionnel)
   - supprimer les fichiers de session

Ensuite recharge le site. Si besoin, recree un fichier vide `.gitignore` dans ces dossiers.

> Astuce : ne lance `php artisan ...` en ligne que si la version PHP du serveur correspond a celle du projet (souvent PHP 8.2+).

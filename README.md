# GGCom - Inscription Infolettre

Extension WordPress sur mesure développée pour le site **123 Nous Irons Aux Bois** (`123nousironsauxbois.fr`). Elle permet de gérer l'inscription à l'infolettre via l'API Brevo (v3) et l'envoi automatique de l'e-mail d'accès au cours en ligne de vannerie sauvage.

## ✨ Fonctionnalités

* **Architecture légère & rapide :** Aucun appel manuel à `wp-load.php` ; chargement conditionnel des styles et scripts uniquement sur les pages concernées.
* **Double intégration :**
  * **Shortcode natif :** `[ggcom_infolettre]` pour une intégration directe dans l'éditeur de blocs (Twenty Twenty-Five).
  * **Route Iframe dédiée :** URL autonome `/formulaire-cours-gratuit/vannerie/` sans en-tête ni pied de page pour les intégrations externes.
* **Intégration Brevo (API v3) :** Ajout et mise à jour automatique des contacts dans les listes ciblées (`listIds`).
* **E-mail transactionnel HTML :** Envoi immédiat du lien d'accès au cours via `wp_mail()` avec template HTML dédié.
* **Sécurité renforcée :** Vérification par Nonce WordPress, champ piège anti-bot (Honeypot), nettoyage des entrées (`Sanitization`) et échappement des sorties (`Escaping`).

---

## 📁 Structure du projet

```text
ggcom-inscription-infolettre/
├── .github/
│   └── workflows/
│       └── deploy.yml                # Déploiement automatisé vers le serveur FTP
├── assets/
│   ├── css/
│   │   └── form.min.css              # Feuille de style du formulaire
│   │   └── modal.min.css              # Feuille de style de la pop-up
│   ├── images/
│   │   └── vannerie-feuilles-tressees.jpg
│   └── js/
│       └── form.min.js               # Soumission asynchrone (Fetch / AJAX)
│   │   └── modal.min.js              # Script de la pop-up
├── includes/
│   ├── class-handler.php             # Traitement AJAX, appel API Brevo et envoi d'e-mail
│   ├── class-router.php              # Gestion de la route personnalisée /formulaire-cours-gratuit/vannerie/
│   └── class-shortcode.php           # Enregistrement du shortcode et chargement des assets
│   └── class-modal.php               # Addichage conditionnel et différé de la pop-up d"inscription
├── templates/
│   ├── email-cours-vannerie.php      # Template HTML de l'e-mail envoyé aux inscrits
│   ├── form-content.php              # Structure HTML commune du formulaire
│   ├── modal.php                     # Coquille HTML minimale pour la Modal Pop-up
│   └── iframe-wrapper.php            # Coquille HTML minimale pour la route iframe
├── .gitignore
├── README.md
└── ggcom-inscription-infolettre.php  # Point d'entrée principal de l'extension
```

---

## ⚙️ Prérequis & Installation

1. **Prérequis :** PHP 8.0+ et WordPress 6.0+.
2. **Configuration de la clé API Brevo :**
   Ajoutez votre clé API Brevo dans le fichier `wp-config.php` à la racine de votre installation WordPress (avant la ligne *« C’est tout, ne touchez pas à ce qui suit ! »*) :
   ```php
   define('BREVO_API_KEY', 'xkeysib-votre-cle-api-brevo-ici');
   ```
3. **Installation :**
   * Placez le dossier `ggcom-inscription-infolettre` dans `/wp-content/plugins/`.
   * Activez l'extension dans le tableau de bord WordPress (**Extensions > Extensions installées**).
   * *Note : L'activation rafraîchit automatiquement les règles de permaliens pour activer la route `/formulaire-cours-gratuit/vannerie/`.*

---

## 🚀 Utilisation

### 1. Via le Shortcode (sur le site principal)
Insérez simplement le bloc **Code court** dans n'importe quelle page ou article WordPress avec :
```text
[ggcom_infolettre]
```

### 2. Via l'URL dédiée (pour une Iframe)
Le formulaire est accessible de manière autonome à l'adresse :
```text
https://123nousironsauxbois.fr
```
Exemple d'intégration HTML :
```html
<iframe src="https://123nousironsauxbois.fr" width="100%" height="480" frameborder="0" loading="lazy"></iframe>
```

---

## 🛠️ Maintenance & Mise à jour

* **Cache navigateur :** Lors de toute modification dans `assets/css/` ou `assets/js/`, pensez à incrémenter la constante `GGCOM_INFOLETTRE_VERSION` dans `ggcom-inscription-infolettre.php` pour forcer le rechargement des fichiers chez les visiteurs.
* **Permaliens :** Si l'URL `/formulaire-cours-gratuit/vannerie/` renvoie une erreur 404 après une migration, rendez-vous dans **Réglages > Permaliens** et cliquez sur **Enregistrer les modifications**.

---

## 👤 Auteur

**Gaël GERARD**

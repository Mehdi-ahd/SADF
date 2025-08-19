
# Plateforme d'Authentification Multi-Facteurs (Laravel)

Ce projet est une plateforme d’authentification multi-facteurs développée avec Laravel. Il permet de sécuriser la connexion des utilisateurs à l’aide de deux moyens de vérification : **e-mail** et **WhatsApp (via Twilio sandbox)**.

---

## Pré-requis (pour une machine sans aucune installation)

Avant d'exécuter ce projet, installez les éléments suivants :

- [PHP >= 8.0](https://www.php.net/downloads.php)
- [Composer](https://getcomposer.org/download/)
- [MySQL](https://dev.mysql.com/downloads/mysql/) ou [MariaDB](https://mariadb.org/)
- Un environnement local recommandé comme :
  - [XAMPP](https://www.apachefriends.org/fr/index.html)
  - [WAMP](https://www.wampserver.com/)
  - [Laragon](https://laragon.org/)
- (Optionnel pour le front-end) [Node.js et npm](https://nodejs.org/)

---

## Installation

1. **Décompressez l’archive** contenant le projet.

2. **Ouvrez un terminal dans le dossier du projet**.

3. **Installez les dépendances PHP** :
   ```bash
   composer install
   ```

4. **Créez une base de données vide** nommée exactement :
   ```
   project_laravel_app
   ```
   **Ou importez la base de données depuis le fichier "project_laravel_app.sql" présent dans le dossier du projet et ignorez le point 5**

5. **Lancez les migrations** pour créer les tables :
   ```bash
   php artisan migrate
   ```

6. **Démarrez le serveur Laravel** :
   ```bash
   php artisan serve
   ```

7. **Ouvrez l'application** dans votre navigateur :
   ```
   http://127.0.0.1:8000
   ```

> Le fichier `.env` est déjà configuré. Vous n'avez pas besoin de le modifier ni de générer une clé (`php artisan key:generate`) car cela a été fait au préalable.

---

## Utilisation

1. **Inscrivez-vous** si c’est votre première visite, ou **connectez-vous** si vous avez déjà un compte.

2. Lors de la connexion, vous pouvez choisir d’envoyer le code de vérification :
   - **Par e-mail**
   - **Par WhatsApp** (nécessite une étape de validation décrite ci-dessous)

3. Saisissez le **code reçu** pour accéder au tableau de bord.

---

## Vérification via WhatsApp (Twilio Sandbox)

Avant de recevoir un message WhatsApp de la plateforme, vous devez :

- Envoyer le message suivant via WhatsApp :
  ```
  Join queen-during
  ```
- À ce numéro : **+1 415 523 8886**

Cette étape est nécessaire uniquement pour activer la sandbox Twilio depuis votre compte WhatsApp.

---

## Remarques

- Assurez-vous que votre ordinateur est connecté à Internet pour recevoir les e-mails.
- Si vous utilisez un environnement comme XAMPP/WAMP, démarrez **Apache** et **MySQL** avant de lancer Laravel.
- Laravel utilise le port `8000` par défaut. Si ce port est occupé, il est possible d’en spécifier un autre :
  ```bash
  php artisan serve --port=8080
  ```

---

## Auteurs

- Développé par les membres du groupe 8.
- **PATINDE NOLAN et BOURAIMA Aslam** 
Responsables de la partie **backend** :
  - Définition des **routes Laravel**.
  - Création des **vues Blade**.
  - Implémentation de la logique dans le **contrôleur `UserController.php`**.
  - Intégration de l'envoi de code via **e-mail** et **WhatsApp (Twilio)**.


- **BOURAIMA Aslam et DJOKO Ezéchiel** 
Responsables de la **logique JavaScript** :
  - Gestion des **interactions dynamiques** (animations, comportements client).
  - Validation des formulaires côté client.
  - Mise en place des scripts JS spécifiques.

- **Les autres membres du groupe sous la supervision de CHANGOTADE Jean-Jaurès et DJOKO Ezéchiel** 
Responsables du **design (front-end)** :
  - Conception de l’**interface utilisateur**.
  - Stylisation des pages avec **HTML/CSS**.
  - Définition de l'identité visuelle de la plateforme.

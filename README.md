# ISI SUPTECH - Thème Enfant WordPress & Base de Données

Ce dépôt contient le thème WordPress personnalisé et la base de données associés au projet de site internet pour l'institut **ISI SUPTECH**.

## Contenu du Projet

1.  **Thème Enfant (`hello-elementor-isi`)** : Contient tous les templates personnalisés (Header, Footer, Page, Index), les feuilles de styles (`style.css` intégrant les animations), les scripts FAQ, ainsi que les maquettes d'origine et les images locales du campus téléchargées depuis le site officiel de l'école.
2.  **Base de Données (`database.sql`)** : Contient la sauvegarde complète de la base de données MySQL du site, incluant toutes les pages pré-configurées (Accueil, Formations, Admissions, Vie Étudiante, À propos, Contact, etc.) avec leur mise en page structurée et prête pour l'édition visuelle via le constructeur **Elementor**.

---

## Instructions d'Installation et Restauration

Pour restaurer et faire fonctionner ce projet proprement :

### Étape 1 : Prérequis WordPress
*   Installez un site WordPress fonctionnel (localement ou en ligne).
*   Téléchargez et installez le thème parent gratuit **Hello Elementor** (dans `Apparence > Thèmes`).

### Étape 2 : Activer le Thème Enfant
*   Copiez le dossier `hello-elementor-isi` dans votre répertoire de thèmes : `/wp-content/themes/`.
*   Rendez-vous dans le tableau de bord de WordPress (`Apparence > Thèmes`) et **activez** le thème enfant **Hello Elementor ISI**.
*   Assurez-vous d'avoir installé et activé l'extension **Elementor**.

### Étape 3 : Importer la Base de Données
*   Ouvrez votre gestionnaire de base de données (comme phpMyAdmin, Adminer ou l'onglet Database de *Local by Flywheel*).
*   Importez le fichier `database.sql` fourni dans ce projet pour restaurer l'intégralité du contenu des pages, des métadonnées Elementor et de la configuration du site.
*   *Note : Après importation, vous devrez peut-être mettre à jour les URLs de votre base de données pour correspondre à votre nom de domaine local en utilisant une extension comme "Better Search Replace" (remplacer `http://suptech.local` ou `http://isisuptech.local` par votre URL locale actuelle).*

---

## Édition des Pages
Une fois restauré :
*   Toutes les 8 pages principales sont éditables directement.
*   Allez dans **Pages**, survolez n'importe quelle page (ex: *Accueil*) et cliquez sur **Modifier avec Elementor** pour éditer visuellement et en direct les textes, images et structures.

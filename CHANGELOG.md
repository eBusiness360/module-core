# Changelog — Maxcode_Core

Toutes les évolutions notables du module sont consignées ici.
Format : [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/), versionnage [SemVer](https://semver.org/lang/fr/).

## [1.0.20] — 2026-12-19

### Modifié
- Catalogue embarqué : **FAQ** devient un module payant (1.4.0) ; liens vers Packagist et GitHub retirés, son dépôt est privé. Aucun changement de code.

## [1.0.19] — 2026-12-18

### Ajouté
- Catalogue embarqué : nouveau module payant **Customer Grid** 1.0.4 (statistiques de commandes dans la grille Clients). Description traduite en fr_FR.

### Modifié
- Catalogue embarqué : dernières versions annoncées mises à jour (core 1.0.18->1.0.19, product-question 1.0.2->1.0.3, popup 1.1.1->1.1.2, product-labels 1.3.0->1.3.1, bank-transfer-qonto 0.7.1->0.7.3, easy-admin-order 0.7.1->0.8.0, accounting-export 1.0.0->1.0.1, commercial-discount 1.1.0->1.1.1, customer-approval 0.1.0->0.1.1, customer-attributes 0.1.1->0.1.2, delivery-date 0.1.4->0.1.5, instagram-feed 1.2.0->1.2.1, order-success 0.3.0->0.3.1, quote 0.5.2->0.5.3). Aucun changement de code.

## [1.0.18] — 2026-12-14

### Ajouté
- Catalogue embarqué : module payant **Customer Approval** 0.1.0, avec sa description en fr_FR.

### Modifié
- Catalogue embarqué : dernières versions annoncées mises à jour (Admin Theme 2.0.16, Translation Fixes 1.4.0, Store SMTP 1.1.0, Bank Transfer Qonto 0.7.1, Easy Admin Order 0.7.1, Address Format 1.2.1, Commercial Discount 1.1.0, Delivery Date 0.1.4, E-invoice Transmission 0.3.1, Instagram Feed 1.2.0, Order Success 0.3.0, Quote 0.5.2, Core 1.0.18). Aucun changement de code.

## [1.0.17] — 2026-12-10

### Corrigé
- Liste des modules : **b.connect Sign-in** s'affichait « Non installé » alors que le module est installé et actif. Le catalogue déclarait `Maxcode_Bconnect` au lieu de `Maxcode_BConnect`. Même erreur corrigée pour **E-invoice Transmission** (`Maxcode_EInvoiceTransmission`).
- La détection d'installation ne tient plus compte de la casse du nom de module (registre des composants et recherche dans le catalogue).

### Ajouté
- Test unitaire `CatalogConsistencyTest` : chaque nom de module et de paquet du catalogue est comparé à `etc/module.xml` et `composer.json` des paquets Maxcode présents à côté de Core (vendor/maxcode/ ou dépôts clonés).

## [1.0.16] — 2026-12-10

### Ajouté
- Catalogue embarqué : onze modules payants ajoutés — **Accounting Export** 1.0.0, **Address Format** 1.2.0, **b.connect Sign-in** 0.2.0, **Commercial Discount** 1.0.1, **Customer Attributes** 0.1.1, **Delivery Date** 0.1.3, **Deposit** 0.2.0, **E-invoice Transmission** 0.2.0, **Instagram Feed** 1.1.1, **Order Success** 0.2.0 et **Quote** 0.4.7. Descriptions traduites en fr_FR.

### Modifié
- Catalogue embarqué : dernières versions annoncées mises à jour (Admin Theme 2.0.14, Admin Theme Pro 1.2.0, Bank Transfer Qonto 0.7.0, Tracking Links 1.1.4, Translation Fixes 1.2.0, Ultimate Dashboard 0.28.0, Core 1.0.16). Aucun changement de code.

## [1.0.15] - 2026-12-10 — Texte de présentation

### Modifié
- Texte « À propos de Core » : « L'onglet Maxcode by eBusiness360.fr réunit les réglages de tous les modules Maxcode » (anglais et français).

## [1.0.14] - 2026-12-09 — Onglet Maxcode by eBusiness360.fr

### Modifié
- Onglet de configuration renommé « Maxcode by eBusiness360.fr », précédé du mini logo eBusiness360.

## [1.0.13] — 2026-12-04

### Ajouté
- Catalogue embarqué : trois modules payants ajoutés — **Bank Transfer Qonto** 0.5.0, **Easy Admin Order** 0.2.0 et **Ultimate Dashboard** 0.25.0. Descriptions traduites en fr_FR. Core 1.0.13. Aucun changement de code.

## [1.0.12] — 2026-12-03

### Ajouté
- Catalogue embarqué : six modules ajoutés — gratuits : **Accounting Lock** 1.0.2, **City Validation** 1.0.1, **Export Select All** 1.0.2 ; payants : **Cart Popup Breeze** 1.0.5, **Product Labels** 1.2.1, **Supplier Order** 1.7.1. Descriptions traduites en fr_FR.

### Modifié
- Catalogue embarqué : dernières versions annoncées mises à jour (Admin Theme 2.0.7, Admin Theme Pro 1.1.3, AI Assistant 1.4.9, FAQ 1.2.3, Search Relevance 2.1.6, Sitemap Exclude CMS 1.0.3, Store SMTP 1.0.2, Tracking Links 1.1.3, Translation Fixes 1.1.1, Core 1.0.12). Aucun changement de code.

## [1.0.11] — 2026-12-01

### Ajouté
- Catalogue embarqué : nouveau module gratuit **Store SMTP** (`maxcode/module-store-smtp` 1.0.0), qui fait partir
  chaque e-mail avec les réglages SMTP de sa propre vue de magasin. Description traduite en fr_FR. Core 1.0.11.
  Aucun changement de code.

## [1.0.10] — 2026-11-20

### Modifié
- Catalogue embarqué : dernières versions annoncées mises à jour (AI Assistant 1.4.8, Search Relevance 2.1.5, Translation Fixes 1.0.3, Admin Theme Pro 1.1.2, Core 1.0.10). Le bandeau de mise à jour signale donc les versions publiées depuis la 1.0.8, dont la compatibilité PHP 8.5. Aucun changement de code.

## [1.0.9] — 2026-11-20

### Ajouté
- Compatibilité PHP 8.5 : `composer.json` accepte désormais PHP 8.2 à 8.5. Les 58 fichiers du module passent le contrôle de syntaxe sous PHP 8.5.12 et les 164 tests unitaires (377 assertions) réussissent, sans aucune dépréciation.
- Catalogue embarqué : Core 1.0.9.

## [1.0.8] — 2026-11-20

### Modifié
- Documentation : badge de version Packagist dans le README.
- Catalogue embarqué : dernières versions annoncées mises à jour (Popup 1.0.3, Product Question 1.0.2, FAQ 1.2.1, Translation Fixes 1.0.2, Core 1.0.8). Aucun changement de code.

## [1.0.7] — 2026-11-19

### Modifié
- Catalogue embarqué : Popup (Maxcode_Popup 1.0.2, gratuit) est ajouté.
- Product Question : dernière version annoncée 1.0.0 → 1.0.1, avec ses liens Packagist et GitHub.
- Maxcode_Core : dernière version annoncée 1.0.3 → 1.0.7.

## [1.0.6] — 2026-11-19

### Modifié
- Catalogue embarqué : Search Relevance est disponible (version 2.1.0, payant, sans lien public : son dépôt est privé) ; il n'est plus « bientôt disponible ». Plus aucun module du catalogue n'est annoncé « bientôt ».

## [1.0.5] — 2026-11-19

### Modifié
- Catalogue embarqué : AI Assistant est disponible (version 1.4.0) ; il n'est plus « bientôt disponible ». Search Relevance reste annoncé « bientôt ». La bannière de promotion de l'assistant IA le dit.

## [1.0.4] — 2026-11-19

### Modifié
- Catalogue embarqué : les dernières versions annoncées suivent celles publiées sur Packagist (modules gratuits).
  - Maxcode_AdminBranding : dernière version annoncée 2.0.4 → 2.0.5.
  - Maxcode_Faq : dernière version annoncée 1.0.0 → 1.0.1.

## [1.0.3] — 2026-11-18

### Modifié
- Catalogue embarqué : ajout de Tracking Links (gratuit, liens Packagist et GitHub) ; dernière version de Core corrigée (elle était restée à 1.0.1).

## [1.0.2] — 2026-11-04

### Modifié
- Catalogue embarqué : Search Insights rejoint Search Relevance (un seul module, payant) ; AI Assistant ajouté (payant). Les deux sont « bientôt disponibles » jusqu'à leur livraison.
- Promotion de la page Core : AI Assistant (à la place de Search Insights).

## [1.0.1] — 2026-11-04

### Modifié
- Catalogue embarqué : liens Packagist de Core et de FAQ, ajout du module FAQ, versions à jour (Search Relevance 1.4.0) et description de Search Insights sans l'assistant IA, devenu un module à part.

## [1.0.0] — 2026-10-29 — Première version

### Ajouté
- Onglet d'administration **Maxcode** unique, déclaré par le module (Stores > Configuration), sur lequel les
  autres modules Maxcode viendront se brancher.
- Section **Stores > Configuration > Maxcode > Core**, sans aucune entrée dans le menu d'administration. Groupe
  **Modules Maxcode** : catalogue des modules Maxcode, gratuits puis payants (nom,
  description courte, type, statut « installé » avec version, « désactivé », « non installé » ou « bientôt
  disponible », lien vers la fiche). Le catalogue est embarqué dans le paquet (`etc/catalog.json`) : aucun appel
  réseau de lui-même, aucune télémétrie. Le statut se lit dans le registre des composants Magento, quel que soit le canal
  d'installation du module.
- **Mini-documentation** réutilisable en haut de la page de configuration d'un module, gratuit ou payant : un
  résumé et quelques points clés, plus un lien « Documentation complète ». Un module la déclare en DI (section,
  module, résumé et points facultatifs) ; le nom et la description viennent du catalogue. Toujours visible,
  affichée au-dessus du bandeau d'évolution.
- **Documentation embarquée** : « Documentation complète » ouvre une page d'administration qui affiche le
  `README.md` / `README.fr.md` livré DANS le paquet du module (langue de l'administrateur, repli sur l'anglais).
  Elle fonctionne donc aussi pour un module payant dont le dépôt est privé. Le HTML brut du README est supprimé,
  seuls les liens HTTPS sont conservés, les images sont retirées ; le chemin lu vient du registre des composants
  (jamais d'une saisie) et se limite aux modules Maxcode installés. Rendu par `league/commonmark` (nouvelle
  dépendance Composer) ; sans elle, le texte est affiché tel quel, échappé.
- Lien secondaire « Voir sur GitHub » pour les modules gratuits dont le dépôt est public (champ `docs_url` du
  catalogue, HTTPS uniquement ; jamais renseigné pour un module payant).
- **Bandeau « Allez plus loin avec … »** réutilisable : un module gratuit déclare en DI le module payant qu'il promeut
  (section de configuration, texte, titre et lien facultatifs) et le bandeau s'affiche en haut de sa page de
  configuration. Un seul bandeau, sobre, accessible (contraste AA, clavier, lecteur d'écran). Il n'est pas
  fermable : il disparaît dès que le module payant est présent.
- Groupe **Paramètres communs** : la **clé API Claude** (chiffrée), lue par les modules qui en ont besoin via
  `Maxcode\Core\Model\Settings`. Core la stocke seulement : il n'appelle aucun service.
- **Bandeau de l'éditeur** en tête de la section Core : présente eBusiness360, explique que Maxcode est le nom de
  développeur et que les modules sont en vente sur eBusiness360.fr. Trois boutons : la page des modules, « Visiter
  le site » et « Suivre l'actu tech Magento 2 » (adresses dans l'objet `publisher` du catalogue).
- **Versions et mises à jour** : le catalogue embarque la dernière version connue de chaque module
  (`latest_version`). La liste affiche la version installée et la dernière, met en surbrillance bleue (bleu
  eBusiness360) les modules à mettre à jour, et l'onglet **Maxcode** du menu de configuration affiche leur nombre
  (comme le compteur Swissup). Sans vérification, les dernières versions sont celles connues à la publication de
  Core.
- **Bouton « Vérifier les mises à jour »** dans la liste des modules : requête POST lancée seulement par
  l'administrateur, qui lit les dernières versions stables des modules GRATUITS sur repo.packagist.org (hôte figé,
  rien sur le site n'est envoyé, modules payants jamais interrogés). Résultat mémorisé dans la configuration
  (`maxcode_core/updates/*`), avec la date de la dernière vérification ; la version la plus récente entre le
  catalogue et la vérification l'emporte. Seul code réseau du module : `Model/Update/Fetcher`.
- Règle de la gamme : les nouveaux modules ne sont promus que sur la page de Core (promotion Search Insights
  déclarée par Core). Les autres modules ne déclarent que leur bloc « À propos ».
- Aucun réglage pour masquer ou désactiver les bandeaux, par choix.
- Ressources ACL `Maxcode_Core::config` et `Maxcode_Core::docs`.
- Traduction française embarquée.
- Tests unitaires (catalogue, versions, statuts, promotions, introductions, documentation, ViewModels).
- Licence : CLUF Maxcode des modules gratuits (fichier `LICENSE`).
- Documentation : `README.md` (anglais) et `README.fr.md`.

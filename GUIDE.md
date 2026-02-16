# Guide complet - Site vitrine Boulangerie Dupont

---

## 1. INSTALLATION WORDPRESS EN LOCAL

### Methode A : LocalWP (Recommande pour debutants)

1. Telecharger LocalWP sur localwp.com (bouton "Download")
2. Installer le logiciel (suivant > suivant > terminer)
3. Ouvrir LocalWP
4. Cliquer sur le bouton **"+ Create a new site"**
5. Choisir **"Create a new site"**, cliquer Next
6. Nom du site : **Boulangerie Dupont**, cliquer Next
7. Environnement : garder **"Preferred"**, cliquer Next
8. Username : **admin** / Password : **admin** / Email : votre email, cliquer **"Add Site"**
9. Attendre l'installation (1-2 min)
10. Le site est pret :
    - **Site** : cliquer "Open Site"
    - **Admin** : cliquer "WP Admin"
    - **Dossier theme** : cliquer "Go to site folder" > app > public > wp-content > themes

**Installer le theme :**
- Copier le dossier `boulangerie-artisanale/` dans `wp-content/themes/`
- Dans l'admin WP : Apparence > Themes > Activer "Boulangerie Artisanale"

### Methode B : Docker

Prerequis : Docker Desktop installe.

```bash
# Dans le dossier du projet :
cd C:\Users\Mohammed\Desktop\projet-perso\site_vitrine_WP
docker compose up -d
```

- Site : http://localhost:8080
- Suivre l'assistant d'installation WordPress (langue FR, identifiants admin)
- Le theme est automatiquement monte dans wp-content/themes/

Pour arreter : `docker compose down`
Pour tout supprimer : `docker compose down -v`

### Checklist "Ca ne marche pas"

| Probleme | Solution |
|----------|----------|
| Port 8080 deja utilise | Changer le port dans docker-compose.yml (ex: "8081:80") |
| LocalWP ne demarre pas | Verifier que Hyper-V ou WSL2 est active (Windows) |
| Erreur connexion BDD | Verifier que MySQL/MariaDB est lance |
| Page blanche | Verifier que PHP 8.0+ est utilise |
| Theme non visible | Verifier que le dossier est bien dans wp-content/themes/ |

---

## 2. PLAN DE REALISATION EN 60-90 MIN

| Etape | Duree | Objectif |
|-------|-------|----------|
| 1. Installation locale | 10 min | WordPress fonctionnel en local |
| 2. Activer le theme | 2 min | Theme boulangerie-artisanale actif |
| 3. Reglages WordPress | 5 min | Titre, permaliens, langue, page accueil |
| 4. Creer les pages | 10 min | 5 pages + menu navigation |
| 5. Inserer le contenu | 20 min | Textes + patterns dans chaque page |
| 6. Ajouter les images | 10 min | Remplacer les placeholders par vos photos |
| 7. Installer les plugins | 10 min | SEO + formulaire + cache |
| 8. Configurer SEO | 10 min | Titres, meta, verifications |
| 9. Tests finaux | 5 min | Mobile, vitesse, liens |
| **Total** | **~80 min** | |

---

## 3. REGLAGES WORDPRESS APRES ACTIVATION DU THEME

Dans l'admin WordPress (wp-admin) :

### 3.1 Reglages generaux
- Reglages > General :
  - Titre du site : **Boulangerie Dupont**
  - Slogan : **Artisan boulanger a Paris depuis 1987**

### 3.2 Permaliens
- Reglages > Permaliens > cocher **"Nom de l'article"** > Enregistrer

### 3.3 Page d'accueil statique
- Reglages > Lecture :
  - Cocher **"Une page statique"**
  - Page d'accueil : **Accueil**
  - Page des articles : (laisser vide ou creer "Blog" si besoin)

### 3.4 Creer les 5 pages
Aller dans Pages > Ajouter :

1. **Accueil** (laisser le contenu vide - le template front-page.html gere tout)
2. **Nos Produits** - inserer le pattern "Catalogue Produits Complet"
3. **A propos** - coller le contenu ci-dessous (section 4)
4. **Galerie** - inserer le pattern "Galerie Photos"
5. **Contact** - inserer le pattern "Section Contact"

Creer aussi : **Mentions legales** (contenu en section 4)

### 3.5 Creer le menu de navigation
- Apparence > Editeur > cliquer sur le bloc Navigation dans le header
- Ajouter les liens vers : Accueil, Nos Produits, A propos, Galerie, Contact

---

## 4. CONTENU PRET A COLLER

### 4.1 Page "A propos"

```
Titre : A propos - Boulangerie Dupont

Contenu :

Notre Histoire

La Boulangerie Dupont est une histoire de famille qui a commence en 1987, lorsque Jean Dupont a ouvert les portes de sa premiere boutique au 12 Rue Exemple, dans le coeur de Paris.

Forme aupres des Compagnons du Devoir, Jean a toujours eu a coeur de preserver les techniques traditionnelles de panification : petrissage lent, levain naturel, fermentation longue et cuisson au four a sole.

Nos Valeurs

Artisanat : Chaque produit est faconne a la main, sans raccourci industriel.

Qualite : Nous selectionnons rigoureusement nos farines francaises, nos beurres AOP et nos fruits de saison.

Proximite : Nous connaissons nos clients par leur prenom. La boulangerie est un lieu de vie du quartier.

Transmission : Aujourd'hui, c'est la deuxieme generation qui perpetue ce savoir-faire, avec la meme passion et la meme exigence.

Notre Equipe

Notre equipe de cinq boulangers et patissiers se leve chaque matin des 4h pour vous offrir des produits frais, prepares sur place, avec tout l'amour du metier.

Venez nous rencontrer au 12 Rue Exemple, 75000 Paris.
```

### 4.2 Page "Contact"

Utiliser le pattern "Section Contact" (deja integre).
Ajouter le formulaire Contact Form 7 (voir section plugins).

### 4.3 Les 12 produits (deja dans le pattern catalogue)

| Categorie | Produit | Description |
|-----------|---------|-------------|
| Pains | Baguette Tradition | Farine T65, levain naturel, croute doree |
| Pains | Pain de Campagne | Ble et seigle, longue fermentation |
| Pains | Pain Complet | Farine complete bio, riche en fibres |
| Pains | Fougasse aux Olives | Olives noires, herbes de Provence |
| Viennoiseries | Croissant Pur Beurre | Beurre AOP Charentes-Poitou |
| Viennoiseries | Pain au Chocolat | Chocolat noir 64%, pate feuilletee |
| Viennoiseries | Brioche Doree | Oeufs frais, beurre de baratte |
| Viennoiseries | Chausson aux Pommes | Compotee de pommes maison vanillee |
| Patisseries | Tarte au Citron Meringuee | Creme citron, meringue italienne |
| Patisseries | Eclair au Chocolat | Chocolat noir 70%, glacage brillant |
| Patisseries | Paris-Brest | Creme pralinee noisettes du Piemont |
| Patisseries | Flan Patissier | Creme vanillee, pate brisee maison |

### 4.4 Les 6 avis clients (3 dans le pattern, 3 supplementaires)

Les 3 premiers sont dans le pattern "avis". Voici 3 avis supplementaires a ajouter si souhaite :

```
"Un flan patissier comme chez grand-mere. Onctueux, pas trop sucre, un vrai regal.
J'en prends un chaque vendredi." -- Pierre R.

"Leurs pains speciaux du week-end sont toujours une surprise.
La fougasse aux olives est addictive !" -- Camille B.

"Service impeccable, produits au top. Le meilleur rapport qualite-prix
du quartier pour les viennoiseries." -- Antoine G.
```

### 4.5 Mentions legales (modele minimaliste)

```
Titre : Mentions legales

EDITEUR DU SITE
Boulangerie Dupont
12 Rue Exemple, 75000 Paris
Telephone : 01 02 03 04 05
SIRET : [votre numero SIRET]
Responsable de publication : [Prenom Nom]

HEBERGEUR
[Nom de l'hebergeur]
[Adresse de l'hebergeur]

PROPRIETE INTELLECTUELLE
L'ensemble du contenu de ce site (textes, images, logo) est la propriete
de Boulangerie Dupont. Toute reproduction est interdite sans autorisation prealable.

DONNEES PERSONNELLES
Ce site ne collecte pas de donnees personnelles en dehors du formulaire de contact.
Les informations transmises via le formulaire sont utilisees uniquement pour
repondre a votre demande et ne sont pas transmises a des tiers.
Conformement au RGPD, vous disposez d'un droit d'acces, de modification et de
suppression de vos donnees. Contact : [email]

COOKIES
Ce site utilise uniquement des cookies techniques necessaires a son fonctionnement.
Aucun cookie publicitaire ou de suivi n'est utilise.
```

---

## 5. PLUGINS RECOMMANDES (max 4)

### 5.1 Rank Math SEO (gratuit)

**Pourquoi :** SEO local, sitemaps, meta descriptions, Open Graph automatique.

**Installation :**
1. Extensions > Ajouter > chercher "Rank Math SEO"
2. Installer > Activer
3. Suivre l'assistant de configuration :
   - Type de site : Entreprise locale
   - Nom : Boulangerie Dupont
   - Logo : uploader votre logo
   - Activer Sitemap, SEO optimise
4. Reglages essentiels (Rank Math > General Settings) :
   - Titres & Meta > Page d'accueil :
     - Titre : `Boulangerie Dupont | Pain artisanal a Paris`
     - Description : `Boulangerie artisanale a Paris depuis 1987. Pains au levain, viennoiseries, patisseries preparees chaque matin.`

### 5.2 Contact Form 7 (gratuit)

**Pourquoi :** Formulaire de contact simple et leger.

**Installation :**
1. Extensions > Ajouter > chercher "Contact Form 7"
2. Installer > Activer
3. Contact > Formulaires de contact > Formulaire par defaut
4. Modifier l'email destinataire (onglet "E-mail")
5. Copier le shortcode : `[contact-form-7 id="..." title="Formulaire de contact"]`
6. Coller le shortcode dans votre page Contact, sous le pattern "Section Contact"

**Formulaire recommande** (a coller dans l'editeur CF7) :
```
<label>Votre nom (obligatoire)
[text* your-name]</label>

<label>Votre email (obligatoire)
[email* your-email]</label>

<label>Telephone
[tel your-tel]</label>

<label>Votre message
[textarea your-message]</label>

[submit "Envoyer"]
```

### 5.3 WP Super Cache (gratuit)

**Pourquoi :** Accelere le site en creant des pages HTML statiques.

**Installation :**
1. Extensions > Ajouter > chercher "WP Super Cache"
2. Installer > Activer
3. Reglages > WP Super Cache :
   - Cocher "Mise en cache activee"
   - Enregistrer

Note : Si votre hebergeur propose du cache integre (OVH Performance, o2switch LiteSpeed),
vous n'avez pas besoin de ce plugin.

### 5.4 Converter for Media (gratuit)

**Pourquoi :** Convertit automatiquement vos images en WebP (40-60% plus legeres).

**Installation :**
1. Extensions > Ajouter > chercher "Converter for Media"
2. Installer > Activer
3. Reglages > Converter for Media :
   - Format de sortie : WebP
   - Cliquer "Demarrer la conversion" pour les images existantes
   - Les futures images seront converties automatiquement

---

## 6. GOOGLE MAPS - COMMENT OBTENIR VOTRE IFRAME

Methode sans API key (iframe gratuit) :

1. Aller sur Google Maps (maps.google.com)
2. Rechercher votre adresse exacte
3. Cliquer sur "Partager"
4. Cliquer sur l'onglet "Integrer une carte"
5. Copier le code HTML (l'iframe)
6. Dans WordPress, ouvrir la page Contact
7. Dans le pattern "Section Contact", cliquer sur le bloc HTML (la carte)
8. Remplacer l'iframe existant par le votre
9. Mettre a jour la page

---

## 7. SEO LOCAL - CHECKLIST COMPLETE

### 7.1 Structure des titres par page

| Page | H1 | H2 |
|------|----|----|
| Accueil | Boulangerie Dupont | Nos Specialites / Notre histoire / Ce que disent nos clients / Venez nous rendre visite |
| Nos Produits | Nos Produits | Nos Pains / Viennoiseries / Patisseries |
| A propos | A propos | Notre Histoire / Nos Valeurs / Notre Equipe |
| Galerie | Galerie | (sous-titres optionnels par categorie) |
| Contact | Contact | Coordonnees / Nous trouver |

### 7.2 Titres et meta descriptions

| Page | Title (balise title) | Meta description |
|------|---------------------|-----------------|
| Accueil | Boulangerie Dupont - Pain artisanal a Paris depuis 1987 | Boulangerie artisanale a Paris. Pains au levain, viennoiseries, patisseries fraiches chaque matin. 12 Rue Exemple, 75000 Paris. |
| Nos Produits | Nos produits - Boulangerie Dupont Paris | Decouvrez nos pains tradition, croissants pur beurre, eclairs et patisseries. Produits frais et artisanaux au coeur de Paris. |
| A propos | Notre histoire - Boulangerie Dupont Paris | Depuis 1987, la famille Dupont perpetue la tradition boulangere a Paris. Decouvrez notre savoir-faire artisanal. |
| Galerie | Galerie photos - Boulangerie Dupont Paris | Decouvrez en images notre boutique, notre atelier et nos creations. Boulangerie artisanale a Paris. |
| Contact | Contact - Boulangerie Dupont Paris | Contactez la Boulangerie Dupont au 01 02 03 04 05. 12 Rue Exemple, 75000 Paris. Lun-Ven 7h-19h, Sam 7h-13h. |

Configurer dans Rank Math : editer chaque page > panneau Rank Math a droite.

### 7.3 Donnees structurees (JSON-LD)

Deja integrees automatiquement dans `functions.php` (schema Bakery).
Elles s'affichent sur la page d'accueil dans le `<head>`.

Pour verifier : Google Rich Results Test (search.google.com/test/rich-results)

### 7.4 Checklist Google Business Profile

- [ ] Creer ou revendiquer la fiche sur Google Business Profile
- [ ] Renseigner le nom exact : Boulangerie Dupont
- [ ] Categorie principale : Boulangerie
- [ ] Adresse complete : 12 Rue Exemple, 75000 Paris
- [ ] Telephone : 01 02 03 04 05
- [ ] Horaires : Lun-Ven 7h-19h, Sam 7h-13h, Dim ferme
- [ ] Ajouter le lien du site web
- [ ] Ajouter 5-10 photos (facade, interieur, produits)
- [ ] Ecrire une description (750 caracteres max) :
  "Boulangerie artisanale a Paris depuis 1987. La famille Dupont vous propose chaque jour des pains au levain, viennoiseries pur beurre et patisseries fraiches, prepares sur place avec des ingredients selectionnes."
- [ ] Ajouter des produits dans la fiche
- [ ] Demander des avis a vos clients fideles
- [ ] Publier des posts regulierement (nouveautes, horaires speciaux)

---

## 8. DEPLOIEMENT CHEZ UN HEBERGEUR

### Methode generale (OVH, Hostinger, o2switch)

1. **Acheter un domaine** (ex: boulangerie-dupont.fr) chez l'hebergeur
2. **Commander l'hebergement** web (offre basique PHP + MySQL suffit)
3. **Installer WordPress** via l'outil auto-install de l'hebergeur (Softaculous, LWS, module 1 clic)
4. **Acceder a l'admin** WP de votre site en ligne
5. **Uploader le theme** :
   - Apparence > Themes > Ajouter > Telecharger un theme
   - Selectionner le fichier ZIP du dossier `boulangerie-artisanale` (zipper le dossier avant)
   - Activer le theme
6. **Recreer les pages** et le contenu (copier-coller depuis le local)
7. **Installer les plugins** (memes que en local)
8. **Configurer SSL** : dans le panel hebergeur, activer Let's Encrypt (HTTPS gratuit)
9. **Configurer les permaliens** : Reglages > Permaliens > Nom de l'article

### Alternative : migrer avec un plugin

1. Installer "All-in-One WP Migration" en local ET en production
2. En local : exporter le site (fichier .wpress)
3. En production : importer le fichier
4. Mettre a jour les URLs si necessaire

### 5 erreurs frequentes et solutions

| Erreur | Cause | Solution |
|--------|-------|----------|
| Page blanche apres activation du theme | PHP trop ancien | Verifier que PHP 8.0+ est active dans le panel hebergeur |
| Erreur 404 sur les pages | Permaliens non configures | Reglages > Permaliens > re-enregistrer |
| Images non affichees | Mauvais chemins apres migration | Extensions > All-in-One WP Migration > importer a nouveau |
| Site non securise (pas de cadenas) | SSL non active | Activer Let's Encrypt dans le panel, puis Reglages > General > changer http en https |
| Erreur "Connexion a la base de donnees impossible" | Identifiants BDD incorrects | Verifier wp-config.php (DB_NAME, DB_USER, DB_PASSWORD, DB_HOST) |

---

## 9. RECOMMANDATIONS IMAGES

### Formats et tailles

| Usage | Taille recommandee | Format |
|-------|-------------------|--------|
| Hero / fond plein ecran | 1920 x 1080 px | WebP ou JPG (qualite 80%) |
| Photos produits | 800 x 600 px | WebP ou JPG |
| Galerie | 800 x 600 px | WebP ou JPG |
| Logo | 200 x 200 px ou SVG | PNG (transparent) ou SVG |
| Favicon | 512 x 512 px | PNG |

### Ou placer les images

- **Hero** : Editeur WP > page Accueil > cliquer sur le bloc Cover (hero) > Remplacer > telecharger votre photo
- **Produits** : Editeur WP > chaque card produit > ajouter un bloc Image au-dessus du titre
- **Galerie** : Editeur WP > page Galerie > cliquer sur chaque image placeholder > Remplacer
- **Logo** : Apparence > Editeur > En-tete > ajouter un bloc Image ou Site Logo avant le titre
- **Favicon** : Apparence > Personnaliser > Identite du site > Icone du site

### Conseils performance

- Compresser les images AVANT upload (utiliser squoosh.app)
- Le plugin "Converter for Media" convertira automatiquement en WebP
- Eviter les images de plus de 300 Ko
- Toujours renseigner le texte alternatif (alt) pour le SEO

---

## 10. ARBORESCENCE DU THEME

```
boulangerie-artisanale/
  style.css                          # En-tete du theme + CSS custom
  theme.json                         # Configuration couleurs, typo, espacement
  functions.php                      # Fonts, patterns, Schema JSON-LD
  templates/
    index.html                       # Template par defaut (archives)
    front-page.html                  # Page d'accueil (assemble les patterns)
    page.html                        # Template page standard
    404.html                         # Page erreur 404
  parts/
    header.html                      # En-tete : logo + nav + bouton Appeler
    footer.html                      # Pied de page : adresse, horaires, reseaux
  patterns/
    hero.php                         # Section hero plein ecran
    produits-apercu.php              # 3 produits vedettes (accueil)
    a-propos-accueil.php             # Section a propos (accueil)
    avis.php                         # 3 temoignages clients
    horaires-cta.php                 # Horaires + boutons CTA
    carte-contact.php                # Coordonnees + carte Google Maps
    catalogue-produits.php           # Catalogue complet 12 produits
    galerie.php                      # Galerie photos avec placeholders
```

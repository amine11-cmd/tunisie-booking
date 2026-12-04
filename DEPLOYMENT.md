# Deploiement sur Vercel

L'application utilise PHP 8.4 avec FrankenPHP dans un conteneur Docker. Vercel
detecte `Dockerfile.vercel` et utilise le preset Container.

## Base de donnees

Les reservations ont besoin d'une base MySQL hebergee, accessible depuis Vercel.
Avant le deploiement:

1. Cree une base MySQL chez un fournisseur externe.
2. Execute `schema.sql` sur cette base.
3. Dans les parametres Vercel du projet, ajoute ces variables d'environnement
   pour Production (et Preview si necessaire):

   - `DB_HOST`
   - `DB_PORT` (optionnel; MySQL utilise 3306 par defaut)
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`

Ne mets jamais les identifiants de la base dans Git. Les valeurs locales par
defaut de `config.php` servent uniquement au developpement local.

## Deploiement

Le projet Vercel doit etre relie au depot GitHub `amine11-cmd/tunisie-booking`.
Un push sur `main` declenche le deploiement de Production. Si le projet Vercel
est deja configure avec un autre preset, selectionne **Container** dans les
parametres Build and Deployment, puis redeploie.

Le conteneur ne contient que les fichiers PHP necessaires; `schema.sql` n'est
pas servi par le site.

# Nuit de l'info

## Guides d'utilisation

### Guide de déploiement de la base de données

Le schéma de la base est défini dans `db/modelisation/CREATE_TABLE.sql`. Il n'y a plus de jeu de données CSV, d'`INSERT INTO` ni de procédures stockées à charger : le déploiement consiste uniquement à créer ou mettre à jour les tables.

Les scripts utilisent :

- base : `team5_db1`
- utilisateur : `team5sql`
- mot de passe : `2BpBqbMc`

#### Envoi sur la base de données du serveur distant

```shell
./tasks/production/deploy_db
```

#### Envoi sur la base de données du serveur local

```shell
./tasks/local/deploy_db
```

Le script peut être relancé : `CREATE_TABLE.sql` remplace les tables existantes. Les tables qui ne font plus partie du schéma ne sont pas supprimées automatiquement ; pour repartir d'une base propre, supprimez la base (ou le volume Docker) avant de relancer le déploiement.

### Déploiement du code sur le serveur distant

Pour avoir le site disponible sur le serveur obiwan, on copie tout le code dans `ci/` et on le met dans `public_html/V1.0/ci` sur le serveur. Le script de déploiement s'occupe aussi de créer le dossier `writable`, le fichier `.env` et le lien `prod` :

```shell
./tasks/production/deploy_codebase
```

Le `.env` distant est configuré en environnement `development` avec `app.baseURL` et `database.default.hostname = localhost`.

### Guide d'utilisation avec l'image docker pour faire tourner le serveur en local

#### Dépendances

il faut d'abord commencer par installer `podman` (et `docker` si ce n'est pas déjà fait)

```bash
sudo dnf install podman podman-compose
```

#### Exécution

Pour lancer l'image, un script `tasks/local/run` est mis à disposition pour lancer (et installer si ce n'est pas déjà fait) l'image docker. Cette étape peut prendre quelques minutes lors de la première exécution.

```bash
./tasks/local/run
```

Si tout s'est bien passé, vous pouvez aller visiter la page web à l'URL `http://127.0.0.1:8080/` ou `localhost`.

De même, pour fermer l'image, vous pouvez exécuter :

```bash
./tasks/local/stop
```

#### Mise en place de la base de données

La base locale est créée automatiquement par le conteneur MariaDB avec la base `team5_db1` et l'utilisateur `team5sql`. Pour créer ou mettre à jour les tables, lancez simplement :

```bash
./tasks/local/deploy_db
```

> Si un ancien volume `db_data` existe déjà, MariaDB ne recrée pas automatiquement la nouvelle base. Vous pouvez soit recréer le volume avec `podman-compose down -v` (attention : cela supprime les données locales), soit créer manuellement la base `team5_db1` et l'utilisateur `team5sql`.

#### Interagir avec la base de données en local

Si vous voulez faire des requêtes particulières sur la base de données locale, vous pouvez faire `tasks/local/connect_db`, et cela va vous ouvrir un contexte mariadb avec la possibilité de faire des requêtes :

```shell
./tasks/local/connect_db
```

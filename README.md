# Nuit de l'info

## Guides d'utilisation

### Guide de déploiement de la base de données

Pour faciliter l'automatisation, le jeu de données est stocké sous forme de tableaux CSV sur le dépôt. Des scripts permettent ensuite de générer tous les code SQL pour créer et remplir les tables à partir de ces informations. Le déploiement se fait donc en **2 étapes** :

1. Création du fichier `BDD.txt` dans db/.temp qui contient tout le code SQL à exécuter.
2. Exécution du code SQL.

Pour ces deux étapes, il existe à chaque fois deux possibilités :

1. 1. Utiliser des `DROP`, puis des `INSERT`, le script pour ça est :

      ```shell
      ./db/tasks/drop_and_insert
      ```

   2. Utiliser des `INSERT OR IGNORE` pour éviter d'avoir à tout recommencer :

      ```shell
      ./db/tasks/insert_or_ignore
      ```

2. 1. Envoi sur la base de donnée du serveur distant, on fait alors :

      ```shell
      ./tasks/production/deploy_db
      ```

   2. Envoie sur le serveur local :

      ```shell
      ./tasks/local/deploy_db
      ```

### Déploiement du code sur le serveur distant

Pour avoir le site disponible sur le serveur obiwan, on copie tout le code dans `ci/` et on le met dans `public_html/V1/ci` sur le serveur (il y a aussi quelques spécificités sur le `.env` et les dossiers `writable`). Pour ce faire on n'a qu'à exécuter le script de déploiement du code :

```shell
./tasks/production/deploy_codebase
```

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

Si vous laissez les choses telles quelles, la base de donnée sera vide. Si vous voulez la remplir avec le jeu de donnée, il faut **d'abord lancer l'image** avec `tasks/local/run` et ensuite lancer le script `db/tasks/drop_and_insert`, puis `tasks/local/deploy_db` (voir [Guide de déploiement de la base de données](#guide-de-déploiement-de-la-base-de-données)) :

```bash
./tasks/local/deploy_db
```

#### Interagir avec la base de donnée en local

Si vous voulez faire des requêtes particulières sur la base de données locale, vous pouvez faire `tasks/local/connect_db`, et cela va vous ouvrir un contexte mariadb avec la possibilité de faire des requêtes :

```shell
./tasks/local/connect_db
```


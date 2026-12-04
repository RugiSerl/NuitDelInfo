# Cahier des charges — Musée Qriosity

**Projet :** musée virtuel interactif — Nuit de l'info
**Équipe :** 404 brain not found (leader : Raphaël Glet)
**Période couverte :** 2006 – 2046
**Stack :** PHP / CodeIgniter 4, MariaDB, Docker / Podman

---

## 1. Fonctionnement

Le site consiste en un musée virtuel que l'utilisateur peut visiter. Ce musée a pour objectif d'être interactif et propose des challenges (QCM) aux utilisateurs. Le thème du musée est un musée qui contient à la fois des éléments du passé et du futur (exactement entre 2006 et 2046).

### 1.1 Parcours principal

Le parcours officiel est le suivant :

```text
Entrée 3D  →  Gardien (énigme d'accès)  →  Connexion / Création de compte
           →  Hall d'entrée  →  Toilettes et/ou Salles 1 à 8  →  Hall
```

- L'entrée et le gardien sont accessibles sans compte.
- Le compte (ou la connexion) est obligatoire **après** la résolution de l'énigme du gardien.
- Une fois connecté, le visiteur reprend sa progression à la dernière salle atteinte.
- La visite suit un ordre imposé : le bouton « retour » d'une salle renvoie vers le gardien, qui rappelle qu'il faut suivre le sens de la visite.
- Après la dernière salle, le visiteur revient au hall avec son score enregistré.

### 1.2 Cyber Escape (bonus séparé)

Le **Cyber Escape : Protocole Qriosity** est un mini-jeu de cybersécurité **distinct de l'énigme du gardien**. Il reste accessible via la route `/escape` (et un lien depuis le hall) mais ne conditionne pas l'accès au musée et n'impacte pas le score du parcours principal.

- Le gardien possède sa propre énigme, indépendante du Cyber Escape.
- Le Cyber Escape conserve ses **4 étapes** ; la vue de l'étape 4 reste à créer.
- Les solutions sont validées côté serveur et ne sont jamais exposées dans le JavaScript.

---

## 2. Décisions de cadrage

| Sujet | Décision retenue |
| --- | --- |
| Rôle du Cyber Escape | Bonus séparé ; le gardien a sa propre énigme |
| Moment de la connexion | Après le gardien : Entrée → Gardien → Connexion/Création → Hall |
| Salles par défaut | Les **8 salles thématiques** listées, dans l'ordre du cahier des charges |
| Format des QCM | **4 choix**, 1 bonne réponse, **10 points** par bonne réponse |
| Points bonus | Bonus cachés de **+5 à +20**, non annoncés dans l'interface |
| Progression | Sauvegarde de la **dernière salle atteinte**, reprise automatique à la connexion |
| Salles des visiteurs | Création + **publication immédiate**, modération a posteriori |
| Hall d'entrée | Top visites, top scores, statistiques globales, plan du musée |
| Priorités de démo | Parcours salles + QCM, comptes + progression, hall + classements, toilettes |

> Le gardien fait partie du parcours principal et reste requis, même s'il n'apparaît pas comme priorité distincte : son énigme peut rester simple. Les salles créées par les visiteurs et la finalisation du Cyber Escape sont des priorités secondaires.

---

## 3. Base de données

La base de données est présente dans `db/modelisation/CREATE_TABLE.sql`.

La base de données contient :

- Une table pour les visiteurs (à la 2e page, les utilisateurs doivent se connecter ou créer un compte). Tous les visiteurs correspondent à des comptes de l'application. Un visiteur a une date d'inscription, son niveau d'avancement qui correspond à sa progression dans le musée et qui peut être restaurée, son nombre de visites (il y aura un classement des visiteurs), son mail, son mot de passe encodé en SHA-512 et son identifiant.
- Une table des scores : un visiteur peut faire plusieurs scores, chacun ayant une date de réalisation, un identifiant, une valeur en points et l'id du visiteur. Le score est obtenu avec des QCM présents dans chaque salle. Il y aura un tableau des scores avec tous les meilleurs scores des utilisateurs.
- Une table des salles. Les salles du musée sont soit celles par défaut, soit celles créées par les visiteurs. Les visiteurs peuvent créer et ajouter des éléments dans leur salle et la publier sur le site. Les visiteurs peuvent également liker les salles des autres (voir table `t_like_lik`).
- Une table des questions : chaque question est présente dans une salle (une salle peut avoir plusieurs questions dans la thématique de cette dernière).
- Une table des éléments qui contient les éléments présents dans la salle (une salle a plusieurs éléments, un élément est dans une seule salle).
- Une table de like qui permet d'enregistrer si un utilisateur a liké une salle, en regardant si une ligne qui contient les deux existe dans la table.

### 3.1 Schéma cible

Les colonnes marquées **(nouveau)** sont à ajouter au schéma actuel.

#### `t_visiteur_vis`

| Colonne | Type | Contrainte |
| --- | --- | --- |
| `vis_id` | INTEGER UNSIGNED | PK, AUTO_INCREMENT |
| `vis_pseudo` | VARCHAR(64) | NOT NULL, UNIQUE **(nouveau)** — nom affiché |
| `vis_avancement` | INTEGER | NOT NULL, DEFAULT 0 — 0 = pas commencé, 1..8 = salle en cours, 9 = visite terminée |
| `vis_nb_visites` | INTEGER | NOT NULL, DEFAULT 0 |
| `vis_date` | DATETIME | NOT NULL — date d'inscription |
| `vis_mail` | VARCHAR(128) | NOT NULL, UNIQUE |
| `vis_mdp` | CHAR(128) | NOT NULL — SHA-512 en hexadécimal |

#### `t_score_scr`

| Colonne | Type | Contrainte |
| --- | --- | --- |
| `scr_id` | INTEGER UNSIGNED | PK, AUTO_INCREMENT |
| `scr_points` | INTEGER | NOT NULL, DEFAULT 0 **(nouveau)** |
| `scr_date` | DATETIME | NOT NULL — date de la partie |
| `scr_termine` | TINYINT(1) | NOT NULL, DEFAULT 0 **(nouveau)** — 0 = en cours, 1 = terminée |
| `vis_id` | INTEGER UNSIGNED | FK → `t_visiteur_vis.vis_id` |

#### `t_salle_sal`

| Colonne | Type | Contrainte |
| --- | --- | --- |
| `sal_id` | INTEGER UNSIGNED | PK, AUTO_INCREMENT |
| `sal_nom` | VARCHAR(128) | NOT NULL |
| `sal_theme` | VARCHAR(255) | NOT NULL **(nouveau)** |
| `sal_description` | TEXT | NULL **(nouveau)** |
| `sal_ordre` | INTEGER | NULL — 1..8 pour les salles par défaut, NULL pour les salles de visiteurs **(nouveau)** |
| `sal_publie` | TINYINT(1) | NOT NULL, DEFAULT 1 **(nouveau)** |
| `vis_id` | INTEGER UNSIGNED | NULL — NULL = salle par défaut, sinon créateur |

#### `t_question_qst`

| Colonne | Type | Contrainte |
| --- | --- | --- |
| `qst_id` | INTEGER UNSIGNED | PK, AUTO_INCREMENT |
| `qst_texte` | TEXT | NOT NULL |
| `qst_reponse` | TINYINT | NOT NULL — index (1 à 4) de la bonne réponse |
| `qst_points` | INTEGER | NOT NULL, DEFAULT 10 **(nouveau)** |
| `sal_id` | INTEGER UNSIGNED | FK → `t_salle_sal.sal_id` |

#### `t_choix_cho` **(nouvelle table)**

| Colonne | Type | Contrainte |
| --- | --- | --- |
| `cho_id` | INTEGER UNSIGNED | PK, AUTO_INCREMENT |
| `cho_index` | TINYINT | NOT NULL — 1 à 4 |
| `cho_texte` | VARCHAR(255) | NOT NULL |
| `qst_id` | INTEGER UNSIGNED | FK → `t_question_qst.qst_id` |

Contrainte : `UNIQUE(qst_id, cho_index)`.

#### `t_element_ele`

| Colonne | Type | Contrainte |
| --- | --- | --- |
| `ele_id` | INTEGER UNSIGNED | PK, AUTO_INCREMENT |
| `ele_image` | VARCHAR(255) | NOT NULL |
| `ele_titre` | VARCHAR(128) | NOT NULL |
| `ele_description` | TEXT | NOT NULL |
| `ele_points_bonus` | INTEGER | NULL — NULL = pas de bonus, sinon 5 à 20 **(nouveau)** |
| `sal_id` | INTEGER UNSIGNED | NOT NULL, FK → `t_salle_sal.sal_id` |

#### `t_bonus_bon` **(nouvelle table)**

| Colonne | Type | Contrainte |
| --- | --- | --- |
| `vis_id` | INTEGER UNSIGNED | FK → `t_visiteur_vis.vis_id` |
| `ele_id` | INTEGER UNSIGNED | FK → `t_element_ele.ele_id` |
| `bon_date` | DATETIME | NOT NULL |

Contrainte : `PRIMARY KEY(vis_id, ele_id)` — un bonus ne peut être réclamé qu'une fois par visiteur.

#### `t_like_lik`

| Colonne | Type | Contrainte |
| --- | --- | --- |
| `vis_id` | INTEGER UNSIGNED | FK → `t_visiteur_vis.vis_id` |
| `sal_id` | INTEGER UNSIGNED | FK → `t_salle_sal.sal_id` |

Contrainte : `PRIMARY KEY(vis_id, sal_id)`.

### 3.2 Règles de données

- Les mots de passe sont stockés en **SHA-512 hexadécimal** (`CHAR(128)`), jamais en clair.
- Les salles par défaut ont `vis_id = NULL`, `sal_ordre` de 1 à 8 et `sal_publie = 1`.
- Les salles de visiteurs ont `vis_id` renseigné, `sal_ordre = NULL` et `sal_publie = 1` dès la publication.
- Les suppressions de salles ou de comptes doivent supprimer en cascade les données filles (questions, choix, éléments, scores, likes, bonus) ou être refusées proprement.
- Les 8 salles par défaut et leur contenu (éléments, questions, choix) sont fournis sous forme de données initiales (SQL ou *seeder* CodeIgniter).

---

## 4. Code et architecture

Le projet doit suivre le modèle **MVC** (Model View Controller). Toutes les requêtes doivent être faites dans `Db_model.php`, la logique métier est gérée dans les controllers et l'affichage est géré dans les views. Il faut architecturer le code de manière à factoriser les éléments redondants pour garder la même logique au sein de l'application, et garder le code intelligible afin d'être modifié par un humain.

### 4.1 Règles d'architecture

- `Db_model.php` est réécrit pour le schéma du musée (`t_visiteur_vis`, `t_salle_sal`, etc.) ; les fonctions héritées d'un autre projet (actualités, tickets, œuvres d'art) sont supprimées.
- Les controllers valident les entrées, gèrent la session et renvoient les vues ou des réponses JSON.
- Les views ne contiennent pas de requêtes SQL ni de logique métier.
- Les vues communes (en-tête, pied de page, navigation) sont factorisées dans `app/Views/templates/`.
- Les réponses AJAX du Cyber Escape restent au format JSON ; le reste du site privilégie des redirections serveur classiques.
- Les liens sont générés avec `site_url()` / `base_url()` pour rester compatibles avec le sous-répertoire de production.

### 4.2 Routes principales

| Page | Méthode | Route |
| --- | --- | --- |
| Entrée 3D | GET | `/` |
| Gardien | GET | `/gardien` |
| Vérification du gardien | POST | `/gardien/verifier` |
| Connexion | GET / POST | `/connexion` |
| Inscription | GET / POST | `/inscription` |
| Déconnexion | GET | `/deconnexion` |
| Hall | GET | `/hall` |
| Toilettes | GET | `/toilettes` |
| Salle | GET | `/salle/{id}` |
| Réponse QCM | POST | `/salle/{id}/repondre` |
| Bonus caché | POST | `/salle/{id}/bonus` |
| Like / unlike | POST | `/salle/{id}/like` |
| Cyber Escape — étape 1 | GET | `/escape` |
| Cyber Escape — étapes 2 à 4 | GET | `/escape/etape2` … `/escape/etape4` |
| Vérifications Cyber Escape | POST | `/escape/verifier` … `/escape/verifier4` |

> En production, le serveur ne réécrit pas les URLs : les routes passent par `index.php` (ex. `/~team5/index.php/hall`). Les liens doivent donc être générés par CodeIgniter, pas écrits en dur.

### 4.3 Sécurité

- Protection CSRF sur tous les formulaires.
- Requêtes SQL préparées avec des paramètres liés.
- Validation et échappement systématiques des données affichées.
- Vérification de l'identité et des droits côté serveur (un visiteur ne modifie que ses propres salles).
- Aucune solution d'énigme ni aucun mot de passe en clair dans le JavaScript.
- Régénération de la session à la connexion.

---

## 5. Pages et navigation

### 5.1 Entrée du musée

C'est l'accueil. Il est représenté par une porte en 3D qui s'ouvre quand on clique (l'implémentation est déjà faite).

- **Lien :** gardien.
- **À corriger :** à l'ouverture de la porte, la redirection doit pointer vers `/gardien` et non vers `index.html`.

### 5.2 Gardien

Le visiteur est face au gardien du musée, qui lui pose une énigme pour lui permettre d'entrer.

- **Énigme :** propre au gardien, distincte du Cyber Escape. Proposition : demander l'année d'ouverture du musée (**2046**), rappelée par la porte d'entrée. La réponse est validée côté serveur.
- **Après réussite :** redirection vers la page de connexion / création de compte.
- **Liens :** page de connexion (pour un visiteur déjà inscrit), revenir à l'entrée.
- **Retour depuis une salle :** le gardien affiche un message rappelant qu'il faut suivre le sens de la visite.

### 5.3 Connexion / création de compte

Le gardien demande son nom au visiteur sur le chemin pour entrer au musée. Le pseudo saisi sert de nom affiché dans les classements.

- **Connexion :** mail + mot de passe.
- **Inscription :** pseudo, mail, mot de passe et confirmation. Le pseudo et le mail sont uniques.
- **Après connexion :** reprise à la dernière salle atteinte si une visite est en cours, sinon hall d'entrée.
- **Lien :** hall d'entrée (après authentification).

### 5.4 Hall d'entrée

Le hall affiche les classements de nombre de visites, les meilleurs scores, les statistiques et le plan du musée.

- **Classement des visites :** top des visiteurs par nombre de visites.
- **Classement des scores :** meilleur score de chaque visiteur, du plus haut au plus bas.
- **Statistiques globales :** nombre de visiteurs inscrits, de salles publiées, de questions, de parties terminées et de likes.
- **Plan du musée :** représentation des salles dans l'ordre, avec la salle en cours mise en évidence ; les salles non débloquées ne sont pas cliquables.
- **Liens :** retour voir le gardien (qui demande si cela s'est bien passé), début / reprise de la visite (salle 1 ou salle en cours), toilettes, Cyber Escape (bonus), déconnexion.

### 5.5 Toilettes

La salle des toilettes est une page bonus humoristique, avec un humour volontairement bête.

- **Lien :** retour au hall d'entrée.
- Aucun impact sur le score ni sur la progression.

### 5.6 Salles du musée

Chaque salle a une thématique. Elle contient un ou plusieurs éléments (image, titre, description) et une ou plusieurs questions QCM.

- **Liens :** salle suivante, ou hall si c'est la dernière salle.
- **Bouton retour :** redirige vers le gardien, qui rappelle qu'il faut impérativement suivre le sens de la visite.
- **Accès direct :** une salle non débloquée renvoie vers le gardien ou la salle en cours ; l'ordre est vérifié côté serveur.
- **Fin de visite :** après la salle 8, retour au hall et enregistrement du score.

### 5.7 Cyber Escape (bonus)

Le mini-jeu de cybersécurité reste accessible via `/escape` et un lien depuis le hall.

- 4 étapes : stéganographie CSS, code Morse, analyse de journal, puis étape finale à compléter.
- Validation serveur, réponses JSON, protection CSRF.
- Aucun impact sur le parcours, la progression ou le classement du musée.

---

## 6. Thématiques des salles

Les **8 salles par défaut** sont créées dans cet ordre :

1. **Reconnexion au monde animal** — espèces en voie de disparition et animaux de compagnie robots.
2. **Modes passées** — DAB, six seven, hand spinner, hoverboard, quoicoubeh…
3. **Réseaux sociaux oubliés** — Dailymotion, Musically, Myspace…
4. **Évolution de l'OS Windows** — des versions passées aux imaginaires futuristes loufoques.
5. **Évolution de l'humour d'internet** — troll face, wojak, among us, brain rot, vers des contenus de plus en plus absurdes.
6. **Vers la diplomatie intelligente** — guerres, drones, futures guerres de robots.
7. **Style vestimentaire** — des modes démodées typiques de 2006 à 2026.
8. **Maladies et vaccins** — Covid, vaccins, technologie médicale, tests, confinement.

Chaque salle contient au moins une question QCM (objectif : 2 à 3) et plusieurs éléments visuels. Certaines salles contiennent des points bonus cachés.

---

## 7. Scores, progression et classements

### 7.1 QCM et score

- Chaque question propose **4 choix** et **une seule bonne réponse**.
- Une bonne réponse rapporte **10 points**.
- Une mauvaise réponse rapporte **0 point** et ne révèle pas la bonne réponse.
- Chaque question est répondue **une seule fois par visite**.
- Le score maximal n'est **jamais affiché** : l'interface montre seulement le score courant et la progression.
- Les points bonus cachés rapportent de **+5 à +20** points, une seule fois par visiteur, et ne sont pas annoncés.

### 7.2 Progression

- `vis_avancement` enregistre la **dernière salle atteinte** : 0 = pas commencé, 1 à 8 = salle en cours, 9 = visite terminée.
- À la connexion, le visiteur reprend à la salle `vis_avancement` si elle est en cours, sinon au hall.
- Une nouvelle visite (après une visite terminée ou pour recommencer) crée une nouvelle ligne de score et incrémente `vis_nb_visites`.
- Une visite en cours réutilise la ligne de score non terminée (`scr_termine = 0`).

### 7.3 Classements et statistiques

- **Top visites :** `vis_nb_visites` décroissant, puis pseudo.
- **Top scores :** meilleur score terminé de chaque visiteur, décroissant, puis date la plus ancienne en cas d'égalité.
- **Statistiques :** nombre de visiteurs, de salles publiées, de questions, de parties terminées et de likes.

---

## 8. Salles créées par les visiteurs

Un visiteur connecté peut créer sa propre salle et la publier immédiatement.

- **Création :** nom, thème et description.
- **Contenu :** ajout d'éléments (titre, image, description) et de questions QCM (4 choix, bonne réponse).
- **Publication :** la salle est visible dès sa publication (`sal_publie = 1`), sans validation préalable.
- **Modération :** a posteriori par l'équipe (désactivation ou suppression en cas de contenu inapproprié).
- **Likes :** un visiteur peut liker ou retirer son like sur une salle, une seule fois par salle ; le like de sa propre salle n'est pas autorisé.
- **Score :** les QCM des salles de visiteurs sont jouables pour le plaisir mais **ne rapportent pas de points** au classement principal, afin d'éviter les abus.
- **Droits :** un visiteur ne peut modifier que ses propres salles ; les salles par défaut ne sont pas modifiables par les visiteurs.

---

## 9. Priorités et périmètre

### Priorités pour la démo finale

1. **Parcours des salles + QCM** — visite des 8 salles, questions, score, bonus cachés.
2. **Comptes + progression** — inscription, connexion, reprise de la visite.
3. **Hall + classements** — top visites, top scores, statistiques, plan.
4. **Toilettes** — page bonus humoristique.

### Priorités secondaires

- **Salles créées par les visiteurs** — fonctionnalité spécifiée, à implémenter après le parcours principal.
- **Cyber Escape** — bonus déjà partiellement implémenté ; finaliser l'étape 4 si le temps le permet.

### Toujours requis

- **Gardien** — fait partie du parcours principal ; son énigme peut rester simple.
- **Déploiement** — le site doit rester accessible en production et le déploiement ne doit pas demander de mot de passe.

---

## 10. Contraintes techniques et déploiement

- **Framework :** CodeIgniter 4, PHP 8, MariaDB 10.11.
- **Local :** Docker / Podman via `tasks/local/run`, site sur `http://127.0.0.1:8080/`.
- **Production :** serveur `nuit-info-int.univ-brest.fr`, compte `team5`, code dans `public_html/V1.0/ci`, lien `public_html/prod`.
- **Base de production :** `team5_db1`, utilisateur `team5sql`.
- **URL de production :** `https://nuit-info-int.univ-brest.fr/~team5/` (accès via `index.php`).
- **Environnement distant :** `CI_ENVIRONMENT = development` pour faciliter le diagnostic.
- **Déploiement :** `./tasks/production/deploy_codebase` et `./tasks/production/deploy_db`, sans saisie interactive de mot de passe (authentification SSH par clé).
- **Base de données :** `db/modelisation/CREATE_TABLE.sql` est la référence ; il doit être mis à jour avec le schéma cible de la section 3.

---

## 11. Critères d'acceptation

- [ ] L'entrée 3D s'ouvre et redirige vers le gardien.
- [ ] Le gardien valide son énigme côté serveur et redirige vers la connexion.
- [ ] Un visiteur peut créer un compte, se connecter et se déconnecter.
- [ ] Le hall affiche les tops visites, les tops scores, les statistiques et le plan.
- [ ] Les 8 salles sont visitables dans l'ordre, avec éléments et QCM.
- [ ] Une bonne réponse rapporte 10 points ; une mauvaise réponse n'en rapporte pas.
- [ ] Les points bonus cachés sont réclamables une seule fois par visiteur.
- [ ] La progression est sauvegardée et restaurée à la reconnexion.
- [ ] Le bouton retour d'une salle renvoie vers le gardien avec le message de sens de visite.
- [ ] La page des toilettes est accessible et renvoie au hall.
- [ ] Un visiteur peut créer, publier et liker des salles.
- [ ] Le Cyber Escape reste accessible comme bonus séparé.
- [ ] Le déploiement en production fonctionne sans mot de passe SSH.
- [ ] Aucun secret ni solution d'énigme n'est exposé côté client.

---

## Annexe — Points d'attention sur l'existant

- `ci/app/Views/affichage_accueil.php` : porte 3D fonctionnelle, mais la redirection finale pointe encore vers `index.html`.
- `ci/app/Views/escape/` : étapes 1 à 3 implémentées ; l'étape 4 est déclarée dans les routes et liée depuis l'étape 3, mais sa vue manque.
- `ci/app/Views/affichage_gardient.php`, `affichage_hall.php`, `affichage_salle.php`, `affichage_noskip.php` : vues vides à développer.
- `ci/app/Models/Db_model.php` : contient encore les requêtes d'un autre projet ; à réécrire pour le schéma du musée.
- `db/modelisation/CREATE_TABLE.sql` : à compléter avec les colonnes et tables de la section 3.

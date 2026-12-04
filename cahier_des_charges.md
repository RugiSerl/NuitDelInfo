## Fonctionnement

Le site consiste en un musée virtuel que l'utilisateur peut visiter. Ce musée a pour objectif d'être interactif et propose des challenges (QCM) aux utilisateurs. Le thème du musée est un musée qui contient à la fois des éléments du passé et du futur (exactement entre 2006 et 2046)


## Base de données

La base de donnée est présente dans db/modelisation/CREATE_TABLE.sql.

La base de données contient :

- Une table pour les visiteurs (à la 2e page les utilisateurs doivent se connecter ou créer un compte) tous les visiteurs correspondent à des comptes de l'application. Il a une date d'inscription, son niveau d'avancement qui correspond à sa progression dans le musée qui peut être restaurée, son nombre de visites (il y aura un classement des visiteurs), son mail, son mdp encodé en SHA512, son identifiant.
- Une table des scores, un visiteur peut faire plusieurs scores, chacun ayant une date de réalisation, un identifiant, et l'id du visiteur. Le score est obtenu avec des QCM qui seront présents dans chaque salle. Il y aura un tableau des scores avec tous les meilleurs scores des utilisateurs.
- Une table des salles. Les salles du musée sont soit celles par défaut, soit celles crées par les visiteurs. Les visiteurs peuvent créer et ajouter des éléments dans leur salle et la publier sur le site. Les visiteurs peuvent également liker les salles des autres (voir table t_like_lik).
- Une table des questions, chaque question est présente dans une salle (une salle peut avoir plusieurs questions dans la thématique de cette dernière)
- Une table des éléments qui contient les éléments qui sont présents dans la salle (une salle a plusieurs éléments, un élément est dans une seule salle).
- Une table de like qui permet d'enregistré si un utilisateur a liké une salle, en regardant si une ligne qui contient les deux existe dans la table.

## Code

Le projet doit suivre le modèle MVC (model view controller). Toutes les requêtes doivent être faites dans Db_model.php, la logique métier est gérée dans les controllers et l'affichage est géré dans les views. Fait en sorte d'architecturer le code de manière à factoriser les éléments redondants pour garder la même logique au sein de l'application. Fais en sorte de garder le code intelligible afin d'être modifié par un humain.

## Pages du site

Les pages de site sont les suivantes :
- L'entrée du musée : c'est l'accueil, il est représenté par une porte en 3D qui s'ouvre quand on clique (l'implémentation est déjà faite)
    - Liens : gardien
- Une deuxième page où on est mis face au gardien du musée qui nous pose une énigme pour nous permettre de rentrer dans l'application.
    - Liens : page de connexion, revenir à l'entrée.
- Une page de connexion/création de compte : le gardien nous demande notre nom sur le chemin pour rentrer au musée.
    - Lien : Hall d'entrée
- Une page de Hall d'entrée dans laquelle sont affichés les classements de nombre de visites, de scores, et les statistiques. Il y a aussi un plan du musée.
    - Liens : Retour voir le gardien (qui demande si cela s'est bien passé), Début de la visite (salle 1), et les toilettes
- La salle des toilettes : essaye de faire un truc marrant avec un humour bête.
    - Liens : Retour au Hall d'entrée.
- Les salles du musée : elles ont chacune une thématique, elles ont toutes un lien pour aller vers la salle suivante, il existe aussi un bouton pour revenir en arrière, mais ce dernier doit rediriger vers le gardien qui nous dit qu'il faut impérativement suivre le sens de la visite. Chaque salle contient une ou plusieurs question QCM, à chaque bonne réponse, le score du visiteur augmente. Il n'est indiqué nulle part le score maximal, et il est encouragé de dissimuler des points pour encourager le visiteur à être curieux. Il sera récompensé de points supplémentaires et les premiers du classement seront ceux qui ont eu toutes les bonnes réponses et qui ont trouvé des points bonus dissimulés.
    - Liens : Salle suivante ou le hall si c'est la dernière.

## Thématiques des salles du site :

- Salle reconnexion au monde animal, avec des espèces en voie de disparition et des animaux de compagnie robots.
- modes passées : comme le dab, six seven, hand spinner, hoverboard, quoicoubeh
- Réseaux sociaux oubliés : comme dailymotion, musically, myspace, ...
- L'évolution de l'OS windows à travers les années (pour le futur imaginer des images futuristiques loufoques).
- Évolution de l'humour d'internet (troll face, wojak, among us, brain rot) -> vers des trucs de plus en plus absurdes.
- Vers la diplomatie intelligente (les guerres ayant lieu, les drones, les futures guerres de robots)
- le style vestimentaire (Passant des modes complètement démodées typiques des années entre 2006 et 2026).
- Divers maladies et vaccins : comme covid, vaccins, technologie médicale, test de covid, confinement.
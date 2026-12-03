# Documentation — Cyber Escape Challenge : Protocole Qriosity
**Défi :** Cyber Escape Challenge — AMAN Technologies (Hub SupNum)  
**Application principale :** Musée Qriosity — Les Réussites de l'Humanité (2006 – 2046)  
**Équipe :** 404 brain not found (Leader : Raphaël Glet)

---

## 1. Présentation du projet et lien avec l'application principale

Le mini-jeu **Cyber Escape : Protocole Qriosity** est directement intégré au sein de notre application web principale (*Musée Qriosity*) en tant qu'extension dédiée à la sécurité des archives temporelles (accessible via la route `/escape`).

### Scénario immersif
En explorant les archives du **Musée Qriosity** jusqu'en **2046**, le visiteur découvre qu'un virus amnésique s'est infiltré dans le coffre-fort numérique central pour effacer les plans des grandes innovations durables de l'humanité.  
Inspiré par l'expertise d'**AMAN Technologies** en matière de cybersécurité, de **Zero Trust** et de **DevSecOps**, le joueur incarne un analyste chargé de déjouer les failles de sécurité du système pour déverrouiller les anneaux de défense et restaurer la mémoire du futur.

---

## 2. Fonctionnement technique et Bonus 3D

* **Architecture MVC (CodeIgniter 4) :**
  * **Routes (`app/Config/Routes.php`) :** `GET /escape` pour l'affichage de l'interface et `POST /escape/verifier` pour la validation asynchrone.
  * **Contrôleur (`app/Controllers/Escape.php`) :** Centralise la logique de vérification côté serveur et renvoie des réponses structurées au format JSON.
  * **Vues (`app/Views/escape/`) :** Interfaces interactives embarquant la protection anti-CSRF (`csrf_field()`) et des requêtes `fetch` AJAX sans rechargement de page.
* **Sécurité par conception (*Security by Design*) :** Les solutions ne sont jamais exposées en clair dans le code JavaScript côté client ; toute tentative de déverrouillage est validée par le serveur PHP.
* **Bonus graphique 3D (Three.js / WebGL) :** Un anneau de sécurité 3D en rotation temps réel (`TorusGeometry` avec éclairage dynamique) accompagne le joueur en arrière-plan et passe au **jaune doré (`#ffd60a`)** lors de la validation de chaque verrou.

---

## 3. Solutions détaillées des énigmes

### Énigme 1 — Web Security : Stéganographie CSS (*Information Disclosure*)
* **Intitulé :** *L'Archive Invisible de 2046*
* **Principe et vulnérabilité illustrée :** Cette épreuve illustre le risque lié à la dissimulation d'informations sensibles uniquement par des règles visuelles CSS. Le mot de passe est présent dans le `<body>` de la page (`<div class="mot-cache-body">`), mais camouflé avec la même couleur que l'arrière-plan (`#04030f`).
* **Méthodes de résolution :**
  1. **Surlignement du DOM :** Sélectionner tout le contenu de la page (`Ctrl + A` ou balayage à la souris) pour déclencher la pseudo-classe CSS `::selection`, révélant le texte caché en doré.
  2. **Inspection du code source :** Ouvrir les outils de développement du navigateur (`F12` ou `Ctrl + U`) et lire le contenu de la balise `.mot-cache-body`.
* **Solution attendue :** `AMAN-QRIOSITY-2046`

---

### Énigme 2 — Cryptography : Décodage d'un signal Morse exclusivement sonore et lumineux
* **Intitulé :** *La Balise Morse de 2046*
* **Principe et notion illustrée :** Cette épreuve aborde la cryptographie classique et le codage des télécommunications (code Morse international : impulsions courtes `.` et longues `-`). Aucun texte chiffré n'est affiché à l'écran : le joueur doit déclencher la balise, écouter la séquence générée via la **Web Audio API** (ou observer les flashs dorés synchronisés sur l'anneau 3D **Three.js**) et transcrire les impulsions à l'aide de la table Morse fournie en indice.
* **Signal émis par la balise :**
  `.- -- .- -. -....- ..--- ----- ....- -....`
* **Décomposition lettre par lettre (accessible via le bouton « Table Morse ») :**
  * `.-` = **A** | `--` = **M** | `.-` = **A** | `-.` = **N** | `-....-` = **-**
  * `..---` = **2** | `-----` = **0** | `....-` = **4** | `-....` = **6**
* **Solution attendue :** `AMAN-2046`

---

---

### Énigme 3 — Digital Forensics : Analyse d'un journal d'accès serveur (`access.log`)
* **Intitulé :** *L'Intrusion dans le Coffre*
* **Principe et notion illustrée :** Cette épreuve introduit l'investigation numérique (*Digital Forensics* / analyse SOC). Le joueur inspecte un extrait de journal d'accès HTTP (`access.log`) du serveur du Musée Qriosity afin de distinguer le trafic légitime (`GET ... 200 OK`) et les tentatives rejetées (`401 UNAUTHORIZED`) de l'intrusion ayant compromis le coffre-fort (`POST /vault/override 200 BYPASS_AUTH`).
* **Extrait du journal analysé :**
  ```text
  [2046-12-03 23:41:02] 192.168.1.14   GET  /expositions/2026    200 OK
  [2046-12-03 23:41:18] 10.0.42.99     POST /admin/login        401 UNAUTHORIZED
  [2046-12-03 23:41:44] 192.168.1.87   GET  /galerie/futur       200 OK
  [2046-12-03 23:42:05] 172.16.88.204  POST /vault/override     200 BYPASS_AUTH
  [2046-12-03 23:42:49] 192.168.1.22   GET  /archives/energie    200 OK
  

*(Note : Si vous avez conservé uniquement 2 énigmes dans votre parcours final, ce document est déjà conforme à l'exigence « deux ou trois énigmes ». Si vous ajoutez une 3e énigme, ajoutez simplement sa sous-section ici.)*
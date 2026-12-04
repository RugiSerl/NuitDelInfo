<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modèle centralisant toutes les requêtes SQL du Musée Qriosity.
 */
class Db_model extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    // ------------------------------------------------------------------------
    // Visiteurs et authentification
    // ------------------------------------------------------------------------

    /**
     * Récupère un visiteur par son identifiant (sans son hash de mot de passe).
     */
    public function get_visiteur_by_id(int $visId): ?object
    {
        return $this->db->query(
            'SELECT vis_id, vis_pseudo, vis_avancement, vis_nb_visites, vis_date, vis_mail
             FROM t_visiteur_vis
             WHERE vis_id = ?',
            [$visId]
        )->getRow();
    }

    /**
     * Vérifie si un pseudo ou un email existe déjà.
     *
     * @return array{pseudo_exists: bool, mail_exists: bool}
     */
    public function exist_pseudo_or_mail(string $pseudo, string $mail): array
    {
        $rowPseudo = $this->db->query(
            'SELECT COUNT(*) AS cnt FROM t_visiteur_vis WHERE vis_pseudo = ?',
            [$pseudo]
        )->getRow();

        $rowMail = $this->db->query(
            'SELECT COUNT(*) AS cnt FROM t_visiteur_vis WHERE vis_mail = ?',
            [$mail]
        )->getRow();

        return [
            'pseudo_exists' => ((int) ($rowPseudo->cnt ?? 0)) > 0,
            'mail_exists'   => ((int) ($rowMail->cnt ?? 0)) > 0,
        ];
    }

    /**
     * Crée un nouveau compte visiteur avec mot de passe haché en SHA-512.
     */
    public function create_visiteur(string $pseudo, string $mail, string $password): int
    {
        $this->db->query(
            'INSERT INTO t_visiteur_vis (vis_pseudo, vis_avancement, vis_nb_visites, vis_date, vis_mail, vis_mdp)
             VALUES (?, 0, 0, NOW(), ?, SHA2(?, 512))',
            [$pseudo, $mail, $password]
        );

        return (int) $this->db->insertID();
    }

    /**
     * Authentifie un visiteur par mail et mot de passe en clair (comparé au SHA-512).
     */
    public function connect_visiteur(string $mail, string $password): ?object
    {
        return $this->db->query(
            'SELECT vis_id, vis_pseudo, vis_avancement, vis_nb_visites, vis_date, vis_mail
             FROM t_visiteur_vis
             WHERE vis_mail = ? AND vis_mdp = SHA2(?, 512)',
            [$mail, $password]
        )->getRow();
    }

    /**
     * Met à jour le niveau d'avancement du visiteur (0..9).
     */
    public function update_visiteur_avancement(int $visId, int $avancement): void
    {
        $this->db->query(
            'UPDATE t_visiteur_vis SET vis_avancement = ? WHERE vis_id = ?',
            [$avancement, $visId]
        );
    }

    // ------------------------------------------------------------------------
    // Progression et scores
    // ------------------------------------------------------------------------

    /**
     * Récupère la ligne de score en cours (non terminée) d'un visiteur.
     */
    public function get_active_score(int $visId): ?object
    {
        return $this->db->query(
            'SELECT * FROM t_score_scr
             WHERE vis_id = ? AND scr_termine = 0
             ORDER BY scr_id DESC
             LIMIT 1',
            [$visId]
        )->getRow();
    }

    /**
     * Récupère le meilleur score terminé d'un visiteur.
     */
    public function get_best_score_visiteur(int $visId): int
    {
        $row = $this->db->query(
            'SELECT COALESCE(MAX(scr_points), 0) AS best
             FROM t_score_scr
             WHERE vis_id = ? AND scr_termine = 1',
            [$visId]
        )->getRow();

        return (int) ($row->best ?? 0);
    }

    /**
     * Démarre une nouvelle visite : clôt toute visite non terminée résiduelle,
     * crée une nouvelle ligne de score, incrémente vis_nb_visites et place vis_avancement à 1.
     */
    public function start_new_visit(int $visId): int
    {
        $this->db->transStart();

        $this->db->query(
            'UPDATE t_score_scr SET scr_termine = 1 WHERE vis_id = ? AND scr_termine = 0',
            [$visId]
        );

        $this->db->query(
            'INSERT INTO t_score_scr (scr_points, scr_date, scr_termine, vis_id)
             VALUES (0, NOW(), 0, ?)',
            [$visId]
        );
        $scrId = (int) $this->db->insertID();

        $this->db->query(
            'UPDATE t_visiteur_vis
             SET vis_avancement = 1, vis_nb_visites = vis_nb_visites + 1
             WHERE vis_id = ?',
            [$visId]
        );

        $this->db->transComplete();

        return $scrId;
    }

    /**
     * Termine la visite en cours et enregistre le score final.
     */
    public function finish_visit(int $visId, int $scrId): void
    {
        $this->db->transStart();

        $this->db->query(
            'UPDATE t_score_scr SET scr_termine = 1, scr_date = NOW()
             WHERE scr_id = ? AND vis_id = ?',
            [$scrId, $visId]
        );

        $this->db->query(
            'UPDATE t_visiteur_vis SET vis_avancement = 9 WHERE vis_id = ?',
            [$visId]
        );

        $this->db->transComplete();
    }

    // ------------------------------------------------------------------------
    // Salles, éléments, questions et choix
    // ------------------------------------------------------------------------

    /**
     * Liste les 8 salles par défaut dans l'ordre officiel.
     */
    public function get_default_salles(): array
    {
        return $this->db->query(
            'SELECT sal_id, sal_nom, sal_theme, sal_description, sal_ordre
             FROM t_salle_sal
             WHERE vis_id IS NULL AND sal_publie = 1
             ORDER BY sal_ordre ASC'
        )->getResultArray();
    }

    /**
     * Récupère une salle par défaut selon son numéro d'ordre (1..8).
     */
    public function get_salle_by_ordre(int $ordre): ?object
    {
        return $this->db->query(
            'SELECT * FROM t_salle_sal
             WHERE vis_id IS NULL AND sal_publie = 1 AND sal_ordre = ?
             LIMIT 1',
            [$ordre]
        )->getRow();
    }

    /**
     * Récupère une salle par son identifiant avec le pseudo éventuel du créateur.
     */
    public function get_salle(int $salId): ?object
    {
        return $this->db->query(
            'SELECT s.*, v.vis_pseudo AS createur_pseudo
             FROM t_salle_sal s
             LEFT JOIN t_visiteur_vis v ON s.vis_id = v.vis_id
             WHERE s.sal_id = ?',
            [$salId]
        )->getRow();
    }

    /**
     * Récupère les éléments visuels d'une salle (sans exposer les points bonus cachés).
     */
    public function get_elements_salle(int $salId): array
    {
        return $this->db->query(
            'SELECT ele_id, ele_image, ele_titre, ele_description, sal_id
             FROM t_element_ele
             WHERE sal_id = ?
             ORDER BY ele_id ASC',
            [$salId]
        )->getResultArray();
    }

    /**
     * Récupère un élément complet côté serveur pour vérification de bonus.
     */
    public function get_element_by_id(int $eleId): ?object
    {
        return $this->db->query(
            'SELECT * FROM t_element_ele WHERE ele_id = ?',
            [$eleId]
        )->getRow();
    }

    /**
     * Récupère les questions d'une salle avec leurs 4 choix et l'état de réponse
     * pour la visite en cours (sans exposer la bonne réponse).
     */
    public function get_questions_salle_with_choices(int $salId, ?int $scrId = null): array
    {
        $questions = $this->db->query(
            'SELECT qst_id, qst_texte, qst_points, sal_id
             FROM t_question_qst
             WHERE sal_id = ?
             ORDER BY qst_id ASC',
            [$salId]
        )->getResultArray();

        if ($questions === []) {
            return [];
        }

        $answeredMap = [];
        if ($scrId !== null) {
            $answered = $this->db->query(
                'SELECT r.qst_id, r.rep_choix, r.rep_points
                 FROM t_reponse_rep r
                 INNER JOIN t_question_qst q ON q.qst_id = r.qst_id
                 WHERE r.scr_id = ? AND q.sal_id = ?',
                [$scrId, $salId]
            )->getResultArray();

            foreach ($answered as $row) {
                $answeredMap[(int) $row['qst_id']] = [
                    'rep_choix'  => (int) $row['rep_choix'],
                    'rep_points' => (int) $row['rep_points'],
                ];
            }
        }

        $choicesRows = $this->db->query(
            'SELECT c.cho_id, c.cho_index, c.cho_texte, c.qst_id
             FROM t_choix_cho c
             INNER JOIN t_question_qst q ON q.qst_id = c.qst_id
             WHERE q.sal_id = ?
             ORDER BY c.qst_id ASC, c.cho_index ASC',
            [$salId]
        )->getResultArray();

        $choicesByQuestion = [];
        foreach ($choicesRows as $choice) {
            $choicesByQuestion[(int) $choice['qst_id']][] = $choice;
        }

        foreach ($questions as &$q) {
            $qid = (int) $q['qst_id'];
            $q['choix'] = $choicesByQuestion[$qid] ?? [];
            $q['reponse_visite'] = $answeredMap[$qid] ?? null;
        }

        return $questions;
    }

    /**
     * Récupère une question complète côté serveur pour validation de réponse.
     */
    public function get_question(int $qstId): ?object
    {
        return $this->db->query(
            'SELECT * FROM t_question_qst WHERE qst_id = ?',
            [$qstId]
        )->getRow();
    }

    /**
     * Vérifie si le visiteur a déjà répondu à une question lors de cette visite.
     */
    public function has_answered_question(int $scrId, int $qstId): bool
    {
        $row = $this->db->query(
            'SELECT 1 AS ok FROM t_reponse_rep WHERE scr_id = ? AND qst_id = ? LIMIT 1',
            [$scrId, $qstId]
        )->getRow();

        return $row !== null;
    }

    /**
     * Enregistre la réponse à une question QCM et crédite les points si exacte.
     */
    public function record_question_answer(int $scrId, int $qstId, int $choix, int $points): void
    {
        $this->db->transStart();

        $this->db->query(
            'INSERT INTO t_reponse_rep (scr_id, qst_id, rep_choix, rep_points, rep_date)
             VALUES (?, ?, ?, ?, NOW())',
            [$scrId, $qstId, $choix, $points]
        );

        if ($points > 0) {
            $this->db->query(
                'UPDATE t_score_scr SET scr_points = scr_points + ? WHERE scr_id = ?',
                [$points, $scrId]
            );
        }

        $this->db->transComplete();
    }

    /**
     * Vérifie si un bonus a déjà été réclamé par le visiteur.
     */
    public function has_claimed_bonus(int $visId, int $eleId): bool
    {
        $row = $this->db->query(
            'SELECT 1 AS ok FROM t_bonus_bon WHERE vis_id = ? AND ele_id = ? LIMIT 1',
            [$visId, $eleId]
        )->getRow();

        return $row !== null;
    }

    /**
     * Retourne la liste des ele_id dont le bonus a déjà été réclamé dans une salle par le visiteur.
     *
     * @return list<int>
     */
    public function get_claimed_bonuses_for_salle(int $visId, int $salId): array
    {
        $rows = $this->db->query(
            'SELECT b.ele_id
             FROM t_bonus_bon b
             INNER JOIN t_element_ele e ON e.ele_id = b.ele_id
             WHERE b.vis_id = ? AND e.sal_id = ?',
            [$visId, $salId]
        )->getResultArray();

        return array_map(static fn (array $r): int => (int) $r['ele_id'], $rows);
    }

    /**
     * Enregistre la réclamation d'un bonus caché et crédite la visite en cours.
     */
    public function claim_bonus(int $visId, int $eleId, int $scrId, int $points): void
    {
        $this->db->transStart();

        $this->db->query(
            'INSERT INTO t_bonus_bon (vis_id, ele_id, bon_date) VALUES (?, ?, NOW())',
            [$visId, $eleId]
        );

        $this->db->query(
            'UPDATE t_score_scr SET scr_points = scr_points + ? WHERE scr_id = ? AND vis_id = ?',
            [$points, $scrId, $visId]
        );

        $this->db->transComplete();
    }

    // ------------------------------------------------------------------------
    // Likes des salles
    // ------------------------------------------------------------------------

    /**
     * Compte le nombre de likes d'une salle.
     */
    public function count_likes_salle(int $salId): int
    {
        $row = $this->db->query(
            'SELECT COUNT(*) AS cnt FROM t_like_lik WHERE sal_id = ?',
            [$salId]
        )->getRow();

        return (int) ($row->cnt ?? 0);
    }

    /**
     * Indique si un visiteur a liké une salle.
     */
    public function has_liked_salle(int $visId, int $salId): bool
    {
        $row = $this->db->query(
            'SELECT 1 AS ok FROM t_like_lik WHERE vis_id = ? AND sal_id = ? LIMIT 1',
            [$visId, $salId]
        )->getRow();

        return $row !== null;
    }

    /**
     * Bascule le like d'un visiteur sur une salle.
     *
     * @return array{liked: bool, count: int}
     */
    public function toggle_like_salle(int $visId, int $salId): array
    {
        if ($this->has_liked_salle($visId, $salId)) {
            $this->db->query(
                'DELETE FROM t_like_lik WHERE vis_id = ? AND sal_id = ?',
                [$visId, $salId]
            );
            $liked = false;
        } else {
            $this->db->query(
                'INSERT INTO t_like_lik (vis_id, sal_id) VALUES (?, ?)',
                [$visId, $salId]
            );
            $liked = true;
        }

        return [
            'liked' => $liked,
            'count' => $this->count_likes_salle($salId),
        ];
    }

    // ------------------------------------------------------------------------
    // Classements et statistiques (Hall d'entrée)
    // ------------------------------------------------------------------------

    /**
     * Classement des visiteurs par nombre de visites décroissant puis pseudo.
     */
    public function get_top_visites(int $limit = 10): array
    {
        return $this->db->query(
            'SELECT vis_id, vis_pseudo, vis_nb_visites, vis_avancement
             FROM t_visiteur_vis
             ORDER BY vis_nb_visites DESC, vis_pseudo ASC
             LIMIT ?',
            [$limit]
        )->getResultArray();
    }

    /**
     * Classement des meilleurs scores terminés par visiteur,
     * décroissant puis date la plus ancienne en cas d'égalité.
     */
    public function get_top_scores(int $limit = 10): array
    {
        return $this->db->query(
            'SELECT v.vis_id, v.vis_pseudo, s.scr_points AS best_score, s.scr_date AS best_date
             FROM t_visiteur_vis v
             INNER JOIN (
                 SELECT vis_id, MAX(scr_points) AS max_points
                 FROM t_score_scr
                 WHERE scr_termine = 1
                 GROUP BY vis_id
             ) m ON m.vis_id = v.vis_id
             INNER JOIN (
                 SELECT vis_id, scr_points, MIN(scr_date) AS scr_date
                 FROM t_score_scr
                 WHERE scr_termine = 1
                 GROUP BY vis_id, scr_points
             ) s ON s.vis_id = v.vis_id AND s.scr_points = m.max_points
             ORDER BY best_score DESC, best_date ASC, v.vis_pseudo ASC
             LIMIT ?',
            [$limit]
        )->getResultArray();
    }

    /**
     * Statistiques globales affichées dans le hall.
     *
     * @return array<string, int>
     */
    public function get_statistiques_hall(): array
    {
        $visiteurs = $this->db->query('SELECT COUNT(*) AS c FROM t_visiteur_vis')->getRow();
        $salles    = $this->db->query('SELECT COUNT(*) AS c FROM t_salle_sal WHERE sal_publie = 1')->getRow();
        $questions = $this->db->query('SELECT COUNT(*) AS c FROM t_question_qst')->getRow();
        $parties   = $this->db->query('SELECT COUNT(*) AS c FROM t_score_scr WHERE scr_termine = 1')->getRow();
        $likes     = $this->db->query('SELECT COUNT(*) AS c FROM t_like_lik')->getRow();

        return [
            'nb_visiteurs'        => (int) ($visiteurs->c ?? 0),
            'nb_salles_publiees'  => (int) ($salles->c ?? 0),
            'nb_questions'        => (int) ($questions->c ?? 0),
            'nb_parties_terminees'=> (int) ($parties->c ?? 0),
            'nb_likes'            => (int) ($likes->c ?? 0),
        ];
    }

    // ------------------------------------------------------------------------
    // Salles créées par les visiteurs
    // ------------------------------------------------------------------------

    /**
     * Liste toutes les salles publiées créées par les visiteurs.
     */
    public function get_visitor_salles(): array
    {
        return $this->db->query(
            'SELECT s.sal_id, s.sal_nom, s.sal_theme, s.sal_description, s.vis_id,
                    v.vis_pseudo AS createur_pseudo,
                    (SELECT COUNT(*) FROM t_like_lik l WHERE l.sal_id = s.sal_id) AS nb_likes,
                    (SELECT COUNT(*) FROM t_element_ele e WHERE e.sal_id = s.sal_id) AS nb_elements,
                    (SELECT COUNT(*) FROM t_question_qst q WHERE q.sal_id = s.sal_id) AS nb_questions
             FROM t_salle_sal s
             INNER JOIN t_visiteur_vis v ON v.vis_id = s.vis_id
             WHERE s.vis_id IS NOT NULL AND s.sal_publie = 1
             ORDER BY nb_likes DESC, s.sal_id DESC'
        )->getResultArray();
    }

    /**
     * Liste les salles créées par un visiteur donné.
     */
    public function get_salles_by_visiteur(int $visId): array
    {
        return $this->db->query(
            'SELECT s.sal_id, s.sal_nom, s.sal_theme, s.sal_description, s.sal_publie,
                    (SELECT COUNT(*) FROM t_like_lik l WHERE l.sal_id = s.sal_id) AS nb_likes,
                    (SELECT COUNT(*) FROM t_element_ele e WHERE e.sal_id = s.sal_id) AS nb_elements,
                    (SELECT COUNT(*) FROM t_question_qst q WHERE q.sal_id = s.sal_id) AS nb_questions
             FROM t_salle_sal s
             WHERE s.vis_id = ?
             ORDER BY s.sal_id DESC',
            [$visId]
        )->getResultArray();
    }

    /**
     * Crée et publie immédiatement une salle de visiteur.
     */
    public function create_visitor_salle(int $visId, string $nom, string $theme, string $description): int
    {
        $this->db->query(
            'INSERT INTO t_salle_sal (sal_nom, sal_theme, sal_description, sal_ordre, sal_publie, vis_id)
             VALUES (?, ?, ?, NULL, 1, ?)',
            [$nom, $theme, $description, $visId]
        );

        return (int) $this->db->insertID();
    }

    /**
     * Ajoute un élément visuel à une salle de visiteur.
     */
    public function add_element_salle(int $salId, string $image, string $titre, string $description): int
    {
        $this->db->query(
            'INSERT INTO t_element_ele (ele_image, ele_titre, ele_description, ele_points_bonus, sal_id)
             VALUES (?, ?, ?, NULL, ?)',
            [$image, $titre, $description, $salId]
        );

        return (int) $this->db->insertID();
    }

    /**
     * Ajoute une question QCM et ses 4 choix à une salle de visiteur.
     *
     * @param array<int, string> $choixMap index 1..4 => texte
     */
    public function add_question_salle(int $salId, string $texte, int $reponseIndex, array $choixMap): int
    {
        $this->db->transStart();

        $this->db->query(
            'INSERT INTO t_question_qst (qst_texte, qst_reponse, qst_points, sal_id)
             VALUES (?, ?, 0, ?)',
            [$texte, $reponseIndex, $salId]
        );
        $qstId = (int) $this->db->insertID();

        for ($i = 1; $i <= 4; $i++) {
            $this->db->query(
                'INSERT INTO t_choix_cho (cho_index, cho_texte, qst_id) VALUES (?, ?, ?)',
                [$i, $choixMap[$i], $qstId]
            );
        }

        $this->db->transComplete();

        return $qstId;
    }

    /**
     * Supprime une salle créée par le visiteur (les données filles sont supprimées en cascade).
     */
    public function delete_visitor_salle(int $salId, int $visId): bool
    {
        $this->db->query(
            'DELETE FROM t_salle_sal WHERE sal_id = ? AND vis_id = ?',
            [$salId, $visId]
        );

        return $this->db->affectedRows() > 0;
    }
}

<?php
// Raphaël GLET
// Automne 2026
// Nom du projet : Brest off


namespace App\Models;
use CodeIgniter\Model;
class Db_model extends Model {
    protected $db;

    // Fonction d'initialisation du modèle.
    public function __construct() {
        $this->db = db_connect(); //charger la base de données
        // ou
        // $this->db = \Config\Database::connect();
    }
    // --------------------------------------------------------------------
    // Fonctions des comptes

    // Fonction qui récupère tous les comptes.
    public function get_all_compte() {
        $resultat = $this->db->query("SELECT * FROM t_compte_cpt;");
        return $resultat->getResultArray();
    }

    // Fonction qui récupère tous les comptes ainsi que leur profil associé.
    public function get_all_compte_profils() {
        $resultat = $this->db->query("SELECT * FROM t_compte_cpt NATURAL LEFT JOIN t_profil_pro ORDER BY pro_etat ASC;");
        return $resultat->getResultArray();
    }

    // Fonction pour activer un compte.
    public function enable_compte($id) {
        $this->db->query("UPDATE t_profil_pro SET pro_etat='A' WHERE cpt_id=?", [$id]);
    }

    // Fonction pour désactiver un compte.
    public function disable_compte($id) {
        $this->db->query("UPDATE t_profil_pro SET pro_etat='D' WHERE cpt_id=?", [$id]);
    }

    // Fonction qui récupère le nombre de comptes.
    public function get_nb_compte() {
        $resultat = $this->db->query("SELECT COUNT(*) as nb_compte FROM t_compte_cpt");
        return $resultat->getRow();
    }

    // Fonction qui ajoute un compte dans la base de données.
    public function insert_compte($login, $mot_de_passe) {
        return $this->db->query("INSERT INTO t_compte_cpt VALUES(Null,?,?)", [$login, $mot_de_passe]);
    }

    // Fontion qui vérifie si un compte existe.
    public function exist_compte($login) {
        return $this->db->query("SELECT COUNT(*) AS nb_comptes FROM t_compte_cpt WHERE cpt_mail=?", [$login])->getRow();
    }

    // Fonction qui vérifie qu'un couple identifiant/mot de passe existe et est activé pour se connecter.
    public function connect_compte($username, $password) {
        return $this->db->query("SELECT * FROM t_compte_cpt NATURAL JOIN t_profil_pro WHERE cpt_mail=? AND cpt_mdp=SHA2(?,512)", [$username, $password])->getRow();
    }

    // Fonction qui récupère le compte et le profil d'un utilisateur connaissant son ID.
    public function get_compte_profil($user_id) {
        return $this->db->query("SELECT * FROM t_compte_cpt NATURAL JOIN t_profil_pro WHERE cpt_id=?;", [$user_id])->getRow();
    }

    // --------------------------------------------------------------------
    // Fonctions des actualités
    
    // Fonction qui récupère une actualités en fonction de son ID.
    public function get_actualite($numero) {
        return $this->db->query("SELECT * FROM t_actualite_act NATURAL JOIN t_compte_cpt WHERE act_id=? AND act_etat='A';", [$numero])->getRow();
    }

    // Fonction qui récupère toutes les actualités et leur auteur.
    public function get_all_actualite($limit=8) {
        $resultat = $this->db->query("SELECT * FROM t_actualite_act NATURAL JOIN t_compte_cpt WHERE act_etat='A' ORDER BY act_date DESC LIMIT ". $limit .";");
        return $resultat->getResultArray();
    }

    // --------------------------------------------------------------------
    // Fonctions du livre d'or
    
    // Récupère tous les commentaires du livre d'or ainsi que leur visiteur associé.
    public function get_all_commentaires_visiteurs() {
        $resultat = $this->db->query("SELECT * FROM t_commentaire_com NATURAL JOIN t_ticket_tic NATURAL JOIN t_visiteur_vis WHERE com_etat='A' ORDER BY com_date DESC");
        return $resultat->getResultArray();
    }

    // Fonction qui permet de rajouter un commentaire dans le livre d'or et qui renvoie un code d'erreur si cela n'a pas fonctionné.
    public function add_commentaire($data) {
        $this->db->query("CALL ajout_commentaire(?, ?, ?, ?, ?, ?, ?, @code_erreur);",
            [$data['mat'], $data['mdp'], $data['com'], $data['mail'], $data['prenom'], $data['nom'], $data['dep']]
        );
        $resultat = $this->db->query("SELECT @code_erreur AS code_erreur;");
        return $resultat->getRow();
    }

    // --------------------------------------------------------------------
    // Fonctions des tickets

    // Fonction qui récupère tous les tickets de la base de donnée, et les données du visiteur et le commentaire, s'il y en a.
    public function get_all_tickets() {
        return $this->db->query("SELECT * FROM t_ticket_tic NATURAL LEFT JOIN t_visiteur_vis NATURAL LEFT JOIN t_commentaire_com ORDER BY tic_date DESC")->getResultArray();
    }

    // Fonction qui permet de créer un ticket connaissant l'id du créateur, le matricule et le mot de passe du ticket désiré.
    public function add_ticket($cpt_id, $matricule, $mdp) {
        $this->db->query("INSERT INTO t_ticket_tic VALUES (NULL,?,NULL,CURTIME(),?,?)", [$cpt_id, $mdp, $matricule]);
    }

    // Fonction qui permet de supprimer un ticket, son commentaire, et les données du visiteurs s'il n'avait publié que sur ce ticket.
    public function remove_ticket($tic_id) {
        $this->db->query('CALL suppr_ticket(?, @nbt);', [$tic_id]);
        $nbt = $this->db->query("SELECT @nbt AS nbt;")->getRow();
        return $nbt;
    }

    public function get_ticket_stats() {
        return $this->db->query("SELECT * FROM tickets_stats")->getRow();
    }

    // --------------------------------------------------------------------
    // Fonctions des oeuvres

    // Récupère toutes les informations d'une oeuvre avec son ID.
    public function get_oeuvre(string $code) {
        $resultat = $this->db->query("SELECT *, liste_traductions(oxp_id) AS liste_traductions, liste_auteurs(oxp_id) AS liste_auteurs FROM t_oeuvreExpo_oxp WHERE oxp_code = ? ;", $code);
        return $resultat->getRow();
    }

    public function get_auteurs(int $oeuvre_id) {
        return $this->db->query("SELECT exp_prenom, exp_nom FROM t_exposant_exp NATURAL JOIN t_collaboration_clb WHERE oxp_id = ?", $oeuvre_id)->getResultArray();
    }

    // Récupère les informations de toutes les oeuvres de la base de données.
    public function get_all_oeuvre() {
        $resultat = $this->db->query("SELECT *, liste_auteurs(oxp_id) AS liste_auteurs, liste_langues(oxp_id) AS liste_langues FROM t_oeuvreExpo_oxp");
        return $resultat->getResultArray();
    }

    // Récupère les langues et les traductions associée d'une oeuvre à partir de son ID.
    public function get_traductions(int $id) {
        return $this->db->query("SELECT lan_nom, tra_contenu FROM t_traduction_tra NATURAL JOIN t_langue_lan WHERE oxp_id = ? ;", $id)->getResultArray();
    }
    
    // --------------------------------------------------------------------
    // Fonctions de la présentation
    
    // Fonction qui récupère la ligne de présentation de l'organisation.
    public function get_presentation() {
        $resultat = $this->db->query("SELECT *, DATEDIFF(pre_vernissage,CURDATE()) AS jours_avant_vernissage FROM t_presentation_pre");
        return $resultat->getRow();
    }
    
}
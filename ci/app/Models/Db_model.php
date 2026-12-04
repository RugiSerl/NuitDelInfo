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
    // Fonctions des visiteurs

    // Vérifie si un visiteur existe déjà avec cet email
    public function exist_visiteur($mail) {
        return $this->db->query("SELECT COUNT(*) AS nb_visiteurs FROM t_visiteur_vis WHERE vis_mail = ?;", [$mail])->getRow();
    }

    // Insère un nouveau visiteur dans la base de données
    public function insert_visiteur($mail, $mdp) {
        // Initialisation : vis_avancement = 0, vis_nb_visites = 1, vis_date = NOW(), mot de passe haché en SHA-512 (128 caractères)
        return $this->db->query(
            "INSERT INTO t_visiteur_vis (vis_avancement, vis_nb_visites, vis_date, vis_mail, vis_mdp) VALUES (0, 1, NOW(), ?, SHA2(?, 512));",
            [$mail, $mdp]
        );
    }

    // Permet de vérifier la connexion d'un visiteur
    public function connect_visiteur($mail, $mdp) {
        return $this->db->query(
            "SELECT * FROM t_visiteur_vis WHERE vis_mail = ? AND vis_mdp = SHA2(?, 512);",
            [$mail, $mdp]
        )->getRow();
    }
    
}
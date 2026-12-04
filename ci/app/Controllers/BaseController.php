<?php

namespace App\Controllers;

use App\Models\Db_model;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController fournit les composants communs (helpers, session, modèle)
 * à l'ensemble des contrôleurs du Musée Qriosity.
 */
abstract class BaseController extends Controller
{
    /**
     * @var list<string>
     */
    protected $helpers = ['url', 'form'];

    protected $session;

    protected Db_model $dbModel;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->session = service('session');
        $this->dbModel = new Db_model();
    }

    /**
     * Retourne l'identifiant du visiteur connecté, ou null sinon.
     */
    protected function currentVisiteurId(): ?int
    {
        $id = $this->session->get('vis_id');
        return $id !== null ? (int) $id : null;
    }

    /**
     * Récupère les données fraîches du visiteur connecté, ou null s'il n'existe plus.
     */
    protected function currentVisiteur(): ?object
    {
        $visId = $this->currentVisiteurId();
        if ($visId === null) {
            return null;
        }

        $visiteur = $this->dbModel->get_visiteur_by_id($visId);
        if ($visiteur === null) {
            $this->session->remove(['vis_id', 'vis_pseudo', 'vis_mail']);
            return null;
        }

        return $visiteur;
    }
}

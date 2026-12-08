<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/portail/accueil', name: 'app_portail')]
    public function index(): Response
    {
        return $this->render('portail/accueil.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
    #[Route('/portail/cv', name: 'app_CV')]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
    #[Route('/portail/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portail/portfolio.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
    #[Route('/portail/loisirs', name: 'app_loisirs')]
    public function loisirs(): Response
    {
        return $this->render('portail/loisirs.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
}
<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/', name: 'app_portail')]
    public function index(): Response
    {
        return $this->render('portail/accueil.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
    #[Route('/cv', name: 'app_CV')]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
    #[Route('/cvgauche.html', name: 'app_CV_pagegauche')]
    public function cvPageGauche(): Response
    {
        return $this->render('portail/cvgauche.html');
    }
    #[Route('/cvdroite.html', name: 'app_CV_pagedroite')]
    public function cvPageDroite(): Response
    {
        return $this->render('portail/cvdroite.html');
    }
    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portail/portfolio.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
    #[Route('/loisirs', name: 'app_loisirs')]
    public function loisirs(): Response
    {
        return $this->render('portail/loisirs.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
}
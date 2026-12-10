<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/', name: 'Accueil')]
    public function index(): Response
    {
        return $this->render('fr/accueil.html.twig');
    }

    #[Route('/cv', name: 'CV')]
    public function cv(): Response
    {
        return $this->render('fr/cv.html.twig');
    }

    #[Route('/portfolio', name: 'portfolio')]
    public function portfolio(): Response
    {
        return $this->render('fr/portfolio.html.twig');
    }

    #[Route('/loisirs', name: 'loisirs')]
    public function loisirs(): Response
    {
        return $this->render('fr/loisirs.html.twig');
    }

    #[Route('/telechform', name: 'telechform')]
    public function telechform(): Response
    {
        return $this->render('fr/telechform.html.twig');
    }
}
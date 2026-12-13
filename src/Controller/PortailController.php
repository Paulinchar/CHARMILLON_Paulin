<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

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
    
    #[Route('/telechargement-cv', name: 'download_cv')]
    public function downloadCv(): Response{
        $file = $this->getParameter('kernel.project_dir')
        . '/public/CV_PAULIN.pdf';
        if (!file_exists($file)) {
            throw $this->createNotFoundException('Fichier CV introuvable.');
        }
        return $this->file(
        $file,
        'CV_PAULIN.pdf',
        ResponseHeaderBag::DISPOSITION_ATTACHMENT
    );
    }


    #[Route('/contact', name: 'contact')]
    public function contact(): Response{
        return $this->render('fr/contact.html.twig', [
            'nom' => 'PAULIN CHARMILLON',
            'email' => 'paulin.charmillon3@outlook.com',
            'ville' => 'Roanne, France',
            'telephone' => '06 00 00 00 00',
            'github' => 'https://github.com/Paulinchar',
        ]);
    }
    }

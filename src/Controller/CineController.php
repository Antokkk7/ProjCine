<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CineController extends AbstractController
{
    #[Route('/cine', name: 'proj_cine')]
    public function cine(): Response
    {
        return $this->render('cine/index.html.twig', [
            'titre' => 'Ma Cinemathèque'       
        ]);
    }
}

<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CinemaController extends AbstractController
{
    #[Route('/', name: 'cinema_dashboard')]
    public function dashboard(): Response
    {
        return $this->render('cinema/dashboard.html.twig');
    }
}

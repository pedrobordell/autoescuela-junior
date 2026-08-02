<?php

namespace App\Controller;

use App\Repository\BonoRepository;
use App\Repository\CocheRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('home.html.twig');
    }

    #[Route('/catalogo', name: 'catalogo', methods: ['GET'])]
    public function catalogo(CocheRepository $cocheRepository): Response
    {
        return $this->render('catalogo.html.twig', [
            'coches' => $cocheRepository->cochesGetAllActivos(),
        ]);
    }

    #[Route('/precios', name: 'precios', methods: ['GET'])]
    public function precios(BonoRepository $bonoRepository): Response
    {
        // Los precios salen de la tabla `bonos`, que es la que se cobra al comprar.
        return $this->render('precios.html.twig', [
            'bonos' => $bonoRepository->findBy(['activo' => true], ['precio' => 'ASC']),
        ]);
    }

    #[Route('/contacto', name: 'contacto', methods: ['GET'])]
    public function contacto(): Response
    {
        return $this->render('contacto.html.twig');
    }
}

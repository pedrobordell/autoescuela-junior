<?php

namespace App\Controller;

use App\Repository\AlumnoRepository;
use App\Repository\TarjetaRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TarjetasController extends AbstractController {

    public function __construct(
        private AlumnoRepository $alumnoRepository,
        private TarjetaRepository $tarjetaRepository
    ) {}

    #[Route('/alumno/pagos', name: 'alumno_pagos', methods: ['GET'])]
    public function pagos(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        return $this->render('alumno/pagos.html.twig', [
            'tarjetas' => $this->tarjetaRepository->getTarjetasActivas($alumno),
        ]);
    }

    #[Route('/alumno/tarjetas/registrar', name: 'tarjeta_registrar', methods: ['POST'])]
    public function registrar(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        $tarjeta = $this->tarjetaRepository->addTarjeta(
            $alumno,
            $request->request->get('numeroTarjetaPerfil'),
            $request->request->get('caducidadPerfil'),
            $request->request->get('cvvPerfil'),
            $request->request->get('saldoPerfil'),
        );
        if (!$tarjeta) {
            return $this->redirectToRoute('alumno_pagos', ['error'=>'addTarjeta']);
        }

        return $this->redirectToRoute('alumno_pagos');
    }

    #[Route('/alumno/tarjetas/recargar', name: 'tarjeta_recargar', methods: ['POST'])]
    public function recargar(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        $tarjeta = $this->tarjetaRepository->recargarTarjeta(
            $request->request->get('saldo'),
            $request->request->get('id'),
            $alumno
        );
        if (!$tarjeta) {
            return $this->redirectToRoute('alumno_pagos', ['error'=>'editTarjeta']);
        }

        return $this->redirectToRoute('alumno_pagos');
    }

    #[Route('/alumno/tarjetas/darbaja', name: 'tarjeta_darbaja', methods: ['POST'])]
    public function darBaja(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        $tarjeta = $this->tarjetaRepository->darBajaTarjeta(
            $request->request->get('id'),
            $alumno
        );
        if (!$tarjeta) {
            return $this->redirectToRoute('alumno_pagos', ['error'=>'darBajaTarjeta']);
        }

        return $this->redirectToRoute('alumno_pagos');
    }
}

<?php

namespace App\Controller;

use App\Repository\ProfesorRepository;
use App\Repository\PracticaRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfesorController extends AbstractController {

    public function __construct(
        private ProfesorRepository $profesorRepository,
        private PracticaRepository $practicaRepository
    ) {}

    #[Route('/profesor/dashboard', name: 'profesor_dashboard', methods: ['GET'])]
    public function dashboard(Request $request): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        $profesor = $this->profesorRepository->profesorGetById($idProfesor);

        date_default_timezone_set('Europe/Madrid');
        $semanaNav = (int) $request->query->get('navegacion', 0);

        // Calcular el lunes de la semana mostrada
        $fechaBase = new \DateTime();
        if ($semanaNav !== 0) {
            $fechaBase->modify("$semanaNav week");
        }
        $diaSemana = (int) $fechaBase->format('N');
        $lunes = clone $fechaBase;
        if ($diaSemana != 1) {
            $lunes->modify('-' . ($diaSemana - 1) . ' days');
        }

        // Los 7 días de la semana
        $diasSemana = [];
        for ($i = 0; $i < 7; $i++) {
            $dia = clone $lunes;
            $dia->modify("+$i days");
            $diasSemana[] = $dia;
        }

        // Título de la semana
        $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $primerDia = $diasSemana[0];
        $ultimoDia = $diasSemana[6];
        $primerMes = $meses[(int) $primerDia->format('n') - 1];
        $ultimoMes = $meses[(int) $ultimoDia->format('n') - 1];
        $primerYear = $primerDia->format('Y');
        $ultimoYear = $ultimoDia->format('Y');

        if ($primerMes === $ultimoMes && $primerYear === $ultimoYear) {
            $tituloSemana = "Semana del " . $primerDia->format('j') . " al " . $ultimoDia->format('j') . " de " . $primerMes . " de " . $primerYear;
        } else {
            $tituloSemana = "Semana del " . $primerDia->format('j') . " de " . $primerMes . " al " . $ultimoDia->format('j') . " de " . $ultimoMes . " de " . $ultimoYear;
        }

        $lunesStr = $diasSemana[0]->format('Y-m-d');
        $domingoStr = $diasSemana[6]->format('Y-m-d');
        $practicas = $this->practicaRepository->getPracticasProfesor($idProfesor, $lunesStr, $domingoStr);

        $practicasAgrupadas = [];
        foreach ($practicas as $practica) {
            $diaPractica = $practica->getDia()->format('Y-m-d');
            $practicasAgrupadas[$diaPractica][] = $practica;
        }

        return $this->render('profesor/dashboard.html.twig', [
            'profesor' => $profesor,
            'diasSemana' => $diasSemana,
            'practicasAgrupadas' => $practicasAgrupadas,
            'tituloSemana' => $tituloSemana,
            'semanaNav' => $semanaNav,
            'nombresDias' => ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'],
            'hoy' => (new \DateTime())->format('Y-m-d'),
        ]);
    }

    #[Route('/profesor/perfil', name: 'profesor_perfil', methods: ['GET'])]
    public function perfil(Request $request): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        $profesor = $this->profesorRepository->profesorGetById($idProfesor);

        return $this->render('profesor/perfil.html.twig', [
            'profesor' => $profesor,
        ]);
    }

    #[Route('/profesor/chat', name: 'profesor_chat', methods: ['GET'])]
    public function chat(Request $request): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        return $this->render('profesor/chat.html.twig');
    }
}

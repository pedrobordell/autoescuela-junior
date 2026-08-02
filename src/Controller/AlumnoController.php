<?php

namespace App\Controller;

use App\Repository\AlumnoRepository;
use App\Repository\PracticaRepository;
use App\Repository\CompraBonoRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AlumnoController extends AbstractController {

    public function __construct(
        private AlumnoRepository $alumnoRepository,
        private PracticaRepository $practicaRepository,
        private CompraBonoRepository $compraBonoRepository
    ) {}

    #[Route('/alumno/dashboard', name: 'alumno_dashboard', methods: ['GET'])]
    public function dashboard(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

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
        $practicas = $this->practicaRepository->getPracticasAlumno($idAlumno, $lunesStr, $domingoStr);

        $practicasAgrupadas = [];
        foreach ($practicas as $practica) {
            $diaPractica = $practica->getDia()->format('Y-m-d');
            $practicasAgrupadas[$diaPractica][] = $practica;
        }

        $practicasRestantes = $this->compraBonoRepository->totalPracticasRestantes($alumno);

        return $this->render('alumno/dashboard.html.twig', [
            'alumno' => $alumno,
            'diasSemana' => $diasSemana,
            'practicasAgrupadas' => $practicasAgrupadas,
            'tituloSemana' => $tituloSemana,
            'semanaNav' => $semanaNav,
            'nombresDias' => ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'],
            'hoy' => (new \DateTime())->format('Y-m-d'),
            'practicasRestantes' => $practicasRestantes,
        ]);
    }

    #[Route('/alumno/perfil', name: 'alumno_perfil', methods: ['GET'])]
    public function perfil(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        return $this->render('alumno/perfil.html.twig', [
            'alumno' => $alumno,
        ]);
    }

    #[Route('/alumno/practica/{id}/informe', name: 'alumno_ver_informe', methods: ['GET'])]
    public function verInforme(Request $request, int $id): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $practica = $this->practicaRepository->practicaGetById($id);
        if (!$practica || $practica->getAlumno()->getIdAlumno() !== $idAlumno) {
            return $this->redirectToRoute('alumno_dashboard');
        }

        return $this->render('alumno/ver-informe.html.twig', [
            'practica' => $practica,
            'informe' => $practica->getInforme(),
        ]);
    }

    #[Route('/alumno/chat', name: 'alumno_chat', methods: ['GET'])]
    public function chat(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        return $this->render('alumno/chat.html.twig');
    }
}

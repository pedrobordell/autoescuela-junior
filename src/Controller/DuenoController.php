<?php

namespace App\Controller;

use App\Repository\DuenoRepository;
use App\Repository\ProfesorRepository;
use App\Repository\AlumnoRepository;
use App\Repository\CocheRepository;
use App\Repository\CompraBonoRepository;
use App\Repository\PracticaRepository;
use App\Repository\InformeRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DuenoController extends AbstractController {

    public function __construct(
        private DuenoRepository $duenoRepository,
        private ProfesorRepository $profesorRepository,
        private AlumnoRepository $alumnoRepository,
        private CocheRepository $cocheRepository,
        private CompraBonoRepository $compraBonoRepository,
        private PracticaRepository $practicaRepository,
        private InformeRepository $informeRepository
    ) {}

    #[Route('/dueno/dashboard', name: 'dueno_dashboard', methods: ['GET'])]
    public function dashboard(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $dueno = $this->duenoRepository->duenoGetById($idDueno);

        return $this->render('dueno/dashboard.html.twig', [
            'dueno' => $dueno,
            'numProfesores' => $this->profesorRepository->contarProfesores(),
            'numAlumnos' => $this->alumnoRepository->contarAlumnos(),
            'numCoches' => $this->cocheRepository->contarCoches(),
            'ingresosMes' => $this->compraBonoRepository->ingresosMes(),
        ]);
    }

    #[Route('/dueno/perfil', name: 'dueno_perfil', methods: ['GET'])]
    public function perfil(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $dueno = $this->duenoRepository->duenoGetById($idDueno);

        return $this->render('dueno/perfil.html.twig', [
            'dueno' => $dueno,
        ]);
    }

    #[Route('/dueno/profesores', name: 'dueno_profesores', methods: ['GET'])]
    public function profesores(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        return $this->render('dueno/profesores.html.twig', [
            'profesores' => $this->profesorRepository->profesoresGetAll(),
        ]);
    }


    #[Route('/dueno/calendario', name: 'dueno_calendario', methods: ['GET'])]
    public function calendario(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        date_default_timezone_set('Europe/Madrid');
        $semanaNav = (int) $request->query->get('navegacion', 0);

        // Calcular el lunes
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
        $practicas = $this->practicaRepository->getPracticas($lunesStr, $domingoStr);

        $practicasAgrupadas = [];
        foreach ($practicas as $practica) {
            $diaPractica = $practica->getDia()->format('Y-m-d');
            $practicasAgrupadas[$diaPractica][] = $practica;
        }

        return $this->render('dueno/calendario.html.twig', [
            'diasSemana' => $diasSemana,
            'practicasAgrupadas' => $practicasAgrupadas,
            'tituloSemana' => $tituloSemana,
            'semanaNav' => $semanaNav,
            'nombresDias' => ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'],
        ]);
    }


    #[Route('/dueno/practica/{id}', name: 'dueno_practica_detalle', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function practicaDetalle(Request $request, int $id): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $practica = $this->practicaRepository->practicaGetById($id);
        if (!$practica) {
            return $this->redirectToRoute('dueno_calendario');
        }

        return $this->render('dueno/practica-detalle.html.twig', [
            'practica' => $practica,
            'informe' => $this->informeRepository->informeGetByPractica($practica),
        ]);
    }


    #[Route('/dueno/informes', name: 'dueno_informes', methods: ['GET'])]
    public function informeCompras(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        $informe = [];
        foreach ($this->compraBonoRepository->comprasRealizadas() as $compra) {
            $fecha = $compra->getFechaCompra();
            $mesKey = $fecha->format('Y-m');
            $alumno = $compra->getAlumno();
            $idAlumno = $alumno->getIdAlumno();
            $bono = $compra->getBono();

            if (!isset($informe[$mesKey])) {
                $informe[$mesKey] = [
                    'etiqueta' => $meses[(int) $fecha->format('n') - 1] . ' ' . $fecha->format('Y'),
                    'alumnos' => [],
                    'totalBonos' => 0,
                    'totalPracticas' => 0,
                    'totalImporte' => 0,
                ];
            }
            if (!isset($informe[$mesKey]['alumnos'][$idAlumno])) {
                $informe[$mesKey]['alumnos'][$idAlumno] = [
                    'nombre' => $alumno->getNombre() . ' ' . $alumno->getPrimerApellido(),
                    'numBonos' => 0,
                    'numPracticas' => 0,
                    'importe' => 0,
                ];
            }

            $informe[$mesKey]['alumnos'][$idAlumno]['numBonos']++;
            $informe[$mesKey]['alumnos'][$idAlumno]['numPracticas'] += $bono->getNumPracticas();
            $informe[$mesKey]['alumnos'][$idAlumno]['importe'] += $bono->getPrecio();
            $informe[$mesKey]['totalBonos']++;
            $informe[$mesKey]['totalPracticas'] += $bono->getNumPracticas();
            $informe[$mesKey]['totalImporte'] += $bono->getPrecio();
        }

        return $this->render('dueno/informe-compras.html.twig', [
            'informe' => $informe,
        ]);
    }


    #[Route('/dueno/informes/coche', name: 'dueno_informe_coche', methods: ['GET'])]
    public function informeCoche(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        date_default_timezone_set('Europe/Madrid');
        $semanaNav = (int) $request->query->get('navegacion', 0);
        $idCoche = $request->query->get('coche');

        $fechaBase = new \DateTime();
        if ($semanaNav !== 0) {
            $fechaBase->modify("$semanaNav week");
        }
        $diaSemana = (int) $fechaBase->format('N');
        $lunes = clone $fechaBase;
        if ($diaSemana != 1) {
            $lunes->modify('-' . ($diaSemana - 1) . ' days');
        }

        $diasSemana = [];
        for ($i = 0; $i < 7; $i++) {
            $dia = clone $lunes;
            $dia->modify("+$i days");
            $diasSemana[] = $dia;
        }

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

        $coche = null;
        $practicasAgrupadas = [];
        if ($idCoche) {
            $coche = $this->cocheRepository->cocheGetById($idCoche);
            if ($coche) {
                $lunesStr = $diasSemana[0]->format('Y-m-d');
                $domingoStr = $diasSemana[6]->format('Y-m-d');
                $practicas = $this->practicaRepository->getPracticasCoche($coche, $lunesStr, $domingoStr);
                foreach ($practicas as $practica) {
                    $diaPractica = $practica->getDia()->format('Y-m-d');
                    $practicasAgrupadas[$diaPractica][] = $practica;
                }
            }
        }

        return $this->render('dueno/informe-coche.html.twig', [
            'coches' => $this->cocheRepository->cochesGetAll(),
            'coche' => $coche,
            'diasSemana' => $diasSemana,
            'practicasAgrupadas' => $practicasAgrupadas,
            'tituloSemana' => $tituloSemana,
            'semanaNav' => $semanaNav,
            'nombresDias' => ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'],
        ]);
    }

    #[Route('/dueno/chat', name: 'dueno_chat', methods: ['GET'])]
    public function chat(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        return $this->render('dueno/chat.html.twig');
    }
}

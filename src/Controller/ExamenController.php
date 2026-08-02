<?php

namespace App\Controller;

use App\Repository\AlumnoRepository;
use App\Repository\PreguntaRepository;
use App\Repository\ResultadoExamenRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ExamenController extends AbstractController {

    private const NUM_PREGUNTAS = 5;

    public function __construct(
        private AlumnoRepository $alumnoRepository,
        private PreguntaRepository $preguntaRepository,
        private ResultadoExamenRepository $resultadoExamenRepository
    ) {}


    #[Route('/alumno/examen', name: 'examen_realizar', methods: ['GET'])]
    public function realizar(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $preguntas = $this->preguntaRepository->preguntasAleatorias(self::NUM_PREGUNTAS);
        if (empty($preguntas)) {
            return $this->redirectToRoute('alumno_dashboard', ['error' => 'sinPreguntas']);
        }

        return $this->render('alumno/examen.html.twig', [
            'preguntas' => $preguntas,
        ]);
    }


    #[Route('/alumno/examen/corregir', name: 'examen_corregir', methods: ['POST'])]
    public function corregir(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        $idsPreguntas = $request->request->all('preguntas');

        $respuestas = $request->request->all('respuesta');

        if (empty($idsPreguntas)) {
            return $this->redirectToRoute('examen_realizar');
        }

        $aciertos = 0;
        $total = count($idsPreguntas);
        foreach ($idsPreguntas as $idPregunta) {
            $pregunta = $this->preguntaRepository->preguntaGetById($idPregunta);
            if (!$pregunta) {
                continue;
            }
            $marcada = $respuestas[$idPregunta] ?? null;
            if ($marcada !== null && $marcada === $pregunta->getRespuestaCorrecta()) {
                $aciertos++;
            }
        }

        $nota = $total > 0 ? round(($aciertos / $total) * 10, 2) : 0.0;

        $this->resultadoExamenRepository->guardar($alumno, $aciertos, $total, $nota);

        return $this->render('alumno/examen-resultado.html.twig', [
            'aciertos' => $aciertos,
            'total' => $total,
            'nota' => $nota,
        ]);
    }


    #[Route('/alumno/examen/resultados', name: 'examen_resultados', methods: ['GET'])]
    public function resultados(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        return $this->render('alumno/examen-resultados.html.twig', [
            'resultados' => $this->resultadoExamenRepository->resultadosByAlumno($alumno),
        ]);
    }
}

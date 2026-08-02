<?php

namespace App\Controller;

use App\Repository\PracticaRepository;
use App\Repository\AlumnoRepository;
use App\Repository\ProfesorRepository;
use App\Repository\CocheRepository;
use App\Repository\CompraBonoRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PracticasController extends AbstractController {

    public function __construct(
        private PracticaRepository $practicaRepository,
        private AlumnoRepository $alumnoRepository,
        private ProfesorRepository $profesorRepository,
        private CocheRepository $cocheRepository,
        private CompraBonoRepository $compraBonoRepository
    ) {}


    #[Route('/alumno/solicitar', name: 'alumno_solicitar', methods: ['GET'])]
    public function solicitar(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        $compraBono = $this->compraBonoRepository->compraBonoByAlumno($alumno);
        if (!$compraBono) {
            return $this->redirectToRoute('alumno_dashboard', ['error'=>'noBonos']);
        }

        return $this->render('alumno/reservar-practica.html.twig', [
            'practicasRestantes' => $compraBono->getPracticasRestantes(),
        ]);
    }

    #[Route('/alumno/reservar', name: 'alumno_reservar', methods: ['POST'])]
    public function reservar(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $alumno = $this->alumnoRepository->alumnoGetById($idAlumno);

        $compraBono = $this->compraBonoRepository->compraBonoByAlumno($alumno);
        if (!$compraBono) {
            return $this->redirectToRoute('alumno_dashboard', ['error'=>'noBonos']);
        }

        $dia = \DateTime::createFromFormat('Y-m-d', $request->request->get('dia'));
        $hora = \DateTime::createFromFormat('H:i', $request->request->get('hora'));
        if (!$dia || !$hora) {
            return $this->redirectToRoute('alumno_solicitar', ['error'=>'datos']);
        }

        if (!$this->practicaRepository->hayHuecoAlumno($alumno, $dia, $hora)) {
            return $this->redirectToRoute('alumno_solicitar', ['error'=>'hueco']);
        }

        $practica = $this->practicaRepository->addPractica($alumno, $dia, $hora);
        if (!$practica) {
            return $this->redirectToRoute('alumno_solicitar', ['error'=>'add']);
        }

        $compraBono->setPracticasRestantes($compraBono->getPracticasRestantes() - 1);
        $this->compraBonoRepository->save($compraBono, true);

        return $this->redirectToRoute('alumno_dashboard');
    }


    #[Route('/alumno/practica/{id}/editar', name: 'alumno_practica_editar', methods: ['GET'])]
    public function editarForm(Request $request, int $id): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $practica = $this->practicaRepository->practicaGetById($id);
        if (!$practica || $practica->getAlumno()->getIdAlumno() !== $idAlumno) {
            return $this->redirectToRoute('alumno_dashboard');
        }

        if ($practica->getDia()->format('Y-m-d') < (new \DateTime())->format('Y-m-d')) {
            return $this->redirectToRoute('alumno_dashboard', ['error'=>'pasada']);
        }

        return $this->render('alumno/editar-practica.html.twig', [
            'practica' => $practica,
        ]);
    }

    #[Route('/alumno/practica/{id}/editar', name: 'alumno_practica_editar_post', methods: ['POST'])]
    public function editar(Request $request, int $id): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $practica = $this->practicaRepository->practicaGetById($id);
        if (!$practica || $practica->getAlumno()->getIdAlumno() !== $idAlumno) {
            return $this->redirectToRoute('alumno_dashboard');
        }

        $dia = \DateTime::createFromFormat('Y-m-d', $request->request->get('dia'));
        $hora = \DateTime::createFromFormat('H:i', $request->request->get('hora'));
        if (!$dia || !$hora) {
            return $this->redirectToRoute('alumno_practica_editar', ['id'=>$id, 'error'=>'datos']);
        }

        if (!$this->practicaRepository->hayHuecoAlumno($alumno = $this->alumnoRepository->alumnoGetById($idAlumno), $dia, $hora)) {
            return $this->redirectToRoute('alumno_practica_editar', ['id'=>$id, 'error'=>'hueco']);
        }

        $resultado = $this->practicaRepository->practicaEdit($practica, $dia, $hora);
        if (!$resultado) {
            return $this->redirectToRoute('alumno_practica_editar', ['id'=>$id, 'error'=>'edit']);
        }

        return $this->redirectToRoute('alumno_dashboard');
    }


    #[Route('/profesor/practicas-sin-asignar', name: 'practicas_sin_asignar', methods: ['GET'])]
    public function practicasSinAsignar(Request $request): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        $practicas = $this->practicaRepository->practicasNoAsignadas();

        return $this->render('profesor/practicas-sin-asignar.html.twig', [
            'practicas' => $practicas,
        ]);
    }

    #[Route('/profesor/asignar/{id}', name: 'asignar', methods: ['GET'])]
    public function asignarForm(Request $request, int $id): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        $practica = $this->practicaRepository->practicaGetById($id);
        if (!$practica) {
            return $this->redirectToRoute('practicas_sin_asignar');
        }

        return $this->render('profesor/asignar.html.twig', [
            'practica' => $practica,
            'coches' => $this->cocheRepository->cochesGetAllActivos(),
        ]);
    }

    #[Route('/profesor/adjudicar', name: 'adjudicar', methods: ['POST'])]
    public function adjudicar(Request $request): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        $idPractica = $request->request->get('id_practica');
        $practica = $this->practicaRepository->practicaGetById($idPractica);
        if (!$practica) {
            return $this->redirectToRoute('practicas_sin_asignar');
        }

        $profesor = $this->profesorRepository->profesorGetById($idProfesor);

        $dia = \DateTime::createFromFormat('Y-m-d', $request->request->get('dia'));
        $hora = \DateTime::createFromFormat('H:i', $request->request->get('hora'));
        if (!$dia || !$hora) {
            return $this->redirectToRoute('asignar', ['id'=>$idPractica, 'error'=>'datos']);
        }

        $alumno = $practica->getAlumno();
        if (!$this->practicaRepository->hayHuecoAlumnoExcluyendo($alumno, $dia, $hora, $practica->getIdPractica())) {
            return $this->redirectToRoute('asignar', ['id'=>$idPractica, 'error'=>'huecoAlumno']);
        }

        if (!$this->practicaRepository->hayHuecoProfesor($profesor, $dia, $hora)) {
            return $this->redirectToRoute('asignar', ['id'=>$idPractica, 'error'=>'huecoProfesor']);
        }

        $coche = $this->cocheRepository->getCocheByMatricula($request->request->get('matricula'));
        if (!$coche) {
            return $this->redirectToRoute('asignar', ['id'=>$idPractica, 'error'=>'setCoche']);
        }
        if (!$this->practicaRepository->hayHuecoCoche($coche, $dia, $hora)) {
            return $this->redirectToRoute('asignar', ['id'=>$idPractica, 'error'=>'cocheDisponible']);
        }

        $practica->setCoche($coche)->setProfesor($profesor);
        $resultado = $this->practicaRepository->practicaEdit($practica, $dia, $hora);
        if (!$resultado) {
            return $this->redirectToRoute('asignar', ['id'=>$idPractica, 'error'=>'practicaEdit']);
        }

        return $this->redirectToRoute('profesor_dashboard');
    }


    #[Route('/profesor/practicas-pasadas', name: 'practicas_pasadas', methods: ['GET'])]
    public function practicasPasadas(Request $request): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        date_default_timezone_set('Europe/Madrid');
        $hoy = (new \DateTime())->format('Y-m-d');
        $practicas = $this->practicaRepository->getPracticasProfesor($idProfesor, '2000-01-01', $hoy);

        return $this->render('profesor/practicas-pasadas.html.twig', [
            'practicas' => $practicas,
        ]);
    }
}

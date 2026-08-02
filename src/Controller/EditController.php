<?php

namespace App\Controller;

use App\Repository\AlumnoRepository;
use App\Repository\ProfesorRepository;
use App\Repository\DuenoRepository;
use App\Service\Foto;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EditController extends AbstractController {

    public function __construct(
        private AlumnoRepository $alumnoRepository,
        private ProfesorRepository $profesorRepository,
        private DuenoRepository $duenoRepository
    ) {}


    #[Route('/alumno/perfil/editar', name: 'alumno_perfil_editar', methods: ['POST'])]
    public function alumno(Request $request): Response {
        $idAlumno = $request->getSession()->get('id_alumno');
        if (!$idAlumno) {
            return $this->redirectToRoute('login_form');
        }

        $foto = $request->files->get('foto');
        if (!$foto) {
            $rutaWeb = $this->alumnoRepository->alumnoGetById($idAlumno)->getFoto();
        } else {
            $rutaWeb = Foto::guardar($foto, 'files', $this->getParameter('kernel.project_dir'));
            if ($rutaWeb === null) {
                return $this->redirectToRoute('alumno_perfil', ['error'=>'foto']);
            }
        }

        $alumno = $this->alumnoRepository->alumnoEdit(
            $request->request->get('nombrePerfil'),
            $request->request->get('primerApellidoPerfil'),
            $request->request->get('segundoApellidoPerfil'),
            $request->request->get('emailPerfil'),
            $request->request->get('telefonoPerfil'),
            $request->request->get('direccionPerfil'),
            $rutaWeb,
            $request->request->get('passwordPerfil'),
            $idAlumno
        );
        if (!$alumno) {
            return $this->redirectToRoute('alumno_perfil', ['error'=>'edit']);
        }

        return $this->redirectToRoute('alumno_dashboard');
    }


    #[Route('/profesor/perfil/editar', name: 'profesor_perfil_editar', methods: ['POST'])]
    public function editarProfesorProfesor(Request $request): Response {
        $idProfesor = $request->getSession()->get('id_profesor');
        if (!$idProfesor) {
            return $this->redirectToRoute('login_profesor_form');
        }

        $profesor = $this->profesorRepository->profesorEdit(
            $request->request->get('nombreProfesor'),
            $request->request->get('primerApellidoProfesor'),
            $request->request->get('segundoApellidoProfesor'),
            $request->request->get('emailProfesor'),
            $request->request->get('telefonoProfesor'),
            $request->request->get('passwordProfesor'),
            $idProfesor
        );
        if (!$profesor) {
            return $this->redirectToRoute('profesor_perfil', ['error'=>'edit']);
        }

        return $this->redirectToRoute('profesor_dashboard');
    }


    #[Route('/dueno/perfil/editar', name: 'dueno_perfil_editar', methods: ['POST'])]
    public function editarDueno(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $dueno = $this->duenoRepository->duenoEdit(
            $request->request->get('nombreDueno'),
            $request->request->get('primerApellidoDueno'),
            $request->request->get('segundoApellidoDueno'),
            $request->request->get('emailDueno'),
            $request->request->get('telefonoDueno'),
            $request->request->get('passwordDueno'),
            $idDueno
        );
        if (!$dueno) {
            return $this->redirectToRoute('dueno_perfil', ['error'=>'edit']);
        }

        return $this->redirectToRoute('dueno_dashboard');
    }


    #[Route('/dueno/profesores/editar', name: 'dueno_profesor_editar', methods: ['POST'])]
    public function editarProfesorDuenos(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $profesor = $this->profesorRepository->profesorEdit(
            $request->request->get('nombreProfesor'),
            $request->request->get('primerApellidoProfesor'),
            $request->request->get('segundoApellidoProfesor'),
            $request->request->get('emailProfesor'),
            $request->request->get('telefonoProfesor'),
            $request->request->get('passwordProfesor'),
            $request->query->get('id')
        );
        if (!$profesor) {
            return $this->redirectToRoute('dueno_profesores', ['error'=>'edit']);
        }

        return $this->redirectToRoute('dueno_profesores');
    }

    #[Route('/dueno/profesores/darbaja', name: 'dueno_profesor_darbaja', methods: ['GET'])]
    public function profesorDarBaja(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $profesor = $this->profesorRepository->profesorDarBaja($request->query->get('id'));
        if (!$profesor) {
            return $this->redirectToRoute('dueno_profesores', ['error'=>'darBaja']);
        }

        return $this->redirectToRoute('dueno_profesores');
    }

    #[Route('/dueno/profesores/daralta', name: 'dueno_profesor_daralta', methods: ['GET'])]
    public function profesorDarAlta(Request $request): Response {
        $idDueno = $request->getSession()->get('id_dueno');
        if (!$idDueno) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $profesor = $this->profesorRepository->profesorDarAlta($request->query->get('id'));
        if (!$profesor) {
            return $this->redirectToRoute('dueno_profesores', ['error'=>'darAlta']);
        }

        return $this->redirectToRoute('dueno_profesores');
    }
}

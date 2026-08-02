<?php

namespace App\Controller;

use App\Repository\AlumnoRepository;
use App\Repository\ProfesorRepository;
use App\Repository\DuenoRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AuthController extends AbstractController {

    public function __construct(
        private AlumnoRepository $alumnoRepository,
        private ProfesorRepository $profesorRepository,
        private DuenoRepository $duenoRepository
    ) {}

    #[Route('/login', name: 'login_form', methods: ['GET'])]
    public function loginForm(): Response {
        return $this->render('auth/login.html.twig');
    }

    #[Route('/login-profesor', name: 'login_profesor_form', methods: ['GET'])]
    public function loginProfesorForm(): Response {
        return $this->render('auth/login_profesor.html.twig');
    }

    #[Route('/login-dueno', name: 'login_dueno_form', methods: ['GET'])]
    public function loginDuenoForm(): Response {
        return $this->render('auth/login_dueno.html.twig');
    }

    #[Route('/registro', name: 'registro_form', methods: ['GET'])]
    public function registroForm(): Response {
        return $this->render('registro.html.twig');
    }


    #[Route('/login', name: 'login', methods: ['POST'])]
    public function login(Request $request): Response {
        $email = $request->request->get('email');
        $password = $request->request->get('password');

        if (empty($email) || empty($password)) {
            return $this->redirectToRoute('login_form', ['error'=>'true']);
        }

        $alumno = $this->alumnoRepository->alumnoValidate($email, $password);
        if (!$alumno) {
            return $this->redirectToRoute('login_form', ['error'=>'true']);
        }

        $request->getSession()->clear();
        $request->getSession()->set('id_alumno', $alumno->getIdAlumno());

        return $this->redirectToRoute('alumno_dashboard');
    }

    #[Route('/login-profesor', name:'login-profesor', methods:['POST'])]
    public function loginProfesor(Request $request): Response {
        $email = $request->request->get('email');
        $password = $request->request->get('password');

        if (empty($email) || empty($password)) {
            return $this->redirectToRoute('login_profesor_form', ['error'=>'true']);
        }

        $profesor = $this->profesorRepository->profesorValidate($email, $password);
        if (!$profesor || !$profesor->isActivo()) {
            return $this->redirectToRoute('login_profesor_form', ['error'=>'true']);
        }

        $request->getSession()->clear();
        $request->getSession()->set('id_profesor', $profesor->getIdProfesor());

        return $this->redirectToRoute('profesor_dashboard');
    }

    #[Route('/login-dueno', name:'login-dueno', methods: ['POST'])]
    public function loginDueno(Request $request): Response {
        $email = $request->request->get('email');
        $password = $request->request->get('password');

        if (empty($email) || empty($password)) {
            return $this->redirectToRoute('login_dueno_form', ['error'=>'true']);
        }

        $dueno = $this->duenoRepository->duenoValidate($email, $password);
        if (!$dueno) {
            return $this->redirectToRoute('login_dueno_form', ['error'=>'true']);
        }

        $request->getSession()->clear();
        $request->getSession()->set('id_dueno', $dueno->getIdDueno());

        return $this->redirectToRoute('dueno_dashboard');
    }


    #[Route('/register', name:'register', methods: ['POST'])]
    public function register(Request $request): Response {
        $nombre = $request->request->get('nombreRegistro');
        $primerApellido = $request->request->get('primerApellidoRegistro');
        $segundoApellido = $request->request->get('segundoApellidoRegistro');
        $email = $request->request->get('emailRegistro');
        $telefono = $request->request->get('telefonoRegistro');
        $password = $request->request->get('passwordRegistro');
        $passwordConfirm = $request->request->get('passwordConfirm');

        if (empty($nombre) || empty($primerApellido) || empty($segundoApellido)
            || empty($email) || empty($telefono) || empty($password)) {
            return $this->redirectToRoute('registro_form', ['error'=>'true']);
        }

        if ($password !== $passwordConfirm) {
            return $this->redirectToRoute('registro_form', ['error'=>'true']);
        }

        $alumno = $this->alumnoRepository->alumnoAdd(
            $nombre, $primerApellido, $segundoApellido, $email, $telefono, $password
        );

        if (!$alumno) {
            return $this->redirectToRoute('registro_form', ['error'=>'true']);
        }
        return $this->redirectToRoute('login_form');
    }


    #[Route('/register-profesor', name:'register-profesor', methods: ['POST'])]
    public function registerProfesor(Request $request): Response {
        if (!$request->getSession()->get('id_dueno')) {
            return $this->redirectToRoute('login_dueno_form');
        }

        $email = $request->request->get('emailProfesor');
        $password = $request->request->get('passwordProfesor');

        if (empty($email) || empty($password)) {
            return $this->redirectToRoute('dueno_profesores', ['error'=>'true']);
        }

        $profesor = $this->profesorRepository->profesorAdd(
            $request->request->get('nombreProfesor'),
            $request->request->get('primerApellidoProfesor'),
            $request->request->get('segundoApellidoProfesor'),
            $email,
            $request->request->get('telefonoProfesor'),
            $password
        );

        if (!$profesor) {
            return $this->redirectToRoute('dueno_profesores', ['error'=>'true']);
        }

        return $this->redirectToRoute('dueno_profesores');
    }


    #[Route('/logout', name: 'logout', methods: ['GET'])]
    public function logout(Request $request): Response {
        $request->getSession()->clear();
        return $this->redirectToRoute('home');
    }
}

# Autoescuela Junior

Aplicación web de gestión integral para una autoescuela, desarrollada con **Symfony 7.4** y **Doctrine ORM**. Permite a los alumnos comprar bonos y reservar clases prácticas, a los profesores adjudicarse esas clases y redactar informes, y al dueño administrar la flota, el personal y los ingresos.

Proyecto final de la asignatura **Desarrollo Web**.

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Symfony](https://img.shields.io/badge/Symfony-7.4-000000?logo=symfony&logoColor=white)
![Doctrine](https://img.shields.io/badge/Doctrine-ORM%203-FC6A31)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)
![Licencia](https://img.shields.io/badge/licencia-MIT-green)

---

## Índice

- [Funcionalidades](#funcionalidades)
- [Stack técnico](#stack-técnico)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Cuentas de prueba](#cuentas-de-prueba)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Modelo de datos](#modelo-de-datos)
- [Decisiones de implementación](#decisiones-de-implementación)
- [Limitaciones conocidas](#limitaciones-conocidas)
- [Licencia](#licencia)

---

## Funcionalidades

La aplicación tiene tres perfiles de usuario, cada uno con su propio acceso y su propio panel.

### Alumno

- **Registro y acceso** propios desde la web pública.
- **Calendario semanal** de sus prácticas, con navegación entre semanas.
- **Compra de bonos**: catálogo de bonos, carrito, y pago contra una tarjeta registrada con saldo.
- **Métodos de pago**: alta de tarjetas, recarga de saldo y baja. Los datos sensibles de la tarjeta se guardan cifrados.
- **Reserva de prácticas** consumiendo las clases restantes de sus bonos, con control de solapamientos (no puede tener dos prácticas a la misma hora) y bloqueo de domingos.
- **Edición** de una práctica ya reservada mientras no haya pasado.
- **Consulta del informe** que el profesor redacta tras cada clase.
- **Examen teórico de prueba**: test aleatorio de 5 preguntas con corrección automática, nota sobre 10 e histórico de resultados.

### Profesor

- **Calendario semanal** con las prácticas que tiene asignadas.
- **Prácticas sin asignar**: listado de las solicitudes de alumnos que aún no tienen profesor.
- **Adjudicación** de una práctica eligiendo vehículo, día y hora, validando en el momento que el alumno, el profesor y el coche estén libres.
- **Informes de prácticas**: creación y edición, con puntuación (0-10), comentarios y foto opcional.
- **Edición de su perfil**.

### Dueño

- **Panel de administración** con número de profesores, alumnos, vehículos e ingresos del mes en curso.
- **Gestión de profesores**: alta, baja y reactivación (un profesor de baja no puede iniciar sesión).
- **Gestión de la flota**: alta de vehículos con foto, edición, ficha con el total de prácticas realizadas, y baja/alta lógica.
- **Calendario global** de todas las prácticas de la autoescuela, con detalle de cada una.
- **Informe de compras** agregado por mes y por alumno (bonos, prácticas e importe).
- **Informe de uso por vehículo**: calendario semanal de ocupación de un coche concreto.

---

## Stack técnico

| Área | Tecnología |
|---|---|
| Framework | Symfony 7.4 |
| Lenguaje | PHP 8.2+ |
| ORM | Doctrine ORM 3 + Doctrine Migrations |
| Base de datos | MySQL / MariaDB |
| Plantillas | Twig |
| Frontend | HTML5, CSS3 y JavaScript sin framework |
| Servidor local | MAMP / XAMPP (Apache + MySQL) |

No se usa ningún framework de CSS: `public/css/styles.css` está escrito a mano (~1.600 líneas).

---

## Requisitos

- **PHP 8.2 o superior** con las extensiones `ctype`, `iconv`, `openssl` y `pdo_mysql`.
- **MySQL 5.7+ o MariaDB 10.4+**.
- **[Composer](https://getcomposer.org/)**.
- **MAMP** o **XAMPP** (o cualquier Apache/Nginx, o el servidor embebido de PHP).

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/<tu-usuario>/autoescuela-junior.git
cd autoescuela-junior
```

### 2. Instalar dependencias

La carpeta `vendor/` no está versionada, así que hay que instalarla:

```bash
composer install
```

> En Windows con XAMPP/MAMP, si `php` no está en el PATH puedes llamarlo con la ruta completa, por ejemplo:
> `C:\xampp\php\php.exe C:\ruta\a\composer.phar install`

### 3. Arrancar MySQL y crear la base de datos

Arranca **Apache** y **MySQL** desde el panel de control de MAMP/XAMPP e importa el volcado, que ya crea la base de datos `practica` y la rellena con datos de ejemplo:

```bash
mysql -u root -P 3307 < practica.sql
```

O bien, desde **phpMyAdmin**: pestaña *Importar* → seleccionar `practica.sql` → *Continuar*.

### 4. Configurar la conexión

El archivo `.env` viene preparado para MAMP con esta configuración:

```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3307/practica?serverVersion=8.0&charset=utf8mb4"
```

**Ajusta el puerto a tu instalación.** Es el error más habitual al levantar el proyecto:

| Entorno | Puerto MySQL habitual |
|---|---|
| MAMP en Windows | `3306` |
| MAMP en macOS | `8889` |
| XAMPP | `3306` |
| Este proyecto (por defecto) | `3307` |

Si tu usuario o contraseña de MySQL son distintos, **no edites `.env`**: crea un archivo `.env.local` (que está en el `.gitignore`) y sobrescribe ahí lo que necesites:

```dotenv
DATABASE_URL="mysql://root:tu_password@127.0.0.1:3306/practica?serverVersion=8.0&charset=utf8mb4"
```

### 5. Levantar la aplicación

La forma más rápida, con el servidor embebido de PHP:

```bash
php -S 127.0.0.1:8000 -t public public/_dev_router.php
```

Y abrir <http://127.0.0.1:8000>.

Si prefieres servirla con el Apache de MAMP/XAMPP, apunta el *DocumentRoot* del virtual host a la carpeta **`public/`** del proyecto (nunca a la raíz, o quedarían expuestos `.env`, `config/` y `src/`).

---

## Cuentas de prueba

El volcado `practica.sql` incluye estas cuentas ya creadas:

| Perfil | Acceso | Email | Contraseña |
|---|---|---|---|
| Alumno | `/login` | `alumno@gmail.com` | `alumno1234` |
| Alumno | `/login` | `alumno2@gmail.com` | `alumno1234` |
| Profesor | `/login-profesor` | `profesor@gmail.com` | `profesor1234` |
| Dueño | `/login-dueno` | `dueno@gmail.com` | `dueno1234` |

> Los profesores `profesor2@gmail.com` y `profesor3@gmail.com` existen pero están **dados de baja** a propósito, para poder probar que un profesor inactivo no puede entrar.

Son datos de demostración inventados. Las tarjetas de ejemplo usan números de test estándar (Visa/Mastercard de pruebas), no son tarjetas reales.

---

## Estructura del proyecto

```
.
├── config/              Configuración de Symfony y de los bundles
├── migrations/          Migraciones de Doctrine
├── public/              Raíz web (DocumentRoot)
│   ├── css/styles.css   Hoja de estilos completa, escrita a mano
│   ├── img/             Fotos del catálogo de vehículos
│   ├── files/           Subidas de usuarios (no versionado)
│   └── index.php        Front controller
├── src/
│   ├── Controller/      12 controladores, agrupados por área funcional
│   ├── Entity/          11 entidades Doctrine
│   ├── Repository/      Consultas DQL y operaciones de persistencia
│   └── Service/         Crypto (cifrado de tarjetas) y Foto (subida de imágenes)
├── templates/           48 plantillas Twig
│   ├── alumno/  dueno/  profesor/  auth/
│   └── partials/        Cabecera, pie y barras laterales por rol
├── esquemaEER.mwb       Modelo entidad-relación (MySQL Workbench)
└── practica.sql         Volcado con estructura y datos de ejemplo
```

---

## Modelo de datos

```mermaid
erDiagram
    ALUMNO   ||--o{ PRACTICA     : reserva
    ALUMNO   ||--o{ TARJETA      : registra
    ALUMNO   ||--o{ COMPRA_BONO  : compra
    ALUMNO   ||--o{ RESULTADO_EXAMEN : realiza
    BONO     ||--o{ COMPRA_BONO  : "se vende en"
    PROFESOR ||--o{ PRACTICA     : imparte
    COCHE    ||--o{ PRACTICA     : "se usa en"
    PRACTICA ||--o| INFORME      : genera
    DUENO    {
        int id_dueno PK
    }
    PREGUNTA {
        int id_pregunta PK
    }
```

El modelo completo está en `esquemaEER.mwb`, abrible con MySQL Workbench.

Notas sobre el diseño:

- **`compras_bonos`** hace de carrito y de histórico a la vez: mientras `comprado = 0` la fila es una línea del carrito; al pagar pasa a `1` y se fija `fecha_compra`. El campo `practicas_restantes` va decreciendo según el alumno reserva clases, consumiendo primero los bonos más antiguos.
- Las bajas de **profesores**, **vehículos** y **tarjetas** son lógicas (`activo` / `activa`), nunca borrados físicos, para no perder el histórico de prácticas y compras.
- Una **práctica** puede existir sin profesor ni coche: así es como el alumno solicita una clase que después un profesor se adjudica.

---

## Decisiones de implementación

**Autenticación propia con sesiones.** El proyecto no usa el componente Security de Symfony: la validación se hace contra tres tablas distintas (`alumnos`, `profesores`, `duenos`) y el identificador se guarda en la sesión (`id_alumno`, `id_profesor`, `id_dueno`). Cada acción protegida comprueba su clave de sesión y, cuando toca, que el recurso pertenezca al usuario. Las contraseñas se guardan con `password_hash()` (bcrypt).

**Cifrado de datos de tarjetas.** El número, la caducidad y el CVV se guardan cifrados con AES-256-CBC (`src/Service/Crypto.php`). La clave se deriva con SHA-256 a partir de `ENCRYPTION_KEY`, y el IV aleatorio se antepone al texto cifrado. En la interfaz solo se muestran los cuatro últimos dígitos.

**Subida de imágenes validada en servidor.** `src/Service/Foto.php` comprueba la extensión contra una lista blanca y además el tipo MIME real del archivo, para que no se pueda escribir código ejecutable dentro de `public/`.

**Sin JavaScript de framework.** Los calendarios semanales se calculan en PHP en el controlador y se pintan con Twig. El único JS son unas validaciones de formulario en línea.

---

## Limitaciones conocidas

Este proyecto es un trabajo académico. Estas cosas están identificadas y **no** resueltas:

- **No hay tokens CSRF** en los formularios. Están escritos en HTML plano y no se validan con `csrf_token()`.
- **El chat es una maqueta visual**, no tiene backend. Está marcado como tal dentro de la propia pantalla.
- **El formulario de contacto** no envía nada: no tiene `action` ni destinatario.
- **La sesión no se regenera** al iniciar sesión (solo se limpia), lo que deja la puerta abierta a *session fixation*.
- **No hay tests**. La carpeta `tests/` solo contiene el `bootstrap.php` del esqueleto.
- **AssetMapper, Stimulus y Turbo** vienen instalados del esqueleto de Symfony pero no se usan: `base.html.twig` nunca llama a `importmap()`.
- **`compose.yaml`** define un servicio de PostgreSQL heredado del esqueleto; la aplicación usa MySQL.
- Una práctica cancelada no devuelve la clase al bono, porque no existe la opción de cancelar (solo de editar).
- El listado de "prácticas pasadas" del profesor incluye las de hoy aunque aún no hayan ocurrido.

---

## Licencia

Distribuido bajo licencia MIT. Consulta el archivo [LICENSE](LICENSE).

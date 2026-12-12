# 📘 Plantilla de Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  
> **Instrucciones:** Sustituye los textos entre corchetes `[COMPLETAR AQUÍ]` con la información específica de tu sitio web.

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** `[Plataforma de Prevención del Acoso Escolar]`
* **Institución:** `[CBTis 49]`

* **Equipo de Desarrollo / Autores:**
  * `[Leonel Alejandro Martinez Arroyo - Rol: Líder de Proyecto ]`

* **Grupo y Turno:** `[5º Semestre - Grupo F]`
* **Profesor(a):** `[Dunia Luna Martinez]`
* **Enlace al Repositorio en GitHub:** `[https://github.com/LeoMTZ67/proyecto_WEB_LAMA_infinity.git]`
* **Enlace al Sitio Web Publicado:** `[http://martinez-arroyo.great-site.net/]`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
`[Es un sitio web sobre la prevencion del bullying donde se explican temas sobre ¿Que es el bullying?, problematicas, mitos y realidades del bullying, señales cuando alguien sufre bullying, que hacer en caso de ser testigo o el afectado y viene una encuenta anonima para crear una tabla y y una grafica sobre casos del bullying dentro del cbtis]`

### 2.2 Problema que resuelve
* `[Punto 1 - Bajar la tasa de bullying en el cbtis 49]`
* `[Punto 2 - Crear conciencia en las personas.]`
* `[Punto 3 - Que las personas no tengan miedo al contar casos como esos.]`

### 2.3 Público Objetivo
1. **Estudiantes de 12 a 18 años:**
2. **Docentes y Orientadores:**

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

| Capa / Herramienta | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :--- | :--- | :--- | :--- |
| **Frontend** | HTML5, CSS3 y PHP (vistas) | HTML5 / CSS3 | Estructura de la página principal y la encuesta, estilos visuales y diseño adaptable |
| **Backend** | PHP | PHP 8.2.x | Generación de tokens CSRF, validación de respuestas, protección antispam e inserción segura en BD |
| **Base de Datos** | MySQL / MariaDB | MySQL 8.x / MariaDB 10.x | Almacenamiento anónimo de las 12 respuestas por envío en la tabla `respuestas` |
| **Servidor Local** | XAMPP (Apache + MySQL + PHP) | XAMPP con PHP 8.2.12 | Entorno local en Windows para desarrollar y probar el sitio antes de subirlo |
| **Hosting Remoto** | InfinityFree | Plan gratuito / hosting web PHP | Publicación del sitio en producción (`martinez-arroyo.great-site.net`) |
| **Gestión BD Remota** | phpMyAdmin | phpMyAdmin (incluido en hosting) | Administración de la base de datos remota y revisión de registros guardados |
| **Transferencia FTP** | FileZilla | FileZilla Client (última estable) | Subida y actualización de archivos y carpetas hacia `/htdocs` en el servidor |
| **Control de Versiones** | Git y GitHub | Git 2.4x+ / GitHub | Historial de cambios del código y respaldo remoto excluyendo `config.php` vía `.gitignore` |
| **Editor de Código** | Visual Studio Code | VS Code (última estable) | Edición de archivos HTML, CSS, PHP, `.htaccess` y `.gitignore`, y uso de terminal |

---

## 📂 4. Estructura de Directorios del Proyecto

```text
mi_proyecto_web/
├── css/
│   └── estilos.css           # Estilos visuales y diseño responsivo
├── img/                      # Recursos gráficos optimizados (WebP / JPG)
│   ├── advertencia.jpeg
│   └── consecuencias_bullying.jpeg
|   └── imagenes.jpeg
├── config.php                    # Conexión PDO segura a la base de datos MySQL
├── formulario.php              # Formulario y procesador POST de datos
├── guardar.php
├── index.php                 # Página de inicio / Pantalla principal
├── respuestas.sql                # Script de creación de tablas para phpMyAdmin
└── README.md                 # Documentación técnica oficial del proyecto
```

### Descripción de Archivos Clave:
* **`index.php`**: 
* **`config.php`**: 
* **`formulario.php`**:
* **`guardar.php`**: 
* **`respuestas.sql`**: 

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone [https://github.com/LeoMTZ67/proyecto_WEB_LAMA_infinity.git]
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `respuestas.sql`.
4. **Verificar `config.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'proyecto-web-bullying-lh';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/proyecto_WEB_LAMA/index.html`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `config.php` para Producción:**
   ```php
   $host     = "sql202.infinityfree.com";
   $dbname   = "if0_43409057_proyecto_web";
   $user     = "if0_43409057";
   $password = "*******";
   ```
3. **Subir por FTP en FileZilla:**
   * Conectar con Servidor FTP (`ftpupload.net`), Usuario (`epiz_XXXX`), Puerto 21.
   * Transferir todos los archivos locales dentro de la carpeta pública **`htdocs`**.
   * Confirmar que el archivo inicial sea `index.php`.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `respuestas`
CREATE TABLE `respuestas` (
  `id` int(11) NOT NULL,
  `pregunta1` varchar(5) NOT NULL,
  `pregunta2` varchar(5) NOT NULL,
  `pregunta3` varchar(5) NOT NULL,
  `pregunta4` varchar(5) NOT NULL,
  `pregunta5` varchar(5) NOT NULL,
  `pregunta6` varchar(5) NOT NULL,
  `pregunta7` varchar(5) NOT NULL,
  `pregunta8` varchar(5) NOT NULL,
  `pregunta9` varchar(5) NOT NULL,
  `pregunta10` varchar(5) NOT NULL,
  `pregunta11` varchar(5) NOT NULL,
  `pregunta12` varchar(5) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

### 7.2 Medidas de Seguridad
1. Bloqueo de config.php mediante .htaccess (403 Forbidden):
   Sirve para impedir que cualquier persona o bot acceda directamente a config.php desde el       navegador, protegiendo las credenciales de conexión a la base de datos.

2. Exclusión de config.php con .gitignore:
Sirve para evitar que las credenciales reales de producción se suban por accidente al repositorio de GitHub y queden expuestas en el historial o en el código público.

3. Protección contra CSRF (Cross-Site Request Forgery) con token de sesión:
Sirve para verificar que el envío de la encuesta (POST hacia guardar.php) provenga realmente de una sesión legítima abierta en tu formulario (formulario.php) y no de formularios externos maliciosos.

4. Campo trampa (Honeypot) oculto (website):
Sirve para detectar y rechazar envíos automatizados de bots que rellenan todos los campos visibles o invisibles de un formulario, mientras los usuarios reales lo dejan vacío.

5. Control de tiempo mínimo de envío (form_loaded_at):
Sirve para frenar envíos instantáneos sospechosos (en menos de 2 segundos tras cargar el formulario), reduciendo el spam automatizado.

6. Validación estricta de método HTTP y respuestas permitidas:
Sirve para exigir que guardar.php solo procese peticiones POST y que cada pregunta (pregunta1 a pregunta12) contenga únicamente valores válidos (Si o No), rechazando entradas manipuladas.

7. Consultas preparadas (prepare y bind_param) con mysqli:
Sirve para prevenir inyección SQL al separar la estructura de la consulta INSERT de los datos enviados por el usuario.

8. Escapado de salida HTML (htmlspecialchars) y anonimato de datos:
Sirve para prevenir ataques XSS (Cross-Site Scripting) al mostrar texto dinámico en HTML y garantizar la privacidad de los participantes al no guardar nombre, matrícula, correo ni IP.
---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* Puntajes generales: 95 en Rendimiento y 100 en las otras tres categorías (Accesibilidad, Prácticas recomendadas y SEO).   
First Contentful Paint (1.6 s) y Speed Index (1.6 s): La página empieza a mostrarse rápido y en menos de 3 segundos.   
Total Blocking Time (0 ms) y Cumulative Layout Shift (0): Cero bloqueos de interfaz y cero saltos visuales al cargar.   
Largest Contentful Paint (2.8 s):

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones

La primera versión del sistema de encuesta anónima sobre prevención del bullying se completó y validó de extremo a extremo, integrando una interfaz accesible, validación y protección en el servidor con PHP, almacenamiento estructurado en MySQL y despliegue en un entorno web real. Con las medidas aplicadas —como el bloqueo HTTP directo a `config.php`, la exclusión de credenciales en Git mediante `.gitignore`, la validación CSRF, el campo honeypot, el control de tiempo de envío y las consultas preparadas— el proyecto establece una base segura, trazable y mantenible para futuras iteraciones.

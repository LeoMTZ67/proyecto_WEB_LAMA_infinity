# 📘 Plantilla de Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  
> **Instrucciones:** Sustituye los textos entre corchetes `[COMPLETAR AQUÍ]` con la información específica de tu sitio web.

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** `[COMPLETAR AQUÍ: Ej. Plataforma de Prevención del Acoso Escolar]`
* **Institución:** `[COMPLETAR AQUÍ: Ej. CBTis 49]`
* **Equipo de Desarrollo / Autores:**
  * `[Alumno 1 - Rol: Líder de Proyecto / Backend]`
  * `[Alumno 2 - Rol: Frontend / UI Designer]`
  * `[Alumno 3 - Rol: Base de Datos / QA Tester]`
* **Grupo y Turno:** `[COMPLETAR AQUÍ: Ej. 5º Semestre - Grupo A]`
* **Profesor(a):** `[COMPLETAR AQUÍ]`
* **Enlace al Repositorio en GitHub:** `[Insertar enlace al repositorio de GitHub]`
* **Enlace al Sitio Web Publicado:** `[Insertar enlace del hosting de producción]`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
`[COMPLETAR AQUÍ: Escribe un párrafo de 4 a 6 líneas explicando la funcionalidad general del sitio. Ejemplo: Plataforma interactiva diseñada para concientizar a los estudiantes sobre la convivencia escolar, permitiendo a los usuarios enviar mensajes de apoyo y reportes anónimos almacenados en una base de datos segura.]`

### 2.2 Problema que resuelve
* `[COMPLETAR AQUÍ: Punto 1 - Canal digital seguro y anónimo para reportar situaciones de convivencia.]`
* `[COMPLETAR AQUÍ: Punto 2 - Difulgación de recursos informativos y de apoyo para estudiantes.]`

### 2.3 Público Objetivo
1. **Estudiantes de 12 a 18 años:** Para informarse y enviar mensajes.
2. **Docentes y Orientadores:** Para revisar las inquietudes recibidas.

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

|   Capa / Herramienta     | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :--- | :--- | :--- | :--- |
| **Frontend**             |                       |                     |                        |
| **Backend**              |                       |                     |                        |
| **Base de Datos**        |                       |                     |                        |
| **Servidor Local**       |                       |                     |                        |
| **Hosting Remoto**       |                       |                     |                        |
| **Gestión BD Remota**    |                       |                     |                        |
| **Transferencia FTP**    |                       |                     |                        |
| **Control de Versiones** |                       |                     |                        |
| **Editor de Código**     |                       |                     |                        |

---

## 📂 4. Estructura de Directorios del Proyecto

```text
mi_proyecto_web/
├── css/
│   └── estilos.css           # Estilos visuales y diseño responsivo
├── js/
│   └── validaciones.js       # Validaciones JavaScript en navegador
├── img/                      # Recursos gráficos optimizados (WebP / JPG)
│   ├── logo.png
│   └── banner.webp
├── db.php                    # Conexión PDO segura a la base de datos MySQL
├── contacto.php              # Formulario y procesador POST de datos
├── index.php                 # Página de inicio / Pantalla principal
├── schema.sql                # Script de creación de tablas para phpMyAdmin
└── README.md                 # Documentación técnica oficial del proyecto
```

### Descripción de Archivos Clave:
* **`index.php`**: 
* **`db.php`**: 
* **`contacto.php`**:
* **`schema.sql`**: 

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone [URL-DE-TU-REPOSITORIO]
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `schema.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'cbtis_web';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/tu_proyecto/index.php`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sqlXXX.infinityfree.com";
   $dbname   = "epiz_XXXX_web";
   $user     = "epiz_XXXX";
   $password = "CLAVE_ASIGNADA";
   ```
3. **Subir por FTP en FileZilla:**
   * Conectar con Servidor FTP (`ftpupload.net`), Usuario (`epiz_XXXX`), Puerto 21.
   * Transferir todos los archivos locales dentro de la carpeta pública **`htdocs`**.
   * Confirmar que el archivo inicial sea `index.php`.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `mensajes`
|    Campo  |       Tipo     |     Llave   |           Descripción            |
| :--- | :--- | :--- | :--- |
| `id`      | `INT`          | Primary Key | Autoincremental                  |
| `mensaje` | `VARCHAR(500)` | NOT NULL    | Texto ingresado por el usuario   |
| `fecha`   | `TIMESTAMP`    | DEFAULT     | Timestamp de registro automático |

### 7.2 Medidas de Seguridad
1. **Consultas Preparadas PDO:** Evitan la manipulación directa de sentencias SQL en PHP.
2. **Sanitización XSS:** Aplicación de `htmlspecialchars()` en salidas de texto.
3. **Validación Doble Capa:** HTML5 en cliente + PHP en servidor.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas Funcionales:** Verificación de envíos correctos y bloqueo de campos vacíos.
* **Auditoría Lighthouse:** Puntuación de rendimiento \(\ge 85\), carga \(< 3\) segundos e imágenes optimizadas en WebP.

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

Documentación técnica estructurada para mantener la trazabilidad, seguridad y despliegue del proyecto web.

# 📘 Plantilla de Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  
> **Instrucciones:** Sustituye los textos entre corchetes `[COMPLETAR AQUÍ]` con la información específica de tu sitio web.

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** `[hablemos del bullying]`
* **Institución:** `[CBTis 49]`
* **Equipo de Desarrollo / Autores:**
  * `[Alumno 1 - Rol: Evelyn Naomi Zavala Meza]`
  * `[Alumno 2 - Rol: Angela Paola Rivera Lumbreras]`
  * `[Alumno 3 - Rol: Monserrat Lemus Ramirez]`
* **Grupo y Turno:** `[ 5º Semestre - Grupo F]`
* **Profesor(a):** `[Dunia Luna Martinez]`
* **Enlace al Repositorio en GitHub:** `[https://github.com/Angela-rivera18/prevencion_bullying.gitI]`
* **Enlace al Sitio Web Publicado:** `[Insertar enlace del hosting de producción]`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
`[Hablemos del bullying es un sitio web desarrollado con la finalidad de informar y crear conciencia sobre el acoso escolar dentro de las instituciones educativas. Permite a los estudiantes conocer diferentes aspectos relacionados con el bullying y participar en una encuesta de 19 preguntas. También cuenta con un apartado para enviar mensajes anónimos, donde los usuarios pueden expresar sus experiencias o inquietudes sin proporcionar información personal. Además, incluye una sección de resultados que muestra de manera gráfica las respuestas recopiladas.]`

### 2.2 Problema que resuelve
`[* Proporciona información para identificar y comprender las diferentes formas de bullying que pueden presentarse dentro de una institución educativa.
* Ofrece un espacio para que los estudiantes puedan expresar sus experiencias e inquietudes mediante mensajes anónimos.
* Permite recopilar información sobre la percepción de los estudiantes respecto al acoso escolar.
* Presenta los resultados de las encuestas para identificar aspectos que necesitan mayor atención.
]`

### 2.3 Público Objetivo
1. Estudiantes: Pueden informarse sobre el bullying, responder encuestas y compartir mensajes anónimos.
2. Docentes y orientadores: Pueden utilizar la información recopilada para conocer las inquietudes de los estudiantes.
3. Comunidad educativa: Puede consultar información relacionada con la prevención del acoso escolar y la convivencia.

## 💻 3. Requisitos del Sistema y Stack Tecnológico

Capa / Herramienta	Tecnología / Programa	Versión	Función en el Proyecto
Frontend	HTML5 	Estándar actual	Estructura de las páginas web.
Diseño	CSS3	Estándar actual	Diseño visual y adaptación a diferentes dispositivos.
Backend	PHP	8.x recomendado	Procesamiento de formularios y conexión con la base de datos.
Base de Datos	MySQL	Compatible con el servidor	Almacenamiento de encuestas, respuestas y mensajes.
Conexión BD	PDO Integrado en PHP	Conexión y ejecución de consultas preparadas.
Servidor Local	XAMPP	Según instalación	Ejecución local de Apache, PHP y MySQL.
Hosting Remoto	InfinityFree	Servicio de hosting	Publicación del sitio web en Internet.
Gestión BD Remota	phpMyAdmin	Según hosting	Administración de la base de datos.
Transferencia FTP	FileZilla	Según instalación	Transferencia de archivos al hosting.
Control de Versiones	Git y GitHub	Según instalación	Almacenamiento y seguimiento del código.
Editor de Código	Visual Studio Code	Según instalación	Desarrollo y edición del proyecto.


## 📂 4. Estructura de Directorios del Proyecto
sitio/
│
├── estilos.css
│
├── index.php
├── encuesta.php
├── mensaje.php
├── gracias.php
├── resultados.php
│
├── includes/
│   ├── cabecera.php
│   ├── pie.php
│   ├── db.php
│   ├── datos.php
│   └── funciones.php
│
├── db/
│   ├── tablas.sql
│   └── consultas.sql
│
└── README.md

### Descripción de Archivos Clave:
* index.php: Página principal del sitio. Presenta información sobre el bullying, sus diferentes tipos y recomendaciones para prevenirlo.
* encuesta.php: Contiene el formulario de 19 preguntas sobre el bullying y procesa las respuestas de los participantes.
* mensaje.php: Permite enviar mensajes anónimos sin solicitar nombre ni correo electrónico.
* resultados.php: Presenta los resultados de las encuestas mediante porcentajes y gráficas de respuestas afirmativas y negativas.
* gracias.php: Muestra una confirmación después de enviar correctamente una encuesta o un mensaje.
* estilos.css: Contiene los estilos visuales, colores, distribución y diseño responsivo.
* includes/db.php: Configura y establece la conexión con la base de datos MySQL utilizando PDO.
* includes/datos.php: Contiene las funciones encargadas de consultar y guardar la información en la base de datos.
* includes/funciones.php: Contiene funciones de validación, limpieza de datos y protección de la información.
* includes/cabecera.php: Contiene la estructura del encabezado y el menú de navegación.
* includes/pie.php: Contiene el pie de página y enlaces de información adicional.
* db/tablas.sql: Script para crear las tablas necesarias para el funcionamiento del proyecto.
* db/consultas.sql: Contiene consultas SQL para revisar las encuestas, respuestas y mensajes almacenados.


## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone [https://github.com/Angela-rivera18/prevencion_bullying.gitI]
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `schema.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'prevencion_bullying';
   $user = 'root';
   $password = '**********';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/tu_proyecto/index.php`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sql312.infinityfree.com";
   $dbname   = "if_43417666_XXX";
   $user     = "if_43417666";
   $password = "**********";
   ```
3. **Subir por FTP en FileZilla:**
   * Conectar con Servidor FTP (`ftpupload.net`), Usuario (`epiz_XXXX`), Puerto 21.
   * Transferir todos los archivos locales dentro de la carpeta pública **`htdocs`**.
   * Confirmar que el archivo inicial sea `index.php`.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `secciones`
7.1 Esquema de la Tabla secciones
Campo       | Tipo        |Llave       |Descripción 
id          |INT          |Primary Key | Autoincremental
nombre      |VARCHAR(100) |NOT NULL    |Nombre de la categoría o sección 
descripcion |TEXT         |NULL        |Descripción opcional de la sección

### Esquema de la Tabla preguntas
Campo                   |Tipo         ||Llave       |Descripción
id                      |INT          |Primary Key  |Autoincremental
seccion_id              |INT          |Foreign Key  |Referencia al id de la tabla 
seccionestexto_pregunta |VARCHAR(255) |NOT NULL     |Enunciado de la pregunta de la encuesta

### Esquema de la Tabla participantes
Campo    |Tipo           |Llave       |Descripción
id       |INT            |Primary Key |Autoincremental
nombre   |VARCHAR(100)   |NOT NULL    |Nombre completo del participante
correo   |VARCHAR(100)   |NOT NULL    |Correo electrónico del participante
semestre |INT            |NOT NULL    |Semestre que cursa el participante

### Esquema de la Tabla encuestas
Campo           |Tipo      |Llave       |Descripción
id              |INT       |Primary Key |Autoincremental
participante_id |INT       |Foreign Key |Referencia al id de la tabla participantes
fecha           |TIMESTAMP |DEFAULT     |Timestamp de registro automático

### Esquema de la Tabla respuestas
Campo       |Tipo |Llave       |Descripción
id          |INT  |Primary Key |Autoincremental
encuesta_id |INT  |Foreign Key |Referencia al id de la tabla encuestas
pregunta_id |INT  |Foreign Key |Referencia al id de la tabla preguntas
respuesta   |TEXT |NOT NULL    |Respuesta ingresada para la pregunta

### Esquema de la Tabla mensajes_anonimos
Campo   |Tipo         |Llave       |Descripción
id      |INT          |Primary Key |Autoincremental 
mensaje |VARCHAR(500) |NOT NULL    |Texto ingresado por el usuario
fecha   |TIMESTAMP    |DEFAULT     |Timestamp de registro automático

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
El desarrollo de Hablemos del bullying permitió aplicar conocimientos de desarrollo web mediante HTML, CSS, PHP y MySQL.
El proyecto integra formularios, validaciones, almacenamiento de información y visualización de resultados, además de ofrecer un espacio para que los estudiantes puedan expresar sus inquietudes mediante mensajes anónimos.
También permitió poner en práctica la conexión entre una aplicación web y una base de datos, así como el proceso de publicación de un sitio mediante InfinityFree y FileZilla.
Finalmente, este proyecto busca contribuir a la concientización sobre el bullying y promover una convivencia escolar basada en el respeto, la empatía y la prevención.

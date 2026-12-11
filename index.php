<?php
require __DIR__ . '/includes/funciones.php';

$titulo = 'Inicio';
$pagina = 'inicio';
require __DIR__ . '/includes/cabecera.php';
?>
    <section class="portada">
        <h1>Hablemos del bullying</h1>
        <p>Una comunidad segura comienza con el respeto</p>
        <div class="botones">
            <a class="boton claro" href="encuesta.php">Contestar encuesta</a>
            <a class="boton contorno" href="mensaje.php">Enviar mensaje anónimo</a>
        </div>
    </section>

    <main class="contenedor" id="contenido">
        <section class="bloque">
            <h2>¿Qué es el bullying?</h2>
            <p class="intro">
                El bullying es el maltrato repetido e intencional de una persona hacia otra,
                en el que hay un desequilibrio de poder. No es una broma ni "cosas de la edad":
                afecta la seguridad y el bienestar de quien lo vive.
            </p>

            <div class="tarjetas">
                <article>
                    <h3>Tipos de bullying</h3>
                    <ul>
                        <li><strong>Físico:</strong> golpes, empujones o daño a las cosas de alguien.</li>
                        <li><strong>Verbal:</strong> insultos, apodos ofensivos y amenazas.</li>
                        <li><strong>Social:</strong> excluir, ignorar a propósito o difundir rumores.</li>
                        <li><strong>Cibernético:</strong> mensajes o publicaciones que humillan en redes.</li>
                    </ul>
                </article>

                <article>
                    <h3>Acoso</h3>
                    <p>
                        Cuando las agresiones se repiten para intimidar o controlar a alguien,
                        hablamos de acoso. Puede pasar en la escuela, en la calle o en redes sociales
                        (ciberacoso), con mensajes, fotos o publicaciones que humillan.
                    </p>
                </article>

                <article>
                    <h3>Cómo reportarlo</h3>
                    <p>
                        Habla con un adulto de confianza: tu familia, un docente o el orientador.
                        También puedes enviarnos un mensaje anónimo desde esta página.
                        Si ocurre en línea, guarda capturas de pantalla como evidencia.
                    </p>
                </article>
            </div>

            <div class="galeria">
                <div class="foto-contenedor">
                    <img src="bullying1.jpg" width="600" height="400" loading="lazy"
                         alt="Una niña sentada en el piso mientras otros dos niños la señalan y se burlan">
                </div>
                <div class="foto-contenedor">
                    <img src="bullying.jpg" width="600" height="400" loading="lazy"
                         alt="Un niño triste abrazando sus rodillas mientras una mano lo señala">
                </div>
            </div>
        </section>

        <section class="llamado">
            <div>
                <h2>¿Qué puedes hacer?</h2>
                <p>Participa de forma segura: contesta la encuesta o envíanos un mensaje sin dar tu nombre.</p>
            </div>
            <div class="botones">
                <a class="boton" href="encuesta.php">Contestar encuesta</a>
                <a class="boton secundario" href="mensaje.php">Mensaje anónimo</a>
            </div>
        </section>
    </main>
<?php require __DIR__ . '/includes/pie.php'; ?>

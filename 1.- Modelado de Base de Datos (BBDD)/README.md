Modelado de Base de Datos

En esta carpeta se encuentra

1. Diagrama entidad-relación de la base de datos (diagrama-bbdd.png).

2. Script SQL (script_encuestas.sql) para crear las tablas:

	- encuestas: guarda la información de cada encuesta.

	- preguntas: almacena las preguntas de cada encuesta.

	- opciones: contiene las opciones de las preguntas de tipo múltiple o única.

	- respuestas: registra los envíos completos de las encuestas.

	- detalle_respuestas: guarda las respuestas individuales por pregunta.

Relaciones y reglas de integridad:

	- ON DELETE CASCADE: se utiliza para evitar registros huérfanos.

	- ON DELETE SET NULL: se aplica a opcion_id en detalle_respuestas para que, si se elimina una opción, no se borre toda las respuesta, dejando solo ese campo en NULL.
<?php
namespace Application\PartidoPolitico\Dto\Command;
// DTO Command para eliminar un PartidoPolítico

/**
 * Comando para eliminar una entidad PartidoPolitico del sistema.
 * 
 * Este DTO contiene únicamente el identificador necesario para localizar
 * y eliminar un partido político específico de la base de datos.
 
 *
 
 */
class DeletePartidoPoliticoCommand
// Aquí definimos la propiedad necesaria para eliminar un PartidoPolitico
{
    public int $id;
    // 🔹 Constructor

    public function __construct(int $id)
    {
        $this->id = $id;
        // Aquí asignamos el ID recibido al atributo de la clase
    }
}

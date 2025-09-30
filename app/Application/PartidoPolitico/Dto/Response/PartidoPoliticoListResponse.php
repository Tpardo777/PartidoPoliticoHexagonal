<?php
namespace Application\PartidoPolitico\Dto\Response;
// DTO Response para listar múltiples PartidoPolítico

/**
 * Response para devolver un listado de entidades PartidoPolitico.
 * 
 * Este DTO encapsula un array de partidos políticos, proporcionando una
 * estructura clara para la respuesta de consultas que retornan múltiples
 * registros.
 *
 */

class PartidoPoliticoListResponse
// Aquí definimos la propiedad que contiene el array de partidos políticos
{
    //🔹 Propiedades
    public array $partidos;
    //🔹 Constructor
    public function __construct(array $partidos)
    { // Aquí asignamos el array recibido al atributo de la clase
        $this->partidos = $partidos;
    }
}

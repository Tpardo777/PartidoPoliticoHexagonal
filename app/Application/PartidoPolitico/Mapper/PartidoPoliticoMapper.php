<?php
namespace Application\PartidoPolitico\Mapper;
// Mapper para convertir entidades PartidoPolitico en DTOs de respuesta
use App\Domain\PartidoPolitico\Entity\PartidoPolitico;
// Aquí llamamos la clase PartidoPolitico
use Application\PartidoPolitico\Dto\Response\PartidoPoliticoResponse;
// Aquí llamamos la clase PartidoPoliticoResponse

/**
 * Mapper para convertir entidades PartidoPolitico en DTOs de respuesta.
 * 
 * Esta clase utilitaria se encarga de la transformación entre objetos del dominio
 * (entidades) y objetos de transferencia de datos (DTOs) utilizados en la capa
 * de aplicación. Facilita el desacoplamiento entre las capas del sistema y
 * permite que los cambios en la estructura interna de las entidades no afecten
 * directamente las respuestas de la API.
 *
 * Métodos:
 * - toResponse(): Convierte una entidad PartidoPolitico en un PartidoPoliticoResponse.
 *
 
 */


class PartidoPoliticoMapper
// Aquí definimos el método que realiza la conversión
{
    public static function toResponse(PartidoPolitico $partido, int $id = 0): PartidoPoliticoResponse
    { // Aquí mapeamos cada campo de la entidad al DTO de respuesta
        return new PartidoPoliticoResponse(
            $id, // Usamos el ID proporcionado o el de la entidad
            $partido->getNombre(),// Aquí obtenemos el nombre del partido
            $partido->getEslogan(),// Aquí obtenemos el eslogan del partido
            $partido->getPresidente(),// Aquí obtenemos el presidente del partido
            $partido->getSecretario(),// Aquí obtenemos el secretario del partido
            $partido->getTesorero(),
            $partido->getPais(),
            $partido->getNumPresidentes(),
            $partido->getNumGobernadores(),
            $partido->getNumAlcaldes(),
            $partido->getNumConcejales(),
            $partido->getNumCongresistas()
        ); // Aquí retornamos el DTO completamente mapeado

    }
}

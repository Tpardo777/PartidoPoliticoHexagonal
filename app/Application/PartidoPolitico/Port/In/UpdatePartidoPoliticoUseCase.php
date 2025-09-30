<?php
namespace Application\PartidoPolitico\Port\In;
// Caso de uso para actualizar una entidad PartidoPolitico existente.
use Application\PartidoPolitico\Dto\Command\UpdatePartidoPoliticoCommand;
// Recibe un comando con los nuevos datos, construye la entidad
// con value objects para validación y la actualiza en el repositorio.
use App\Domain\PartidoPolitico\Entity\PartidoPolitico;
// Aquí llamamos la clase PartidoPolitico
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoNombre;
// Aquí llamamos la clase PartidoPoliticoNombre
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoEslogan;
// Aquí llamamos la clase PartidoPoliticoEslogan
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoPais;
// Aquí llamamos la clase PartidoPoliticoPais
use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
// Aquí definimos la interfaz del repositorio necesario para actualizar un PartidoPolitico

/**
 * Caso de uso para actualizar una entidad PartidoPolitico existente.
 * 
 * Recibe un comando con los nuevos datos, construye la entidad
 * con value objects para validación y la actualiza en el repositorio.
 */
class UpdatePartidoPoliticoUseCase // Caso de uso para actualizar una entidad PartidoPolitico existente.
{
    // Aquí definimos la propiedad del repositorio
    private PartidoPoliticoRepositoryPort $repo;
    // Aquí inyectamos el repositorio a través del constructor
    public function __construct(PartidoPoliticoRepositoryPort $repo)
    {
        // Aquí asignamos el repositorio recibido al atributo de la clase
        $this->repo = $repo;
    }
    // Método principal para ejecutar el caso de uso
    public function execute(UpdatePartidoPoliticoCommand $command): void
    {
        // Aquí creamos una nueva entidad PartidoPolitico usando los datos del comando
        $partido = new PartidoPolitico(
            new PartidoPoliticoNombre($command->nombre),// Aquí usamos el valor del nombre del comando
            new PartidoPoliticoEslogan($command->eslogan),// Aquí usamos el valor del eslogan del comando
            $command->presidente, // Aquí usamos el valor del presidente del comando
            $command->secretario,
            $command->tesorero,
            new PartidoPoliticoPais($command->pais), // Aquí usamos el valor del país del comando
            $command->num_presidentes,
            $command->num_gobernadores,
            $command->num_alcaldes,
            $command->num_concejales,
            $command->num_congresistas,
            $command->id 
        );

        // Aquí actualizamos la entidad en el repositorio
        $this->repo->update($partido->getId(), $partido);
    }
}

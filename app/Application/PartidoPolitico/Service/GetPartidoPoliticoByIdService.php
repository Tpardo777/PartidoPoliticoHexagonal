<?php
namespace Application\PartidoPolitico\Service;
// Servicio para obtener un PartidoPolítico por su ID

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
// Aquí definimos la interfaz del repositorio necesario para obtener un PartidoPolitico
use App\Domain\PartidoPolitico\Entity\PartidoPolitico;
// Aquí llamamos la clase PartidoPolitico

class GetPartidoPoliticoByIdService
// Servicio para obtener un PartidoPolítico por su ID
{
    private PartidoPoliticoRepositoryPort $repository;
    // Aquí definimos la propiedad del repositorio

    public function __construct(PartidoPoliticoRepositoryPort $repository)
    // Aquí inyectamos el repositorio a través del constructor
    {
        $this->repository = $repository;
        // Aquí asignamos el repositorio recibido al atributo de la clase
    }

    public function execute(int $id): ?PartidoPolitico
    // Método principal para ejecutar el servicio
    {
        return $this->repository->findById($id);
        // Aquí llamamos al método findById del repositorio pasando el ID
    }
}

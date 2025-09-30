<?php
namespace Application\PartidoPolitico\Service;
// Servicio para crear un nuevo PartidoPolítico

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
// Aquí definimos la interfaz del repositorio necesario para crear un PartidoPolitico
use App\Domain\PartidoPolitico\Entity\PartidoPolitico;
// Aquí llamamos la clase PartidoPolitico

class CreatePartidoPoliticoService
// Servicio para crear un nuevo PartidoPolítico
{
    private PartidoPoliticoRepositoryPort $repository;
    // Aquí definimos la propiedad del repositorio

    public function __construct(PartidoPoliticoRepositoryPort $repository)
   // Aquí inyectamos el repositorio a través del constructor
    {
        $this->repository = $repository;
        // Aquí asignamos el repositorio recibido al atributo de la clase
    }

    public function execute(PartidoPolitico $partido): void
    // Método principal para ejecutar el servicio
    {
        $this->repository->save($partido);
        // Aquí guardamos la nueva entidad en el repositorio
    }
}

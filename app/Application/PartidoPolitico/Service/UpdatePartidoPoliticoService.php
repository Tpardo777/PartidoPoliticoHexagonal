<?php
namespace Application\PartidoPolitico\Service;
// Servicio para actualizar un PartidoPolítico

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
// Aquí definimos la interfaz del repositorio necesario para actualizar un PartidoPolitico

use App\Domain\PartidoPolitico\Entity\PartidoPolitico;
// Aquí llamamos la clase PartidoPolitico

class UpdatePartidoPoliticoService
// Servicio para actualizar un PartidoPolítico
{
    private PartidoPoliticoRepositoryPort $repository;
    // Aquí definimos la propiedad del repositorio

    public function __construct(PartidoPoliticoRepositoryPort $repository)
    // Aquí inyectamos el repositorio a través del constructor
    {
        $this->repository = $repository;
        // Aquí asignamos el repositorio recibido al atributo de la clase
    }

    public function execute(int $id, PartidoPolitico $partido): void
    // Método principal para ejecutar el servicio
    {
        $this->repository->update($id, $partido);
        // Aquí llamamos al método update del repositorio pasando el ID y la entidad actualizada
    }
}

<?php
namespace Application\PartidoPolitico\Service;
// Servicio para eliminar un PartidoPolítico

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
// Aquí definimos la interfaz del repositorio necesario para eliminar un PartidoPolitico


class DeletePartidoPoliticoService
// Servicio para eliminar un PartidoPolítico
{
    private PartidoPoliticoRepositoryPort $repository;
    // Aquí definimos la propiedad del repositorio

    public function __construct(PartidoPoliticoRepositoryPort $repository)
    // Aquí inyectamos el repositorio a través del constructor
    {
        $this->repository = $repository;
        // Aquí asignamos el repositorio recibido al atributo de la clase
    }

    public function execute(int $id): void
    // Método principal para ejecutar el servicio
    {
        $this->repository->delete($id);
        // Aquí llamamos al método delete del repositorio pasando el ID
    }
}

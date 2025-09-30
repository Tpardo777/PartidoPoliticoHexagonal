<?php
namespace Application\PartidoPolitico\Port\In;
// Caso de uso para eliminar un PartidoPolítico

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
// Aquí definimos la interfaz del repositorio necesario para eliminar un PartidoPolitico
class DeletePartidoPoliticoUseCase
// Caso de uso para eliminar un PartidoPolítico
{
    private PartidoPoliticoRepositoryPort $repo;
    // Aquí definimos la propiedad del repositorio

    public function __construct(PartidoPoliticoRepositoryPort $repo)
    // Aquí inyectamos el repositorio a través del constructor
    {
        $this->repo = $repo;
        // Aquí asignamos el repositorio recibido al atributo de la clase
    }

    public function execute(int $id): void
    // Método principal para ejecutar el caso de uso
    {
        $this->repo->delete($id);
        // Aquí llamamos al método delete del repositorio pasando el ID
    }
}

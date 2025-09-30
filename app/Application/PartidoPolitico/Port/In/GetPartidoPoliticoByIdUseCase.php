<?php
namespace Application\PartidoPolitico\Port\In;
// Caso de uso para obtener un PartidoPolítico por su ID

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
// Aquí definimos la interfaz del repositorio necesario para obtener un PartidoPolitico
use App\Domain\PartidoPolitico\Entity\PartidoPolitico;
// Aquí llamamos la clase PartidoPolitico

class GetPartidoPoliticoByIdUseCase
// Caso de uso para obtener un PartidoPolítico por su ID
{
    private PartidoPoliticoRepositoryPort $repo;
    // Aquí definimos la propiedad del repositorio

    public function __construct(PartidoPoliticoRepositoryPort $repo)
    // Aquí inyectamos el repositorio a través del constructor
    {
        $this->repo = $repo;
    // Aquí asignamos el repositorio recibido al atributo de la clase
    }

    public function execute(int $id): ?PartidoPolitico
    // Método principal para ejecutar el caso de uso
    {
        return $this->repo->findById($id);
    // Aquí llamamos al método findById del repositorio pasando el ID
    }
}

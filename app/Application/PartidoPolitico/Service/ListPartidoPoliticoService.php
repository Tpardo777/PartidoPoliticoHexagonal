<?php
namespace Application\PartidoPolitico\Service;
// Servicio para listar todos los Partidos Políticos

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
// Aquí definimos la interfaz del repositorio necesario para listar los PartidoPolíticos

class ListPartidoPoliticoService
// Servicio para listar todos los Partidos Políticos
{
    private PartidoPoliticoRepositoryPort $repository;
    // Aquí definimos la propiedad del repositorio

    public function __construct(PartidoPoliticoRepositoryPort $repository)
    // Aquí inyectamos el repositorio a través del constructor
    {
        $this->repository = $repository;
        // Aquí asignamos el repositorio recibido al atributo de la clase
    }

    public function execute(): array
    // Método principal para ejecutar el servicio
    {
        return $this->repository->findAll();
        // Aquí llamamos al método findAll del repositorio para obtener todos los PartidoPolíticos
    }
}

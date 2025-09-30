<?php
namespace Application\PartidoPolitico\Port\In;
// Caso de uso para listar todos los PartidoPolíticos
use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
// Aquí definimos la interfaz del repositorio necesario para listar los PartidoPolíticos



class ListPartidoPoliticoUseCase {
// Caso de uso para listar todos los PartidoPolíticos 
    
    private PartidoPoliticoRepositoryPort $repo;
        // Aquí definimos la propiedad del repositorio
    public function __construct(PartidoPoliticoRepositoryPort $repo) {
        // Aquí inyectamos el repositorio a través del constructor
        $this->repo = $repo;
        // Aquí asignamos el repositorio recibido al atributo de la clase
    }

    public function execute(): array {
        // Método principal para ejecutar el caso de uso

        return $this->repo->findAll();
        // Aquí llamamos al método findAll del repositorio para obtener todos los PartidoPolíticos
    }
}

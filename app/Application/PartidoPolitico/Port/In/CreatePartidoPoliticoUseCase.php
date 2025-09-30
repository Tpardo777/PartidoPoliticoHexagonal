<?php
namespace Application\PartidoPolitico\Port\In;
// Caso de uso para crear un nuevo PartidoPolítico

use Application\PartidoPolitico\Dto\Command\CreatePartidoPoliticoCommand;
// Aquí llamamos la clase CreatePartidoPoliticoCommand
use App\Domain\PartidoPolitico\Entity\PartidoPolitico;
// Aquí llamamos la clase PartidoPolitico
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoNombre;
// Aquí llamamos la clase PartidoPoliticoNombre
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoEslogan;
// Aquí llamamos la clase PartidoPoliticoEslogan
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoPais;
// Aquí llamamos la clase PartidoPoliticoPais
use App\Infrastructure\Adapters\Database\Eloquent\Repository\PartidoPoliticoRepository;
// Aquí llamamos la clase PartidoPoliticoRepository

class CreatePartidoPoliticoUseCase
// Caso de uso para crear un nuevo PartidoPolítico
{
    private PartidoPoliticoRepository $repository;
    // Aquí definimos la propiedad del repositorio

    public function __construct(PartidoPoliticoRepository $repository)
    // Aquí inyectamos el repositorio a través del constructor
    {
        $this->repository = $repository;
        // Aquí asignamos el repositorio recibido al atributo de la clase
    }

    // Método principal para ejecutar el caso de uso
    public function execute(CreatePartidoPoliticoCommand $command): void
    {
        // Aquí creamos una nueva entidad PartidoPolitico usando los datos del comando
        $partido = new PartidoPolitico( 
            new PartidoPoliticoNombre($command->getNombre()),// Aquí usamos el valor del nombre del comando
            new PartidoPoliticoEslogan($command->getEslogan()),// Aquí usamos el valor del eslogan del comando
            $command->getPresidente(), // Aquí usamos el valor del presidente del comando
            $command->getSecretario(),
            $command->getTesorero(),
            new PartidoPoliticoPais($command->getPais()), // Aquí usamos el valor del país del comando
            $command->getNumPresidentes(), // Aquí usamos el valor del número de presidentes del comando
            $command->getNumGobernadores(),
            $command->getNumAlcaldes(),
            $command->getNumConcejales(),
            $command->getNumCongresistas()
        );
        // Aquí guardamos la nueva entidad en el repositorio
        $this->repository->save($partido);
    }
}

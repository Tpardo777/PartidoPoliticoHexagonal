<?php
namespace Application\PartidoPolitico\Dto\Query;
// DTO Query para obtener un PartidoPolítico por su ID

class GetPartidoPoliticoByIdQuery
// Aquí definimos la propiedad necesaria para obtener un PartidoPolitico por su ID
{
    public int $id;
    // 🔹 Constructor

    public function __construct(int $id)
    { // Aquí asignamos el ID recibido al atributo de la clase
        $this->id = $id;
    }
}

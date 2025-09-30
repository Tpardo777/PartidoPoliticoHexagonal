<?php
namespace Application\PartidoPolitico\Dto\Command;
 // DTO Command para actualizar un PartidoPolítico
 
//Comando para actualizar una entidad PartidoPolitico en el sistema.  

class UpdatePartidoPoliticoCommand
// Aquí definimos las propiedades necesarias para actualizar un PartidoPolitico
{
    // 🔹 Propiedades
    public int $id;
    public string $nombre;
    public string $eslogan;
    public string $presidente;
    public string $secretario;
    public string $tesorero;
    public string $pais;
    public int $num_presidentes;
    public int $num_gobernadores;
    public int $num_alcaldes;
    public int $num_concejales;
    public int $num_congresistas;
    // 🔹 Constructor
    public function __construct(
        int $id,
        string $nombre,
        string $eslogan,
        string $presidente,
        string $secretario,
        string $tesorero,
        string $pais,
        int $num_presidentes,
        int $num_gobernadores,
        int $num_alcaldes,
        int $num_concejales,
        int $num_congresistas
    ) // Aquí asignamos todos los valores recibidos a los atributos de la clase
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->eslogan = $eslogan;
        $this->presidente = $presidente;
        $this->secretario = $secretario;
        $this->tesorero = $tesorero;
        $this->pais = $pais;
        $this->num_presidentes = $num_presidentes;
        $this->num_gobernadores = $num_gobernadores;
        $this->num_alcaldes = $num_alcaldes;
        $this->num_concejales = $num_concejales;
        $this->num_congresistas = $num_congresistas;
    }
}

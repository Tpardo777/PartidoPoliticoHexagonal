<?php
namespace Application\PartidoPolitico\Dto\Command;
// DTO Command para crear un PartidoPolítico
/**
 * Comando para crear una nueva entidad PartidoPolitico en el sistema.
 * 
 * Este DTO contiene toda la información necesaria para registrar un nuevo
 * partido político, incluyendo detalles como nombre, eslogan, líderes y
 * estadísticas iniciales.
 *
 */
class CreatePartidoPoliticoCommand
// Aquí definimos  las propiedades necesarias para crear un PartidoPolitico
{
    // 🔹 Propiedades
    private string $nombre;
    private string $eslogan;
    private string $presidente;
    private string $secretario;
    private string $tesorero;
    private string $pais;
    private int $num_presidentes;
    private int $num_gobernadores;
    private int $num_alcaldes;
    private int $num_concejales;
    private int $num_congresistas;

    // 🔹 Constructor
    public function __construct(
        string $nombre,
        string $eslogan,
        string $presidente,
        string $secretario,
        string $tesorero,
        string $pais,
        int $num_presidentes = 0,
        int $num_gobernadores = 0,
        int $num_alcaldes = 0,
        int $num_concejales = 0,
        int $num_congresistas = 0
    ) {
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

    // 🔹 Getters
    public function getNombre(): string { return $this->nombre; }
    public function getEslogan(): string { return $this->eslogan; }
    public function getPresidente(): string { return $this->presidente; }
    public function getSecretario(): string { return $this->secretario; }
    public function getTesorero(): string { return $this->tesorero; }
    public function getPais(): string { return $this->pais; }
    public function getNumPresidentes(): int { return $this->num_presidentes; }
    public function getNumGobernadores(): int { return $this->num_gobernadores; }
    public function getNumAlcaldes(): int { return $this->num_alcaldes; }
    public function getNumConcejales(): int { return $this->num_concejales; }
    public function getNumCongresistas(): int { return $this->num_congresistas; }
}

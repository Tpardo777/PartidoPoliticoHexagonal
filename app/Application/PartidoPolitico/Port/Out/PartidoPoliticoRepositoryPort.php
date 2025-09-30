<?php
/**
 * Interfaz para el repositorio de partidos políticos.
 *
 * Define los métodos necesarios para la persistencia y recuperación de entidades PartidoPolitico.
 *
 * Métodos:
 * - save(PartidoPolitico $partido): void
 *      Guarda un nuevo partido político en el repositorio.
 * - update(int $id, PartidoPolitico $partido): void
 *      Actualiza los datos de un partido político existente.
 * - delete(int $id): void
 *      Elimina un partido político por su identificador.
 * - findById(int $id): ?PartidoPolitico
 *      Busca y retorna un partido político por su identificador, o null si no existe.
 * - findAll(): array
 *      Retorna todos los partidos políticos almacenados en el repositorio.
 */

namespace Application\PartidoPolitico\Port\Out;
// Aqui defines el namespace


use App\Domain\PartidoPolitico\Entity\PartidoPolitico;
 // aqui llamamos  la clase PartidoPolitico

interface PartidoPoliticoRepositoryPort
// Aquí definimos el  métodos que el repositorio debe implementar
{
    public function save(PartidoPolitico $partido): void; 
    // Aquí conviertes el objeto de dominio en un modelo de base de datos y lo guardas

    public function update(int $id, PartidoPolitico $partido): void;
    // Aquí buscas el registro en BD con el $id, actualizas sus campos y guardas
     
    public function delete(int $id): void;
    // Aquí eliminas el registro de BD con el $id

    
    public function findById(int $id): ?PartidoPolitico;
    // Aquí buscas el registro en BD con el $id y lo conviertes en un objeto de dominio
    // Retorna null si no se encuentra


    public function findAll(): array;
    // Aquí obtienes todos los registros de BD y los conviertes en un array de objetos de dominio
}

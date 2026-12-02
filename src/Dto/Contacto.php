<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

// Clase sencilla (DTO) que guarda los datos del formulario de contacto.
// No es una entidad: no se guarda en base de datos.
class Contacto
{
    #[Assert\NotBlank(message: 'El nombre es obligatorio.')]
    #[Assert\Length(min: 3, minMessage: 'Al menos {{ limit }} caracteres.')]
    public ?string $nombre = null;

    #[Assert\NotBlank(message: 'El email es obligatorio.')]
    #[Assert\Email(message: 'Introduce un correo válido.')]
    public ?string $email = null;

    #[Assert\NotBlank(message: 'El mensaje es obligatorio.')]
    public ?string $mensaje = null;
}

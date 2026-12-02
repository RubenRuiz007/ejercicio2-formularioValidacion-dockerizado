<?php

namespace App\Form;

use App\Dto\Contacto;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContactoType extends AbstractType
{
    // Aquí decimos qué campos tiene el formulario
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre', TextType::class, [
                'label' => 'Nombre',
                'required' => false, // así el navegador deja enviar el formulario vacío y vemos los errores de Symfony
            ])
            ->add('email', EmailType::class, [
                'label' => 'Correo electrónico',
                'required' => false,
            ])
            ->add('mensaje', TextareaType::class, [
                'label' => 'Mensaje',
                'required' => false,
            ])
            ->add('enviar', SubmitType::class, [
                'label' => 'Enviar',
            ]);
    }

    // Aquí decimos que los datos del formulario se guardan en un objeto Contacto
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contacto::class,
        ]);
    }
}

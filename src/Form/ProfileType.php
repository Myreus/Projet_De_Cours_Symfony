<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Modifier votre email',
                'required' => true
            ])
            ->add('firstname', TextType::class, [
                'label' => 'Modifier votre Prénom',
                'required' => true
            ])
            ->add('lastname', TextType::class, [
                'label' => 'Modifier votre Nom',
                'required' => true
            ])
<<<<<<< HEAD
            ->add('icon', FileType::class, [
                'label' => 'Modifier votre avatar',
                'required' => false,
                'mapped' => false
=======
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'disabled' => true
            ])
            ->add('updateEmail', EmailType::class, [
                'label' => 'Modifier votre Email',
                'mapped' => false,
                'required' => false,
                'empty_data' => ''
            ])
            ->add('img', FileType::class, [
                'label' => 'Image de profil (PNG/JPG file)',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Assert\File(
                        maxSize: '1024k',
                        extensions: ['png', 'jpg', 'jpeg'],
                        extensionsMessage: 'Please upload a valid image',
                    )
                ],
>>>>>>> 31d8515d1b68715fb0767c03e7540be82edc0b02
            ])
            ->add('edit', SubmitType::class, [
                'label' => 'Editer'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}

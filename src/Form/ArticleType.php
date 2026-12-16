<?php

namespace App\Form;

use App\Entity\Article;
use App\Entity\Category;

use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType ;

use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ArticleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title',TextType::class, [
                'label' =>'Le titre',
                'constraints'=> [new NotBlank(message:'Veuillez entrer un titre'), new Length(
                        min: 6,
                        minMessage: 'Your title should be at least {{ limit }} characters',
                        // max length allowed by Symfony for security reasons
                        max: 255,
                    ),]
            ])
            ->add('content', TextareaType::class, [
                'label' =>'contenu',
                'constraints'=> [new NotBlank(message:'Veuillez entrer un contenu'), new Length(
                        min: 6,
                        minMessage: 'Your content should be at least {{ limit }} characters',
                        // max length allowed by Symfony for security reasons
                        max: 4096,
                    ),]
            ])

            ->add('categories', EntityType::class, [

                'class' => Category::class,
                'choice_label' => 'name',
                'multiple' => true,
                'expanded' => true,
                'by_reference' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Article::class,
        ]);
    }
}

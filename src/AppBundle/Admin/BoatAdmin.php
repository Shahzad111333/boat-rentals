<?php

namespace AppBundle\Admin;

use Doctrine\DBAL\Types\DecimalType;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use AppBundle\Entity\Boat;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
class BoatAdmin extends AbstractAdmin
{


    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper->add('name', TextType::class);
        $formMapper->add('length', IntegerType::class);
        $formMapper->add('year', IntegerType::class);

        $formMapper->add('color', ChoiceType::class, [
            'choices' => [
                'White' => '#ffffff',
                'Black' => '#000000',
                'Blue' => '#0000FF',
            ]
        ]);

    }

    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->addIdentifier('name')
        ->add('length')
        ->add('year')
        ->add('color', 'string', [
            'template' => '@App/Admin/Boat/list_color.html.twig',
        ]);
        ;

    }
}

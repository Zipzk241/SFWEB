<?php

namespace App\Form;

use App\Entity\Booking;
use App\Entity\Client;
use App\Entity\Room;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BookingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('client', EntityType::class, ['label' => 'Клієнт', 'class' => Client::class, 'placeholder' => '— оберіть —'])
            ->add('room', EntityType::class, ['label' => 'Номер', 'class' => Room::class, 'placeholder' => '— оберіть —'])
            ->add('checkIn', DateType::class, ['label' => 'Заїзд', 'widget' => 'single_text', 'input' => 'datetime_immutable'])
            ->add('checkOut', DateType::class, ['label' => 'Виїзд', 'widget' => 'single_text', 'input' => 'datetime_immutable'])
            ->add('guests', IntegerType::class, ['label' => 'Гостей'])
            ->add('status', ChoiceType::class, ['label' => 'Статус', 'choices' => array_combine(Booking::STATUSES, Booking::STATUSES)]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Booking::class]);
    }
}

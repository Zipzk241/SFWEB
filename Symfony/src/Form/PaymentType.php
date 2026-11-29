<?php

namespace App\Form;

use App\Entity\Booking;
use App\Entity\Payment;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaymentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('booking', EntityType::class, ['label' => 'Бронювання', 'class' => Booking::class, 'placeholder' => '— оберіть —'])
            ->add('amount', NumberType::class, ['label' => 'Сума', 'scale' => 2, 'input' => 'string'])
            ->add('method', ChoiceType::class, ['label' => 'Спосіб оплати', 'choices' => array_combine(Payment::METHODS, Payment::METHODS)])
            ->add('status', ChoiceType::class, ['label' => 'Статус', 'choices' => array_combine(Payment::STATUSES, Payment::STATUSES)])
            ->add('paidAt', DateTimeType::class, ['label' => 'Дата оплати', 'widget' => 'single_text', 'input' => 'datetime_immutable', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Payment::class]);
    }
}

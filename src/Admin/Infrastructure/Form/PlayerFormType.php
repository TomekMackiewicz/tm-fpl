<?php

declare(strict_types=1);

namespace Fantasy\Admin\Infrastructure\Form;

use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Infrastructure\Form\DataTransformer\PlayerPriceTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<AdminPlayerDto>
 */
final class PlayerFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class)
            ->add('lastName', TextType::class)
            ->add('position', ChoiceType::class, [
                'choices' => [
                    'Goalkeeper' => 'GK',
                    'Defender' => 'DEF',
                    'Midfielder' => 'MID',
                    'Forward' => 'FWD',
                ],
            ])
            ->add('priceInTenths', NumberType::class, [
                'label' => 'Price',
                'scale' => 1,
                'attr' => [
                    'step' => '0.1',
                ],
            ])
            ->add('availabilityStatus', ChoiceType::class, [
                'choices' => [
                    'AVAILABLE' => 'Available',
                    'DOUBTFUL' => 'Doubtful',
                    'INJURED' => 'Injured',
                    'SUSPENDED' => 'Suspended',
                    'LEFT_LEAGUE' => 'Left league',
                    'LOANED_OUT' => 'Loaned out',
                    'LACK_OF_FITNESS' => 'Lack of fitness',
                    'INTERNATIONAL_DUTY' => 'International duty',
                    'PERSONAL_REASONS' => 'Personal reasons',
                    'DISCIPLINED' => 'Disciplined',
                ],
            ])
            ->add('chanceOfPlaying', ChoiceType::class, [
                'choices' => [
                    'OUT' => 0,
                    'DOUBTFULL' => 25,
                    'QUESTIONABLE' => 50,
                    'PROBABLE' => 75,
                    'AVAILABLE' => 100,
                ],
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Zapisz',
                'attr' => ['class' => 'btn btn-primary'],
            ]);

        $builder->get('priceInTenths')->addModelTransformer(new PlayerPriceTransformer());
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AdminPlayerDto::class,
        ]);
    }
}

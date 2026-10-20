<?php

declare(strict_types=1);

namespace Fantasy\Admin\Infrastructure\Form;

use Doctrine\ORM\EntityManagerInterface;
use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Infrastructure\Form\DataTransformer\PlayerPriceTransformer;
use Fantasy\Fixtures\Domain\Aggregate\Club;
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
    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $clubs = $this->em->getRepository(Club::class)->findAll();
        $clubChoices = [];
        foreach ($clubs as $club) {
            $clubChoices[$club->getFullName()] = (string) $club->getId();
        }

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
                    'Available' => 'Available',
                    'Doubtful' => 'Doubtful',
                    'Injured' => 'Injured',
                    'Suspended' => 'Suspended',
                    'Left league' => 'Left league',
                    'Loaned out' => 'Loaned out',
                    'Lack of fitness' => 'Lack of fitness',
                    'International duty' => 'International duty',
                    'Personal reasons' => 'Personal reasons',
                    'Disciplined' => 'Disciplined',
                ],
            ])
            ->add('chanceOfPlaying', ChoiceType::class, [
                'choices' => [
                    '0' => 0,
                    '25' => 25,
                    '50' => 50,
                    '75' => 75,
                    '100' => 100,
                ],
            ])
            ->add('clubId', ChoiceType::class, [
                'label' => 'Club',
                'choices' => $clubChoices,
                'placeholder' => 'Select club...',
                'required' => false,
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Save',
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

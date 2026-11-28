<?php

declare(strict_types=1);

namespace Fantasy\Admin\Infrastructure\Form;

use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Fantasy\Admin\Infrastructure\Form\DataTransformer\PlayerPriceTransformer;
use Fantasy\Players\Domain\ValueObject\ChanceOfPlaying;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\StatusType;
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
        private readonly AdminFixtureProviderInterface $fixturesProvider,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $clubs = $this->fixturesProvider->getAllClubs();
        $clubChoices = [];

        foreach ($clubs as $club) {
            $clubChoices[$club->fullName] = (string) $club->id;
        }

        $builder
            ->add('firstName', TextType::class)
            ->add('lastName', TextType::class)
            ->add('position', ChoiceType::class, [
                'choices' => array_combine(
                    array_map(static fn (Position $p): string => $p->label(), Position::cases()),
                    array_map(static fn (Position $p): string => $p->value, Position::cases()),
                ),
            ])
            ->add('priceInTenths', NumberType::class, [
                'label' => 'Price',
                'scale' => 1,
                'attr' => [
                    'step' => '0.1',
                ],
            ])
            ->add('availabilityStatus', ChoiceType::class, [
                'choices' => array_combine(
                    array_map(static fn (StatusType $s): string => $s->label(), StatusType::cases()),
                    array_map(static fn (StatusType $s): string => $s->value, StatusType::cases()),
                ),
            ])
            ->add('chanceOfPlaying', ChoiceType::class, [
                'choices' => array_combine(
                    array_map(static fn (ChanceOfPlaying $c): int => $c->label(), ChanceOfPlaying::cases()),
                    array_map(static fn (ChanceOfPlaying $c): int => $c->value, ChanceOfPlaying::cases()),
                ),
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

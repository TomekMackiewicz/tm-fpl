<?php

declare(strict_types=1);

namespace Fantasy\Admin\Infrastructure\Form;

use Fantasy\Admin\Domain\Dto\AdminFixtureDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Fantasy\Fixtures\Domain\ValueObject\FixtureStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<AdminFixtureDto>
 */
final class FixtureFormType extends AbstractType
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
            ->add('gameweekId', TextType::class)
            ->add('homeClubId', ChoiceType::class, [
                'label' => 'Home club',
                'choices' => $clubChoices,
                'placeholder' => 'Select club...',
                'required' => false,
            ])
            ->add('awayClubId', ChoiceType::class, [
                'label' => 'Away club',
                'choices' => $clubChoices,
                'placeholder' => 'Select club...',
                'required' => false,
            ])
            ->add('matchDate', DateTimeType::class, [
                'widget' => 'single_text',
                'input' => 'string',
                'input_format' => 'Y-m-d H:i',
                'with_seconds' => false,
                'label' => 'Date and time',
            ])
            ->add('status', ChoiceType::class, [
                'choices' => array_combine(
                    array_map(static fn (FixtureStatus $c): string => $c->label(), FixtureStatus::cases()),
                    array_map(static fn (FixtureStatus $c): string => $c->value, FixtureStatus::cases()),
                ),
            ])
            ->add('homeGoals', TextType::class)
            ->add('awayGoals', TextType::class)
            ->add('save', SubmitType::class, [
                'label' => 'Save',
                'attr' => ['class' => 'btn btn-primary'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AdminFixtureDto::class,
        ]);
    }
}

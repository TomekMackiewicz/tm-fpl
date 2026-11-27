<?php

declare(strict_types=1);

namespace Fantasy\Admin\Infrastructure\Form;

use Doctrine\ORM\EntityManagerInterface;
use Fantasy\Admin\Domain\Dto\AdminFixtureDto;
use Fantasy\Fixtures\Domain\Aggregate\Club;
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
                'input' => 'datetime_immutable',
                'label' => 'Data i godzina meczu',
            ])
            ->add('status', ChoiceType::class, [
                'choices' => [
                    'scheduled' => 'scheduled',
                    'live' => 'live',
                    'finished' => 'finished',
                    'postponed' => 'postponed',
                ],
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

<?php

namespace Plugin\ChitamaruPriceTracker\Form\Type\Admin;

use Plugin\ChitamaruPriceTracker\Entity\Config;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ConfigType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('request_interval', IntegerType::class, [
                'label' => 'リクエスト間隔(秒)',
                'constraints' => [
                    new NotBlank(),
                    new GreaterThanOrEqual(['value' => 1]),
                ],
            ])
            ->add('timeout', IntegerType::class, [
                'label' => 'タイムアウト(秒)',
                'constraints' => [
                    new NotBlank(),
                    new GreaterThanOrEqual(['value' => 1]),
                ],
            ])
            ->add('user_agent', TextType::class, [
                'label' => 'User-Agent',
                'constraints' => [
                    new NotBlank(),
                    new Length(['max' => 255]),
                ],
            ]);
    }

    /**
     * {@inheritdoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Config::class,
        ]);
    }
}

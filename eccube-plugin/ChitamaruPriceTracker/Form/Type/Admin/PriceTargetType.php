<?php

namespace Plugin\ChitamaruPriceTracker\Form\Type\Admin;

use Plugin\ChitamaruPriceTracker\Entity\PriceTarget;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Url;

class PriceTargetType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', TextType::class, [
                'label' => '対象名',
                'constraints' => [
                    new NotBlank(),
                    new Length(['max' => 255]),
                ],
            ])
            ->add('url', UrlType::class, [
                'label' => '商品ページURL',
                'default_protocol' => 'https',
                'constraints' => [
                    new NotBlank(),
                    new Url(['protocols' => ['http', 'https']]),
                    new Length(['max' => 1000]),
                ],
            ])
            ->add('selector', TextType::class, [
                'label' => 'CSSセレクタ',
                'constraints' => [
                    new NotBlank(),
                    new Length(['max' => 500]),
                ],
            ])
            ->add('memo', TextType::class, [
                'label' => 'メモ',
                'required' => false,
                'constraints' => [
                    new Length(['max' => 500]),
                ],
            ])
            ->add('sort_no', IntegerType::class, [
                'label' => '表示順',
                'required' => false,
            ])
            ->add('enabled', CheckboxType::class, [
                'label' => '収集対象にする',
                'required' => false,
            ]);
    }

    /**
     * {@inheritdoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => PriceTarget::class,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Product;
use App\Entity\Restock;
use App\Service\Settings;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;

class RestockForm extends AbstractForm implements FormTypeInterface
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        parent::buildForm($builder, $options);

        $currencySymbol = $this->settings->get(Settings::CURRENCY_SYMBOL);

        $builder
            ->add('id', HiddenType::class, [
                'required' => false,
                'mapped' => false,
                'data' => $options['data']?->id,
            ])
            ->add('createdAt', DateTimeType::class, [
                'label' => ' ',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'view_timezone' => $this->settings->get(Settings::TIMEZONE),
                'required' => true,
                'html5' => true,
                'constraints' => [
                    new NotBlank(),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'YYYY-MM-DD H:I',
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-clock',
                    'title' => 'Restock date',
                ],
            ])
            ->add('product', EntityType::class, [
                'class' => Product::class,
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('m')
                        ->orderBy('m.title', 'ASC')
                    ;
                },
                'choice_label' => function (Product $product) use ($currencySymbol) {
                    return $product->title
                        . ' ' . $product->sku
                        . " / $currencySymbol" . (int) $this->warehouse->calcBuyPrice($product)
                        . " / $currencySymbol" . (int) $product->salePrice;
                },
                'label' => ' ',
                'required' => true,
                'attr' => [
                    'class' => 'form-select',
                    'title' => 'qty / buy / buy / sale / sale'
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-cube',
                    'title' => 'Product',
                ],
            ])
            ->add('quantity', IntegerType::class, [
                'label' => ' ',
                'required' => true,
                'empty_data' => '0',
                'constraints' => [
                    new Positive(),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Qty',
                    'title' => 'Quantity',
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-th',
                    'title' => 'Quantity',
                ],
            ])
            ->add('price', NumberType::class, [
                'label' => ' ',
                'required' => true,
                'html5' => true,
                'input' => 'string',
                'scale' => 2,
                'empty_data' => '0.00',
                'constraints' => [
                    new Positive(),
                ],
                'attr' => [
                    'class' => 'form-control',
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-hryvnia',
                    'title' => 'Price',
                ],
            ])
            ->add('amount', NumberType::class, [
                'label' => ' ',
                'required' => false,
                'mapped' => false,
                'input' => 'string',
                'scale' => 2,
                'attr' => [
                    'class' => 'form-control',
                    'disabled' => true,
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-hryvnia',
                    'title' => 'Amount',
                ],
            ])
            ->add('note', TextType::class, [
                'label' => ' ',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Note',
                    'title' => 'Note',
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-list-alt',
                    'title' => 'Note',
                ],
            ])
            ->add('url', TextType::class, [
                'label' => ' ',
                'required' => false,
                'empty_data' => '',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'URL',
                    'title' => 'URL',
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-globe',
                    'title' => 'URL',
                ],
            ])
        ;

        $builder->addEventListener(FormEvents::POST_SET_DATA, [$this, 'postSetData']);
    }

    public function postSetData(FormEvent $event)
    {
        /** @var Restock $restock */
        $restock = $event->getData();

        $event->getForm()->get('amount')->setData($restock->amount);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Restock::class,
            'csrf_protection' => false,
            'allow_extra_fields' => true,
            'attr' => [
                'id' => 'restock_edit_form',
                'v-form-unload-watcher' => '',
                'action' => $this->urlGenerator->generate('restocks.save'),
            ],
        ]);
    }
}

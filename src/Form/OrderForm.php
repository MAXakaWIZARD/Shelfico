<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Customer;
use App\Entity\Order;
use App\Entity\Product;
use App\Service\Settings;
use App\Utils\Money;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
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
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;

class OrderForm extends AbstractForm implements FormTypeInterface
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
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
                    'title' => 'Order date',
                ],
            ])
            ->add('customer', EntityType::class, [
                'class' => Customer::class,
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('m')
                        ->orderBy('m.name', 'ASC')
                    ;
                },
                'choice_label' => function (Customer $customer) {
                    return $customer->name;
                },
                'label' => ' ',
                'required' => true,
                'attr' => [
                    'class' => 'form-select',
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-user',
                    'title' => 'Customer',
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
                        . ' / ' . $product->quantity . 'pcs'
                        . " / $currencySymbol" . (int) $product->lastBuyPrice
                        . " / $currencySymbol" . $this->warehouse->calcBuyPrice($product)->int()
                        . " / $currencySymbol" . (int) $product->salePrice;
                },
                'label' => ' ',
                'required' => true,
                'attr' => [
                    'class' => 'form-select',
                    'title' => 'qty / last buy / buy / sale',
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
                'attr' => [
                    'class' => 'form-control',
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-arrow-up',
                    'title' => 'Sale price',
                ],
            ])
            ->add('buyPrice', NumberType::class, [
                'label' => ' ',
                'required' => false,
                'mapped' => false,
                'html5' => true,
                'input' => 'string',
                'scale' => 2,
                'empty_data' => '0.00',
                'attr' => [
                    'class' => 'form-control',
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-arrow-down',
                    'title' => 'Buy price',
                ],
            ])
            ->add('profit', NumberType::class, [
                'label' => ' ',
                'required' => true,
                'html5' => true,
                'input' => 'string',
                'scale' => 2,
                'empty_data' => '0.00',
                'attr' => [
                    'class' => 'form-control',
                    'disabled' => true,
                ],
                'label_attr' => [
                    'class' => 'input-group-text fas fa-filter',
                    'title' => 'Profit',
                ],
            ])
            ->add('amount', NumberType::class, [
                'label' => ' ',
                'required' => false,
                'mapped' => false,
                'html5' => true,
                'input' => 'string',
                'scale' => 2,
                'empty_data' => '0.00',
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
            ->add('paid', CheckboxType::class, [
                'label' => 'paid',
                'required' => false,
                'attr' => [
                    'class' => 'form-check-input',
                ],
                'label_attr' => [
                    'class' => 'form-check-label',
                ],
            ])
            ->add('shipped', CheckboxType::class, [
                'label' => 'shipped',
                'required' => false,
                'attr' => [
                    'class' => 'form-check-input',
                ],
                'label_attr' => [
                    'class' => 'form-check-label',
                ],
            ])
        ;

        $builder->addEventListener(FormEvents::PRE_SUBMIT, [$this, 'preSubmit']);
        $builder->addEventListener(FormEvents::POST_SET_DATA, [$this, 'postSetData']);
    }

    public function preSubmit(FormEvent $event): void
    {
        /** @var array $data */
        $data = $event->getData();

        if ((int) $data['buyPrice'] > 0 && (int) $data['price'] > 0) {
            $data['profit'] = new Money($data['price'])
                ->minus($data['buyPrice'])
                ->mul($data['quantity'])
                ->str();
        } elseif ((int) $data['buyPrice'] > 0 && (int) $data['profit'] == 0) {
            $data['profit'] = new Money($data['price'])
                ->minus($data['buyPrice'])
                ->mul($data['quantity'])
                ->str();
        } elseif ((int) $data['price'] > 0 && (int) $data['profit'] > 0) {
            $data['buyPrice'] = new Money($data['price'])
                ->mul($data['quantity'])
                ->minus($data['profit'])
                ->str();
        } elseif ((int) $data['buyPrice'] > 0 && (int) $data['profit'] > 0) {
            $data['price'] = new Money($data['buyPrice'])
                ->mul($data['quantity'])
                ->plus($data['profit'])
                ->div($data['quantity'])
                ->str();
        }

        $event->setData($data);
    }

    public function postSetData(FormEvent $event): void
    {
        /** @var Order $order */
        $order = $event->getData();

        $event->getForm()->get('buyPrice')->setData($order->buyPrice->str());
        $event->getForm()->get('amount')->setData($order->amount->str());
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Order::class,
            'csrf_protection' => false,
            'allow_extra_fields' => true,
            'attr' => [
                'id' => 'order_edit_form',
                'v-form-unload-watcher' => '',
                'action' => $this->urlGenerator->generate('orders.save'),
            ],
        ]);
    }
}

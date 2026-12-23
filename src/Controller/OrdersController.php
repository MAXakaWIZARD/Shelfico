<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Customer;
use App\Entity\Order;
use App\Entity\Product;
use App\Form\OrderForm;
use App\Repo\OrdersRepo;
use App\Repo\ProductsRepo;
use Brick\Math\BigDecimal;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class OrdersController extends AbstractController
{
    protected ?Order $entity = null;

    #[Route("/orders", name: "orders")]
    public function indexAction(): Response
    {
        return $this->render('orders/index.twig', [
            'title' => 'Orders',
            'orders' => $this->getRepo(Order::class)->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route("/orders/shipment", name: "orders.shipment")]
    public function shipmentAction(): Response
    {
        $orders = $this->getRepo(Order::class)->findBy(['shipped' => 0], ['createdAt' => 'DESC']);

        return $this->render('orders/shipment.twig', [
            'title' => 'Orders to ship',
            'data' => $this->aggregateOrders($orders),
        ]);
    }

    #[Route("/orders/aggregated", name: "orders.aggregated")]
    public function aggregatedAction(): Response
    {
        $orders = $this->getRepo(Order::class)->findBy([], ['createdAt' => 'DESC']);

        return $this->render('orders/aggregated.twig', [
            'title' => 'Orders aggregated',
            'data' => $this->aggregateOrders($orders),
        ]);
    }

    #[Route("/orders/receipt/{key}", name: "orders.receipt")]
    public function receiptAction(string $key, Request $request): Response
    {
        /** @var OrdersRepo $repo */
        $repo = $this->getRepo(Order::class);
        $orders = $repo->findByKey($key);

        return $this->render('orders/receipt.twig', [
            'title' => 'Receipt',
            'data' => $this->aggregateOrders($orders)[$key] ?? [],
            'lang' => $request->query->get('lang') ?? 'EN',
        ]);
    }

    #[Route("/orders/mark-paid/{key}", name: "orders.mark-paid")]
    public function markPaidAction(string $key): Response
    {
        /** @var OrdersRepo $repo */
        $repo = $this->getRepo(Order::class);
        $orders = $repo->findByKey($key);

        foreach ($orders as $order) {
            $order->paid = true;
        }

        $this->em->flush();

        return $this->redirectToRoute('orders.aggregated');
    }

    #[Route("/orders/mark-shipped/{key}", name: "orders.mark-shipped")]
    public function markShippedAction(string $key): Response
    {
        /** @var OrdersRepo $repo */
        $repo = $this->getRepo(Order::class);
        $orders = $repo->findByKey($key);

        foreach ($orders as $order) {
            $order->shipped = true;
        }

        $this->em->flush();

        return $this->redirectToRoute('orders.aggregated');
    }

    /**
     * @param Order[] $orders
     */
    protected function aggregateOrders(array $orders): array
    {
        $data = [];

        foreach ($orders as $order) {
            $key = $order->customer->id . '_' . $order->createdAt->format('Y-m-d');

            if (isset($data[$key])) {
                $record = $data[$key];
            } else {
                $record = [
                    'customer' => $order->customer,
                    'orders' => [],
                    'paid' => true,
                    'shipped' => true,
                    'totalPaid' => BigDecimal::of('0'),
                    'totalDue' => BigDecimal::of('0'),
                    'totalAmount' => BigDecimal::of('0'),
                    'totalProfit' => BigDecimal::of('0'),
                ];
            }

            $record['orders'][] = $order;
            $record['paid'] = $record['paid'] && $order->paid;
            $record['shipped'] = $record['shipped'] && $order->shipped;

            if ($order->paid) {
                $record['totalPaid'] = $record['totalPaid']->plus($order->amount);
            } else {
                $record['totalDue'] = $record['totalDue']->plus($order->amount);
            }

            $record['totalAmount'] = $record['totalAmount']->plus($order->amount);
            $record['totalProfit'] = $record['totalProfit']->plus($order->profit);

            $data[$key] = $record;
        }

        return $data;
    }

    #[Route("/orders/customer/{id}", name: "orders.customer", requirements: ["id" => "[0-9]+"])]
    public function customerOrdersAction(int $id): Response
    {
        $customer = $this->findOr404(Customer::class, $id);

        return $this->render('orders/index.twig', [
            'title' => 'Orders by ' . $customer->getName(),
            'customer' => $customer,
            'orders' => $this->getRepo(Order::class)->findBy(['customer' => $customer], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route("/orders/product/{id}", name: "orders.product", requirements: ["id" => "[0-9]+"])]
    public function productOrdersAction(int $id): Response
    {
        $product = $this->findOr404(Product::class, $id);

        return $this->render('orders/index.twig', [
            'title' => 'Orders of ' . $product->getTitle(),
            'orders' => $this->getRepo(Order::class)->findBy(['product' => $product], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route("/orders/{id}", name: "orders.edit", requirements: ["id" => "[0-9]+"])]
    #[Route("/orders/add", name: "orders.add")]
    public function editAction(?int $id): Response
    {
        if ($this->entity) {
            $entity = $this->entity;
        } elseif ($id) {
            $entity = $this->findOr404(Order::class, $id);
        } else {
            $entity = new Order();
            $entity->quantity = 1;
        }

        $form = $this->createForm(OrderForm::class, $entity);

        return $this->render('orders/edit.twig', [
            'order' => $entity,
            'form' => $form->createView(),
        ]);
    }

    #[Route("/orders/save", name: "orders.save", methods: ["POST"])]
    public function saveAction(Request $request): Response
    {
        $id = intval($request->request->get('id'));
        $isEdit = $id > 0;
        $entity = $isEdit ? $this->findOr404(Order::class, $id) : new Order();

        $form = $this->createForm(OrderForm::class, $entity);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entity = $form->getData();

            if (!$entity->id) {
                $this->em->persist($entity);
            }

            $this->em->flush();

            $this->addFlash('success', $isEdit ? 'Saved' : 'Created');

            /** @var ProductsRepo $productsRepo */
            $productsRepo = $this->getRepo(Product::class);
            $productsRepo->updateStocks();

            return $this->redirectToRoute('orders.edit', ['id' => $entity->id]);
        } else {
            $this->addFlash('error', $this->getFormErrorsAsString($form));
            $this->entity = $entity;

            return $this->editAction($entity->id);
        }
    }
}

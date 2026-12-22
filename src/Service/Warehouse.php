<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Product;
use App\Repo\ProductsRepo;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\TableSeparator;
use Symfony\Component\Console\Output\StreamOutput;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class Warehouse
{
    public function __construct(
        protected Settings $settings,
        protected ParameterBagInterface $params,
        protected EntityManagerInterface $em,
    ) {
    }

    public function exportStocks(): void
    {
        /** @var ProductsRepo $repo */
        $repo = $this->em->getRepository(Product::class);
        $products = $repo->findBy([], ['title' => 'ASC']);

        $stockFilePath = $this->params->get('paths.stocks_export') . '/stocks.txt';
        $file = @fopen($stockFilePath, 'w');
        if (!is_resource($file)) {
            throw new RuntimeException('Failed to open export file: ' . $stockFilePath);
        };

        $output = new StreamOutput($file);

        $table = new Table($output);
        $table->setHeaders(['SKU', 'Product', 'Qty', 'Buy', 'Lst', 'Sal']);

        $counter = 0;
        foreach ($products as $product) {
            $counter++;

            if ($counter !== 1) {
                $table->addRow(new TableSeparator());
            }

            $table->addRow([
                $product->sku,
                $product->title,
                $product->quantity,
                (int) $this->calcBuyPrice($product),
                (int) $product->lastBuyPrice,
                (int) $product->salePrice,
            ]);
        }

        $table->render();
    }

    protected function getCommissionRatio(): float
    {
        return (100 + (int) $this->settings->get(Settings::PAYMENT_COMISSION_PERCENT)) / 100;
    }

    protected function getSupplierDiscountRatio(): float
    {
        return (100 - (int) $this->settings->get(Settings::SUPPLIER_DISCOUNT_PERCENT)) / 100;
    }

    public function calcBuyPrice(Product $product): float
    {
        return $product->supplierSalePrice
            * $this->getSupplierDiscountRatio()
            * $this->getCommissionRatio()
            + (int) $this->settings->get(Settings::ITEM_DELIVERY_PRICE);
    }

    /**
     * @param Product[] $products
     */
    public function calcTotalBuyPrice(array $products): float
    {
        $price = 0;
        foreach ($products as $product) {
            $price += $product->quantity * $this->calcBuyPrice($product);
        }

        return $price;
    }

    public function calcProfit(Product $product): float
    {
        return $product->salePrice - $this->calcBuyPrice($product);
    }
}

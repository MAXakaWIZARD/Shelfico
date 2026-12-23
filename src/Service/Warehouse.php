<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Product;
use App\Repo\ProductsRepo;
use App\Utils\Money;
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

        $stockFilePath = $this->params->get('paths.stocks_export_file');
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
                $this->calcBuyPrice($product),
                $product->lastBuyPrice,
                $product->salePrice,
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

    public function calcBuyPrice(Product $product): Money
    {
        return new Money($product->supplierSalePrice)
            ->mul($this->getSupplierDiscountRatio())
            ->mul($this->getCommissionRatio())
            ->plus($this->settings->get(Settings::ITEM_DELIVERY_PRICE));
    }

    /**
     * @param Product[] $products
     */
    public function calcTotalBuyPrice(array $products): Money
    {
        $price = new Money();
        foreach ($products as $product) {
            $price = $price->plus(new Money($this->calcBuyPrice($product))->mul($product->quantity));
        }

        return $price;
    }

    /**
     * @param Product[] $products
     */
    public function calcTotalSalePrice(array $products): Money
    {
        $price = new Money();
        foreach ($products as $product) {
            $price = $price->plus(new Money($product->salePrice)->mul($product->quantity));
        }

        return $price;
    }

    public function calcProfit(Product $product): Money
    {
        return new Money($product->salePrice)
            ->minus($this->calcBuyPrice($product));
    }
}

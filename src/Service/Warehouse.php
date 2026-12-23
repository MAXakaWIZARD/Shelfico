<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Product;
use App\Repo\ProductsRepo;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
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

    protected function getCommissionRatio(): string
    {
        return BigDecimal::of($this->settings->get(Settings::PAYMENT_COMISSION_PERCENT))
            ->plus('100')
            ->dividedBy('100', 2, RoundingMode::HalfUp)
            ->toString();
    }

    protected function getSupplierDiscountRatio(): string
    {
        return BigDecimal::of('100')
            ->minus($this->settings->get(Settings::SUPPLIER_DISCOUNT_PERCENT))
            ->dividedBy('100', 2, RoundingMode::HalfUp)
            ->toString();
    }

    public function calcBuyPrice(Product $product): string
    {
        return BigDecimal::of($product->supplierSalePrice)
            ->multipliedBy($this->getSupplierDiscountRatio())
            ->multipliedBy($this->getCommissionRatio())
            ->plus($this->settings->get(Settings::ITEM_DELIVERY_PRICE))
            ->toScale(2, RoundingMode::HalfUp)
            ->toString();
    }

    /**
     * @param Product[] $products
     */
    public function calcTotalBuyPrice(array $products): string
    {
        $price = BigDecimal::of('0');
        foreach ($products as $product) {
            $price = BigDecimal::of($this->calcBuyPrice($product))
                ->multipliedBy($product->quantity)
                ->plus($price);
        }

        return $price->toScale(2, RoundingMode::HalfUp)->toString();
    }

    /**
     * @param Product[] $products
     */
    public function calcTotalSalePrice(array $products): string
    {
        $price = BigDecimal::of('0');
        foreach ($products as $product) {
            $price = BigDecimal::of($product->salePrice)
                ->multipliedBy($product->quantity)
                ->plus($price);
        }

        return $price->toScale(2, RoundingMode::HalfUp)->toString();
    }

    public function calcProfit(Product $product): string
    {
        return BigDecimal::of($product->salePrice)
            ->minus($this->calcBuyPrice($product))
            ->toScale(2, RoundingMode::HalfUp)
            ->toString();
    }
}

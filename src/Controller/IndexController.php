<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\DbVersion;
use App\Entity\Order;
use App\Entity\Product;
use App\Entity\Restock;
use App\Repo\DbVersionsRepo;
use App\Repo\OrdersRepo;
use App\Repo\ProductsRepo;
use App\Repo\RestocksRepo;
use App\Service\DbSync;
use App\Service\Warehouse;
use App\Utils\EnvChecker;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class IndexController extends AbstractController
{
    private DbSync $dbSync;
    private EnvChecker $envChecker;
    private Warehouse $warehouse;


    public function __construct(
        DbSync $dbSync,
        EnvChecker $envChecker,
        Warehouse $warehouse
    ) {
        $this->dbSync = $dbSync;
        $this->envChecker = $envChecker;
        $this->warehouse = $warehouse;
    }

    #[Route("/", name: "home")]
    public function indexAction(): Response
    {
        /** @var DbVersionsRepo $versionsRepo */
        $versionsRepo = $this->getRepo(DbVersion::class);
        $currentDbVersion = $versionsRepo->getCurrentVersion();

        if (
            $this->getParameter('kernel.environment') !== 'test'
            && $currentDbVersion < $this->dbSync->getLatestDbVersion()
        ) {
            return $this->redirectToRoute('db.import');
        }

        /** @var OrdersRepo $ordersRepo */
        $ordersRepo = $this->getRepo(Order::class);

        /** @var ProductsRepo $productsRepo */
        $productsRepo = $this->getRepo(Product::class);

        /** @var RestocksRepo $restocksRepo */
        $restocksRepo = $this->getRepo(Restock::class);

        $products = $productsRepo->getProductsForDashboard();

        $inStockSalePrice = $this->warehouse->calcTotalSalePrice($products);
        $inStockBuyPrice = $this->warehouse->calcTotalBuyPrice($products);
        $potentialProfit = BigDecimal::of($inStockSalePrice)
            ->minus($inStockBuyPrice)
            ->toScale(2, RoundingMode::HalfUp)
            ->toString();

        return $this->render('index/index.twig', [
            'currentDbVersion' => $currentDbVersion,
            'inStockSalePrice' => $inStockSalePrice,
            'inStockBuyPrice' => $inStockBuyPrice,
            'totalProfit' => $ordersRepo->getTotalProfit(),
            'potentialProfit' => $potentialProfit,
            'totalSpentAmount' => $restocksRepo->getTotalSpentAmount(),
            'totalReceivedAmount' => $ordersRepo->getTotalSpentAmount(),
            'products' => $products,
        ]);
    }

    #[Route("/dashboard/tags-stats", name: "dashboard.tags-stats")]
    public function tagsStatsAction(): Response
    {
        /** @var ProductsRepo $repo */
        $repo = $this->getRepo(Product::class);

        return $this->render('index/dashboard/tags-stats.twig', [
            'tagsStats' => $repo->getTagsStats(),
        ]);
    }

    #[Route("/env-check", name: "env.check")]
    public function envCheckAction(): Response
    {
        return $this->render('index/env-check.twig', [
            'env' => $this->envChecker->getEnvVars(),
        ]);
    }
}

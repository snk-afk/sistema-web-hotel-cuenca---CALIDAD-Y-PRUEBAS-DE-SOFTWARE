<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Support\Config;
use App\Support\Router;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FrontControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Config::clear();
        Config::load(dirname(__DIR__, 2));
    }

    public function testFrontControllerWebRoutesDispatch(): void
    {
        /** @var Router $router */
        $router = require dirname(__DIR__, 2) . '/routes/web.php';

        ob_start();
        $response = $router->dispatch('GET', '/api/status');
        $output = (string) ob_get_clean();

        $this->assertStringContainsString('CS-Hotel API Active', $output);
    }

    #[DataProvider('removedRoutesProvider')]
    public function testRemovedModuleRoutesReturnNotFound(string $method, string $path): void
    {
        /** @var Router $router */
        $router = require dirname(__DIR__, 2) . '/routes/web.php';

        http_response_code(200);
        ob_start();
        $router->dispatch($method, $path);
        $output = (string) ob_get_clean();

        $this->assertSame(404, http_response_code());
        $this->assertStringContainsString('Not Found', $output);
    }

    /** @return array<string, array{string, string}> */
    public static function removedRoutesProvider(): array
    {
        return [
            'egresos' => ['GET', '/egresos'],
            'comprobantes' => ['GET', '/comprobantes'],
            'descarga de comprobantes' => ['GET', '/comprobantes/download'],
            'consulta de egresos' => ['GET', '/api/expenses'],
            'registro de egresos' => ['POST', '/api/expenses'],
            'consulta de otros ingresos' => ['GET', '/api/other-incomes'],
            'registro de otros ingresos' => ['POST', '/api/other-incomes'],
            'consulta de comprobantes' => ['GET', '/api/invoices'],
            'emisión manual de comprobantes' => ['POST', '/api/invoices/issue'],
        ];
    }

    public function testSidebarDoesNotExposeRemovedModules(): void
    {
        $sidebar = (string) file_get_contents(dirname(__DIR__, 2) . '/views/layouts/sidebar.php');

        $this->assertStringNotContainsString('/egresos', $sidebar);
        $this->assertStringNotContainsString('/comprobantes', $sidebar);
        $this->assertStringNotContainsString('Facturación SUNAT', $sidebar);
    }
}

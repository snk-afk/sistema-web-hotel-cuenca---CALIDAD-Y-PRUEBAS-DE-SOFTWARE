<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\InvoiceService;

final class InvoiceController
{
    private InvoiceService $invoice_service;

    public function __construct(?InvoiceService $invoice_service = null)
    {
        $this->invoice_service = $invoice_service ?? new InvoiceService();
    }

    public function escpos(int $id): void
    {
        $invoice = $this->invoice_service->getInvoiceById($id);

        if ($invoice === null) {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Comprobante no encontrado']);
            return;
        }

        $open_drawer = isset($_GET['open_drawer']) && $_GET['open_drawer'] === '1';
        $raw_binary = \App\Support\EscPosFormatter::formatInvoice(
            $invoice,
            open_drawer: $open_drawer,
            cut_paper: true
        );

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: inline; filename="' . $invoice->full_number . '.bin"');
        echo $raw_binary;
    }
}

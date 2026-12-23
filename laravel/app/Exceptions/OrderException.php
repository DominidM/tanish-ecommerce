<?php

namespace App\Exceptions;

use RuntimeException;

class OrderException extends RuntimeException
{
    public static function quoteNotFound(): self
    {
        return new self('La cotización ya no existe.');
    }

    public static function quoteAlreadyConverted(): self
    {
        return new self('La cotización ya fue convertida en pedido.');
    }

    public static function quoteNotOpen(): self
    {
        return new self('La cotización no está disponible para convertirse en pedido.');
    }

    public static function emptyQuote(): self
    {
        return new self('La cotización no tiene productos.');
    }

    public static function productUnavailable(int $productId): self
    {
        return new self("El producto #{$productId} ya no está disponible.");
    }

    public static function insufficientStock(string $productName): self
    {
        return new self("No hay stock suficiente para {$productName}.");
    }
}

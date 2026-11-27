<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Exceptions;
final class TransportException extends \RuntimeException
{
    public function __construct(string $message, public readonly bool $resultMayBeIndeterminate, ?\Throwable $previous = null) { parent::__construct($message, 0, $previous); }
}

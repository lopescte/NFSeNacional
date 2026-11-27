<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Tests\Unit;

use Lopescte\NfseNacional\Import\SourceArtifact;
use PHPUnit\Framework\TestCase;

final class SourceArtifactTest extends TestCase
{
    public function testCalculatesAndValidatesChecksum(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'nfse-source-');
        self::assertNotFalse($path);
        file_put_contents($path, "official-fixture\n");
        try {
            $source = SourceArtifact::fromFile($path, 'fixture', '1.0', 'https://www.gov.br/nfse/fixture');
            self::assertSame(hash_file('sha256', $path), $source->sha256);
            $source->assertFileMatches($path);
        } finally {
            unlink($path);
        }
    }
}


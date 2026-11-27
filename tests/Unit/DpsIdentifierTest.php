<?php
declare(strict_types=1);
namespace Lopescte\NfseNacional\Tests\Unit;
use Lopescte\NfseNacional\DTO\DpsIdentifier;
use PHPUnit\Framework\TestCase;
final class DpsIdentifierTest extends TestCase
{public function testBuildsOfficialIdentifier():void{$id=new DpsIdentifier('2905206','2','20242680000167','1','1');self::assertSame(45,strlen((string)$id));self::assertSame('DPS290520622024268000016700001000000000000001',(string)$id);}}

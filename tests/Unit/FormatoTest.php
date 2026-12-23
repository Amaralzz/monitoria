<?php

namespace Tests\Unit;

use App\Support\Formato;
use PHPUnit\Framework\TestCase;

class FormatoTest extends TestCase
{
    public function test_formata_notas_no_padrao_brasileiro_sem_zeros_sobrando(): void
    {
        $this->assertSame('60', Formato::nota('60.00'));
        $this->assertSame('2,5', Formato::nota(2.5));
        $this->assertSame('7,25', Formato::nota('7.25'));
        $this->assertSame('100', Formato::nota(100));
        $this->assertSame('1.000', Formato::nota(1000));
        $this->assertSame('0', Formato::nota(0));
        $this->assertSame('—', Formato::nota(null));
    }
}

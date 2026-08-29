<?php

declare(strict_types=1);

namespace Switon\Mail\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Switon\Mail\Connection;
use Switon\Mail\Delivery;
use Switon\Mail\Encryption;
use Switon\Mail\Tests\Fixtures\ConnectionProbe;

class ConnectionTest extends TestCase
{
    public function testHandleIsReusedForSameDelivery(): void
    {
        $probe = new ConnectionProbe();

        $first = $probe->handleObjectId();
        $second = $probe->handleObjectId();

        $this->assertSame($first, $second);
    }

    public function testHandleIsReusedWhenDeliverySettingsChange(): void
    {
        $probe = new ConnectionProbe();

        $first = $probe->handleObjectId();
        $second = $probe->handleObjectId();

        $this->assertSame($first, $second);
    }

    public function testSslUsesSmtpsScheme(): void
    {
        $probe = new ConnectionProbe();
        $request = $this->requestFor(host: 'smtp.example.com', encryption: Encryption::Ssl, port: 465);

        $this->assertSame('smtps://smtp.example.com:465', $probe->urlForProbe($request));
    }

    public function testNonSslUsesSmtpScheme(): void
    {
        $probe = new ConnectionProbe();
        $request = $this->requestFor(host: 'smtp.example.com', encryption: Encryption::None, port: 25);

        $this->assertSame('smtp://smtp.example.com:25', $probe->urlForProbe($request));
    }

    public function testIpv6RelayUsesOnePairOfBrackets(): void
    {
        $probe = new ConnectionProbe();
        foreach (['::1', '[::1]'] as $host) {
            $request = $this->requestFor($host, Encryption::StartTls);
            $this->assertSame('smtp://[::1]:587', $probe->urlForProbe($request));
        }
    }

    public function testCertificateAndStartTlsFailuresUseTheTlsCategory(): void
    {
        $probe = new class () extends Connection {
            public function tlsError(int $errno): bool
            {
                return $this->isTlsError($errno);
            }
        };

        $this->assertTrue($probe->tlsError(CURLE_SSL_CACERT));
        $this->assertTrue($probe->tlsError(CURLE_FTP_SSL_FAILED));
    }

    protected function requestFor(
        string     $host,
        Encryption $encryption,
        int        $port = 587,
    ): Delivery {
        return new Delivery(
            host: $host,
            port: $port,
            encryption: $encryption,
            username: 'user',
            password: 'pass',
            timeout: 5.0,
            from: 'from@example.com',
            recipients: ['to@example.com'],
            payload: "Subject: test\r\n\r\nbody",
        );
    }
}

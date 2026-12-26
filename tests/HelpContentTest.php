<?php

use PHPUnit\Framework\TestCase;

class HelpContentTest extends TestCase
{
    public function testHelpAndCreditsRoutesAreRegistered(): void
    {
        $routes = file_get_contents(__DIR__ . '/../routes/web.php');
        $this->assertNotFalse($routes);
        $this->assertStringContainsString("'/help'", $routes);
        $this->assertStringContainsString("'/credits'", $routes);
        $this->assertStringContainsString('HelpController', $routes);
    }

    public function testFaqViewCoversKeyTopics(): void
    {
        $faq = file_get_contents(__DIR__ . '/../src/Views/help/index.php');
        $this->assertNotFalse($faq);
        foreach (['Receive', 'Distribute', 'condemn', 'threshold', 'admin code', 'dark'] as $needle) {
            $this->assertStringContainsStringIgnoringCase($needle, $faq);
        }
    }

    public function testCreditsViewNamesTheDeveloper(): void
    {
        $credits = file_get_contents(__DIR__ . '/../src/Views/credits/index.php');
        $this->assertNotFalse($credits);
        $this->assertStringContainsString('Mr-Jai-Exe', $credits);
    }
}

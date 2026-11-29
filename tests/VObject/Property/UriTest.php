<?php

namespace Sabre\VObject\Property;

use PHPUnit\Framework\TestCase;
use Sabre\VObject\Reader;

class UriTest extends TestCase
{
    public function testAlwaysEncodeUriVCalendar(): void
    {
        // Apple iCal has issues with URL properties that don't have
        // VALUE=URI specified. We added a workaround to vobject that
        // ensures VALUE=URI always appears for these.
        $input = <<<ICS
BEGIN:VCALENDAR
VERSION:2.0
BEGIN:VEVENT
URL:http://example.org/
END:VEVENT
END:VCALENDAR
ICS;
        $output = Reader::read($input)->serialize();
        self::assertStringContainsString('URL;VALUE=URI:http://example.org/', $output);
    }

    public function testAlwaysEncodeLogoUriVCard(): void
    {
        $input = <<<VCARD
BEGIN:VCARD
VERSION:4.0
FN:x
LOGO:http://example.org/logo.png
END:VCARD
VCARD;
        $output = Reader::read($input)->serialize();
        self::assertStringContainsString('LOGO;VALUE=URI:http://example.org/logo.png', $output);
    }
}

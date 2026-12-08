<?php

namespace Sabre\VObject;

use PHPUnit\Framework\TestCase;
use Sabre\VObject\Component\VCard;

class VCardConverterTest extends TestCase
{
    use PHPUnitAssertions;

    /**
     * @throws InvalidDataException
     */
    public function testConvert30to40(): void
    {
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:3.0
        PRODID:foo
        FN;CHARSET=UTF-8:Steve
        TEL;TYPE=PREF,HOME:+1 555 666 777
        ITEM1.TEL:+1 444 555 666
        ITEM1.X-ABLABEL:CustomLabel
        PHOTO;ENCODING=b;TYPE=JPEG,HOME:Zm9v
        PHOTO;ENCODING=b;TYPE=GIF:Zm9v
        PHOTO;X-PARAM=FOO;ENCODING=b;TYPE=PNG:Zm9v
        PHOTO;VALUE=URI:http://example.org/foo.png
        X-ABShowAs:COMPANY
        END:VCARD
        IN_WRAP;

        $output = <<<OUT
BEGIN:VCARD
VERSION:4.0
FN:Steve
TEL;PREF=1;TYPE=HOME:+1 555 666 777
ITEM1.TEL:+1 444 555 666
ITEM1.X-ABLABEL:CustomLabel
PHOTO;TYPE=HOME:data:image/jpeg;base64,Zm9v
PHOTO:data:image/gif;base64,Zm9v
PHOTO;X-PARAM=FOO:data:image/png;base64,Zm9v
PHOTO:http://example.org/foo.png
KIND:ORG
END:VCARD
OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    /**
     * @throws InvalidDataException
     */
    public function testConvert40to40(): void
    {
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:4.0
        FN:Steve
        TEL;PREF=1;TYPE=HOME:+1 555 666 777
        PHOTO;VALUE=URI:data:image/jpeg;base64\\,Zm9v
        PHOTO:data:image/gif;base64,Zm9v
        PHOTO;X-PARAM=FOO:data:image/png;base64,Zm9v
        PHOTO:http://example.org/foo.png
        END:VCARD
        
        IN_WRAP;

        $output = <<<OUT
BEGIN:VCARD
VERSION:4.0
FN:Steve
TEL;PREF=1;TYPE=HOME:+1 555 666 777
PHOTO;VALUE=URI:data:image/jpeg;base64\\,Zm9v
PHOTO:data:image/gif;base64,Zm9v
PHOTO;X-PARAM=FOO:data:image/png;base64,Zm9v
PHOTO:http://example.org/foo.png
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    /**
     * @throws InvalidDataException
     */
    public function testConvert21to40(): void
    {
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:2.1
        N:Family;Johnson
        FN:Johnson Family
        TEL;HOME;VOICE:555-12345-345
        ADR;HOME:;;100 Street Lane;Saubel Beach;ON;H0H0H0
        LABEL;HOME;ENCODING=QUOTED-PRINTABLE:100 Street Lane=0D=0ASaubel Beach,
         ON H0H0H0
        REV:20110731T040251Z
        UID:12345678
        END:VCARD
        IN_WRAP;

        $output = <<<OUT
BEGIN:VCARD
VERSION:4.0
N:Family;Johnson;;;
FN:Johnson Family
TEL;TYPE=HOME,VOICE:555-12345-345
ADR;TYPE=HOME:;;100 Street Lane;Saubel Beach;ON;H0H0H0;
REV:20110731T040251Z
UID:12345678
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    /**
     * @throws InvalidDataException
     */
    public function testConvert30to30(): void
    {
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:3.0
        PRODID:foo
        FN;CHARSET=UTF-8:Steve
        TEL;TYPE=PREF,HOME:+1 555 666 777
        PHOTO;ENCODING=b;TYPE=JPEG:Zm9v
        PHOTO;ENCODING=b;TYPE=GIF:Zm9v
        PHOTO;X-PARAM=FOO;ENCODING=b;TYPE=PNG:Zm9v
        PHOTO;VALUE=URI:http://example.org/foo.png
        END:VCARD
        
        IN_WRAP;

        $output = <<<OUT
BEGIN:VCARD
VERSION:3.0
PRODID:foo
FN;CHARSET=UTF-8:Steve
TEL;TYPE=PREF,HOME:+1 555 666 777
PHOTO;ENCODING=b;TYPE=JPEG:Zm9v
PHOTO;ENCODING=b;TYPE=GIF:Zm9v
PHOTO;X-PARAM=FOO;ENCODING=b;TYPE=PNG:Zm9v
PHOTO;VALUE=URI:http://example.org/foo.png
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD30);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    /**
     * @throws InvalidDataException
     */
    public function testConvert40to30(): void
    {
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:4.0
        PRODID:foo
        FN:Steve
        TEL;PREF=1;TYPE=HOME:+1 555 666 777
        PHOTO;VALUE=URI:data:image/jpeg;base64\\,Zm9v
        PHOTO:data:image/gif,foo
        PHOTO;X-PARAM=FOO:data:image/png;base64,Zm9v
        PHOTO:http://example.org/foo.png
        KIND:ORG
        END:VCARD
        
        IN_WRAP;

        $output = <<<OUT
BEGIN:VCARD
VERSION:3.0
FN:Steve
TEL;TYPE=PREF,HOME:+1 555 666 777
PHOTO;ENCODING=b;TYPE=JPEG:Zm9v
PHOTO;ENCODING=b;TYPE=GIF:Zm9v
PHOTO;ENCODING=b;TYPE=PNG;X-PARAM=FOO:Zm9v
PHOTO;VALUE=URI:http://example.org/foo.png
X-ABSHOWAS:COMPANY
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD30);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    /**
     * @throws InvalidDataException
     */
    public function testConvertGroupCard(): void
    {
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:3.0
        PRODID:foo
        X-ADDRESSBOOKSERVER-KIND:GROUP
        X-ADDRESSBOOKSERVER-MEMBER:mailto:someone@example.com
        X-ADDRESSBOOKSERVER-MEMBER:mailto:sometwo@example.com
        END:VCARD
        
        IN_WRAP;

        $output = <<<OUT
BEGIN:VCARD
VERSION:4.0
KIND:GROUP
MEMBER:mailto:someone@example.com
MEMBER:mailto:sometwo@example.com
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );

        $input = $output;
        $output = <<<OUT
BEGIN:VCARD
VERSION:3.0
X-ADDRESSBOOKSERVER-KIND:GROUP
X-ADDRESSBOOKSERVER-MEMBER:mailto:someone@example.com
X-ADDRESSBOOKSERVER-MEMBER:mailto:sometwo@example.com
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD30);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    /**
     * @throws InvalidDataException
     */
    public function testBDAYConversion()
    {
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:3.0
        PRODID:foo
        BDAY;X-APPLE-OMIT-YEAR=1604:1604-04-16
        END:VCARD
        
        IN_WRAP;

        $output = <<<OUT
BEGIN:VCARD
VERSION:4.0
BDAY:--04-16
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );

        $input = $output;
        $output = <<<OUT
BEGIN:VCARD
VERSION:3.0
BDAY;X-APPLE-OMIT-YEAR=1604:1604-04-16
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD30);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    /**
     * @throws InvalidDataException
     */
    public function testUnknownSourceVCardVersion(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:4.2
        PRODID:foo
        FN;CHARSET=UTF-8:Steve
        TEL;TYPE=PREF,HOME:+1 555 666 777
        ITEM1.TEL:+1 444 555 666
        ITEM1.X-ABLABEL:CustomLabel
        PHOTO;ENCODING=b;TYPE=JPEG,HOME:Zm9v
        PHOTO;ENCODING=b;TYPE=GIF:Zm9v
        PHOTO;X-PARAM=FOO;ENCODING=b;TYPE=PNG:Zm9v
        PHOTO;VALUE=URI:http://example.org/foo.png
        X-ABShowAs:COMPANY
        END:VCARD
        
        IN_WRAP;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard->convert(Document::VCARD40);
    }

    /**
     * @throws InvalidDataException
     */
    public function testUnknownTargetVCardVersion()
    {
        $this->expectException(\InvalidArgumentException::class);
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:3.0
        PRODID:foo
        END:VCARD
        
        IN_WRAP;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard->convert(Document::VCARD21);
    }

    /**
     * @throws InvalidDataException
     */
    public function testConvertIndividualCard(): void
    {
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:4.0
        PRODID:foo
        KIND:INDIVIDUAL
        END:VCARD
        
        IN_WRAP;

        $output = <<<OUT
BEGIN:VCARD
VERSION:3.0
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD30);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );

        $input = $output;
        $output = <<<OUT
BEGIN:VCARD
VERSION:4.0
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    /**
     * @throws InvalidDataException
     */
    public function testAnniversary(): void
    {
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:4.0
        ITEM1.ANNIVERSARY:20081210
        END:VCARD
        
        IN_WRAP;

        $output = <<<'OUT'
BEGIN:VCARD
VERSION:3.0
ITEM1.X-ABDATE;VALUE=DATE-AND-OR-TIME:20081210
ITEM1.X-ABLABEL:_$!<Anniversary>!$_
ITEM1.X-ANNIVERSARY;VALUE=DATE-AND-OR-TIME:20081210
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD30);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );

        // Swapping input and output
        [$input, $output] = [
            $output,
            $input,
        ];

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    /**
     * @throws InvalidDataException
     */
    public function testMultipleAnniversaries(): void
    {
        $input = <<<IN_WRAP
        BEGIN:VCARD
        VERSION:4.0
        ITEM1.ANNIVERSARY:20081210
        ITEM2.ANNIVERSARY:20091210
        ITEM3.ANNIVERSARY:20101210
        END:VCARD
        
        IN_WRAP;

        $output = <<<'OUT'
BEGIN:VCARD
VERSION:3.0
ITEM1.X-ABDATE;VALUE=DATE-AND-OR-TIME:20081210
ITEM1.X-ABLABEL:_$!<Anniversary>!$_
ITEM1.X-ANNIVERSARY;VALUE=DATE-AND-OR-TIME:20081210
ITEM2.X-ABDATE;VALUE=DATE-AND-OR-TIME:20091210
ITEM2.X-ABLABEL:_$!<Anniversary>!$_
ITEM2.X-ANNIVERSARY;VALUE=DATE-AND-OR-TIME:20091210
ITEM3.X-ABDATE;VALUE=DATE-AND-OR-TIME:20101210
ITEM3.X-ABLABEL:_$!<Anniversary>!$_
ITEM3.X-ANNIVERSARY;VALUE=DATE-AND-OR-TIME:20101210
END:VCARD

OUT;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD30);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );

        // Swapping input and output
        [$input, $output] = [
            $output,
            $input,
        ];

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    /**
     * @throws InvalidDataException
     */
    public function testNoLabel(): void
    {
        $input = <<<VCF
BEGIN:VCARD
VERSION:3.0
UID:foo
N:Doe;John;;;
FN:John Doe
item1.X-ABDATE;type=pref:2008-12-11
END:VCARD

VCF;

        $vcard = Reader::read($input);

        self::assertInstanceOf(VCard::class, $vcard);
        /** @var VCard $vcard */
        $vcard = $vcard->convert(Document::VCARD40);
        $vcard = $vcard->serialize();

        /** @var VCard $converted */
        $converted = Reader::read($vcard);
        $converted->validate();

        $version = Version::VERSION;

        $expected = <<<VCF
BEGIN:VCARD
VERSION:4.0
PRODID:-//Sabre//Sabre VObject $version//EN
UID:foo
N:Doe;John;;;
FN:John Doe
ITEM1.X-ABDATE;PREF=1:2008-12-11
END:VCARD

VCF;

        self::assertEquals($expected, str_replace("\r", '', $vcard));
    }

    /**
     * @throws InvalidDataException
     */
    public function testPhoneNumberValueTypeGetsRemoved(): void
    {
        $input = <<<VCF
BEGIN:VCARD
VERSION:3.0
UID:foo
FN:John Doe
TEL;TYPE=HOME;VALUE=PHONE-NUMBER:+1234
END:VCARD

VCF;

        $output = <<<VCF
BEGIN:VCARD
VERSION:4.0
UID:foo
FN:John Doe
TEL;TYPE=HOME:+1234
END:VCARD
VCF;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);

        self::assertVObjectEqualsVObject(
            $output,
            $vcard
        );
    }

    public function testImageTypesArePreservedDuringBinaryConversion(): void
    {
        $input = <<<VCF
BEGIN:VCARD
VERSION:3.0
FN:John Doe
PHOTO;ENCODING=b;TYPE=HEIC:Zm9v
PHOTO;ENCODING=b;TYPE=JPG:Zm9v
END:VCARD
VCF;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);
        $serialized = $vcard->serialize();

        self::assertStringContainsString('PHOTO;VALUE=URI:data:image/heic;base64\\,Zm9v', $serialized);
        self::assertStringContainsString('PHOTO;VALUE=URI:data:image/jpeg;base64\\,Zm9v', $serialized);

        /** @var VCard $vcard */
        $vcard = Reader::read($serialized);
        $vcard = $vcard->convert(Document::VCARD30);
        $serialized = $vcard->serialize();

        self::assertStringContainsString('PHOTO;ENCODING=b;TYPE=HEIC:Zm9v', $serialized);
        self::assertStringContainsString('PHOTO;ENCODING=b;TYPE=JPEG:Zm9v', $serialized);
    }

    public function testUnlistedAndExplicitImageTypesAreConverted(): void
    {
        $input = <<<VCF
BEGIN:VCARD
VERSION:3.0
FN:John Doe
PHOTO;ENCODING=b;TYPE=X-CUSTOM:Zm9v
PHOTO;ENCODING=b;TYPE=image/AVIF:Zm9v
PHOTO;ENCODING=b;TYPE=SVG+XML:Zm9v
END:VCARD
VCF;

        /** @var VCard $vcard */
        $vcard = Reader::read($input);
        $vcard = $vcard->convert(Document::VCARD40);
        $serialized = $vcard->serialize();

        self::assertStringContainsString('PHOTO;VALUE=URI:data:image/x-custom;base64\\,Zm9v', $serialized);
        self::assertStringContainsString('PHOTO;VALUE=URI:data:image/avif;base64\\,Zm9v', $serialized);
        self::assertStringContainsString('PHOTO;VALUE=URI:data:image/svg+xml;base64\\,Zm9v', $serialized);

        /** @var VCard $vcard */
        $vcard = Reader::read($serialized);
        $vcard = $vcard->convert(Document::VCARD30);
        $serialized = $vcard->serialize();

        self::assertStringContainsString('PHOTO;ENCODING=b;TYPE=X-CUSTOM:Zm9v', $serialized);
        self::assertStringContainsString('PHOTO;ENCODING=b;TYPE=AVIF:Zm9v', $serialized);
        self::assertStringContainsString('PHOTO;ENCODING=b;TYPE="SVG+XML":Zm9v', $serialized);
    }
}

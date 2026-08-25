<?php
declare(strict_types=1);

namespace Doukkane\Tests\Unit;

use Doukkane\Helpers\Validator;
use PHPUnit\Framework\TestCase;

class ValidatorTest extends TestCase
{
    public function testRequiredPassesWithValidData(): void
    {
        $v = new Validator(['name' => 'Test']);
        $v->required('name');
        $this->assertFalse($v->fails());
    }

    public function testRequiredFailsWhenMissing(): void
    {
        $v = new Validator([]);
        $v->required('name', 'Nom');
        $this->assertTrue($v->fails());
        $this->assertStringContainsString('Nom', $v->firstError());
    }

    public function testRequiredFailsWhenEmptyString(): void
    {
        $v = new Validator(['name' => '   ']);
        $v->required('name');
        $this->assertTrue($v->fails());
    }

    public function testStringPassesWithValidLength(): void
    {
        $v = new Validator(['name' => 'Short']);
        $v->string('name', 10);
        $this->assertFalse($v->fails());
    }

    public function testStringFailsWhenTooLong(): void
    {
        $v = new Validator(['name' => str_repeat('a', 256)]);
        $v->string('name', 255);
        $this->assertTrue($v->fails());
    }

    public function testStringFailsWhenNotString(): void
    {
        $v = new Validator(['name' => 123]);
        $v->string('name');
        $this->assertTrue($v->fails());
    }

    public function testEmailPassesWithValidEmail(): void
    {
        $v = new Validator(['email' => 'test@example.com']);
        $v->email('email');
        $this->assertFalse($v->fails());
    }

    public function testEmailFailsWithInvalidEmail(): void
    {
        $v = new Validator(['email' => 'not-an-email']);
        $v->email('email');
        $this->assertTrue($v->fails());
    }

    public function testEmailPassesWhenNotProvided(): void
    {
        $v = new Validator([]);
        $v->email('email');
        $this->assertFalse($v->fails());
    }

    public function testNumericPassesWithValidNumber(): void
    {
        $v = new Validator(['price' => 42.5]);
        $v->numeric('price');
        $this->assertFalse($v->fails());
    }

    public function testNumericFailsWhenNotNumeric(): void
    {
        $v = new Validator(['price' => 'abc']);
        $v->numeric('price');
        $this->assertTrue($v->fails());
    }

    public function testNumericFailsBelowMin(): void
    {
        $v = new Validator(['price' => -1]);
        $v->numeric('price', 0);
        $this->assertTrue($v->fails());
    }

    public function testNumericFailsAboveMax(): void
    {
        $v = new Validator(['price' => 100]);
        $v->numeric('price', 0, 50);
        $this->assertTrue($v->fails());
    }

    public function testIntegerPassesWithValidInteger(): void
    {
        $v = new Validator(['qty' => 5]);
        $v->integer('qty');
        $this->assertFalse($v->fails());
    }

    public function testIntegerFailsWithFloat(): void
    {
        $v = new Validator(['qty' => 5.5]);
        $v->integer('qty');
        $this->assertTrue($v->fails());
    }

    public function testInArrayPassesWithAllowedValue(): void
    {
        $v = new Validator(['status' => 'active']);
        $v->inArray('status', ['active', 'inactive']);
        $this->assertFalse($v->fails());
    }

    public function testInArrayFailsWithDisallowedValue(): void
    {
        $v = new Validator(['status' => 'deleted']);
        $v->inArray('status', ['active', 'inactive']);
        $this->assertTrue($v->fails());
    }

    public function testBooleanPassesWithValidValue(): void
    {
        $v = new Validator(['active' => true]);
        $v->boolean('active');
        $this->assertFalse($v->fails());

        $v2 = new Validator(['active' => 0]);
        $v2->boolean('active');
        $this->assertFalse($v2->fails());
    }

    public function testBooleanFailsWithInvalidValue(): void
    {
        $v = new Validator(['active' => 'yes']);
        $v->boolean('active');
        $this->assertTrue($v->fails());
    }

    public function testMultipleErrorsCollected(): void
    {
        $v = new Validator([]);
        $v->required('name', 'Nom');
        $v->required('email', 'Email');
        $v->email('email');
        $this->assertTrue($v->fails());
        $this->assertCount(2, $v->errors());
    }

    public function testChainingWorks(): void
    {
        $v = new Validator(['nom' => 'Test', 'email' => 'ok@test.com', 'prix' => 10]);
        $v->required('nom')->string('nom')
          ->required('email')->email('email')
          ->required('prix')->numeric('prix', 0, 1000);
        $this->assertFalse($v->fails());
    }
}

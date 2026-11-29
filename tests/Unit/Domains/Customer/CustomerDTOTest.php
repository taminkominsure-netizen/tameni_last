<?php

namespace Tests\Unit\Domains\Customer;

use App\Domains\Customer\DTO\CustomerDTO;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for CustomerDTO.
 */
final class CustomerDTOTest extends TestCase
{
    public function test_creates_from_array_with_national_id(): void
    {
        $dto = CustomerDTO::fromArray([
            'national_id' => '1234567890',
            'first_name' => 'أحمد',
            'last_name' => 'محمد',
            'email' => 'ahmed@test.com',
            'mobile_number' => '0501234567',
        ]);

        $this->assertEquals('1234567890', $dto->nationalId);
        $this->assertEquals('أحمد', $dto->firstName);
        $this->assertEquals('محمد', $dto->lastName);
    }

    public function test_creates_from_array_with_national_number(): void
    {
        $dto = CustomerDTO::fromArray([
            'national_number' => '9876543210',
            'first_name' => 'عمر',
        ]);

        $this->assertEquals('9876543210', $dto->nationalId);
        $this->assertEquals('عمر', $dto->firstName);
    }

    public function test_optional_fields_default_to_null(): void
    {
        $dto = CustomerDTO::fromArray([
            'national_id' => '1234567890',
            'first_name' => 'أحمد',
        ]);

        $this->assertNull($dto->lastName);
        $this->assertNull($dto->email);
        $this->assertNull($dto->mobileNumber);
        $this->assertNull($dto->birthDate);
        $this->assertNull($dto->id);
    }

    public function test_to_array_filters_null_values(): void
    {
        $dto = new CustomerDTO(
            nationalId: '1234567890',
            firstName: 'أحمد',
        );

        $array = $dto->toArray();

        $this->assertArrayHasKey('national_number', $array);
        $this->assertArrayHasKey('first_name', $array);
        // Null values should be filtered
        $this->assertArrayNotHasKey('email', $array);
    }
}

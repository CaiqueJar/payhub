<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_password_is_hashed(): void
    {
        $user = new User(['password' => 'secret']);

        $this->assertNotSame('secret', $user->password);
        $this->assertTrue(Hash::check('secret', $user->password));
    }
}

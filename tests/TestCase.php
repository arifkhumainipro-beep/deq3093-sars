<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function user(string $name): User
    {
        $lookup = $name === 'aminah' ? 'izzati' : $name;

        return User::where('email', 'like', $lookup.'@%')
            ->orWhere('name', 'like', '%'.$lookup.'%')
            ->firstOrFail();
    }
}

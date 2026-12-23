<?php

namespace Parental\Tests\Features;

use Database\Factories\ModeratorFactory;
use Database\Factories\UserFactory;
use Parental\Tests\Models\Factories\Admin;
use Parental\Tests\Models\Factories\Guest;
use Parental\Tests\Models\Factories\Moderator;
use Parental\Tests\Models\Factories\User;
use Parental\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ParentFactoryTest extends TestCase
{
    #[Test]
    public function child_uses_the_parent_factory()
    {
        $admin = Admin::factory()->create();

        $this->assertInstanceOf(UserFactory::class, Admin::factory());
        $this->assertInstanceOf(Admin::class, $admin);
        $this->assertInstanceOf(Admin::class, User::find($admin->id));
    }

    #[Test]
    public function type_uses_the_child_types_alias()
    {
        $this->assertSame('admin', Admin::factory()->make()->type);
        $this->assertSame('admin', Admin::factory()->create()->fresh()->type);
    }

    #[Test]
    public function type_defaults_to_the_fully_qualified_class_name()
    {
        $this->assertSame(Guest::class, Guest::factory()->make()->type);
        $this->assertSame(Guest::class, Guest::factory()->create()->fresh()->type);
    }

    #[Test]
    public function count_and_state_arguments_are_supported()
    {
        $admins = Admin::factory()->count(2)->create();

        $this->assertCount(2, $admins);
        $this->assertContainsOnlyInstancesOf(Admin::class, $admins);
        $this->assertCount(2, Admin::factory(2)->make());
        $this->assertSame('other', Admin::factory(['type' => 'other'])->make()->type);
    }

    #[Test]
    public function child_with_its_own_factory_uses_it()
    {
        $this->assertInstanceOf(ModeratorFactory::class, Moderator::factory());
        $this->assertInstanceOf(Moderator::class, Moderator::factory()->create());
    }

    #[Test]
    public function parent_factory_is_unchanged()
    {
        $user = User::factory()->create();

        $this->assertSame(User::class, get_class($user));
        $this->assertNull($user->type);
    }
}

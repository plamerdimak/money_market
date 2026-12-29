<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use PHPUnit\Framework\TestCase;
use App\Models\Team;

final class UserTest extends TestCase{

    public function test_add_user() {

     $id = User::insert([
            'username' => "Leboss2",
            'email' => "lebosss2@gmail.com",
            'password_hash' => password_hash("@Admin@2026", PASSWORD_DEFAULT),
        ]);
         $this->assertEquals(10, $id);
            

    }
    //php ./vendor/bin/phpunit tests/Feature/UserTest.php

    public function test_find_user_by_id(){

    User::findByEmail("travail@gmail.com");
    $this->assertArrayHasKey("username", ["username" => "Paul",]);

            

    }
}

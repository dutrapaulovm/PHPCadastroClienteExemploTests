<?php

use PHPUnit\Framework\TestCase;
use App\Models\Client;
use App\Core\Database;

class ClientTest extends TestCase
{
    protected function setUp(): void
    {
        // Limpa o banco de dados antes de cada teste
        $pdo = Database::getConnection();
        $pdo->exec("DELETE FROM clients");
    }

    public function testCanCreateClient()
    {
        $client = new Client('John Doe', 'john@example.com', '123456789');
        $result = $client->save();
        
        $this->assertTrue($result);
        $this->assertNotNull($client->id);
    }

    public function testCanFindClient()
    {
        $client = new Client('Jane Doe', 'jane@example.com', '987654321');
        $client->save();

        $found = Client::find($client->id);
        $this->assertNotNull($found);
        $this->assertEquals('Jane Doe', $found['name']);
    }

    public function testCanUpdateClient()
    {
        $client = new Client('Alice', 'alice@example.com', '11111111');
        $client->save();

        $client->name = 'Alice Smith';
        $client->save();

        $found = Client::find($client->id);
        $this->assertEquals('Alice Smith', $found['name']);
    }

    public function testCanDeleteClient()
    {
        $client = new Client('Bob', 'bob@example.com', '22222222');
        $client->save();

        $id = $client->id;
        $result = Client::delete($id);
        
        $this->assertTrue($result);
        
        $found = Client::find($id);
        $this->assertNull($found);
    }
}
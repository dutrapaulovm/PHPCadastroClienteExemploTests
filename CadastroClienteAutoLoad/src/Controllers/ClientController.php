<?php

namespace App\Controllers;

use App\Models\Client;

class ClientController
{
    private function render($view, $data = [])
    {
        extract($data);
        ob_start();
        include __DIR__ . "/../Views/{$view}.php";
        $content = ob_get_clean();
        include __DIR__ . "/../Views/layout.php";
    }

    public function index()
    {
        $clients = Client::all();
        $this->render('client/index', ['clients' => $clients]);
    }

    public function create()
    {
        $this->render('client/create');
    }

    public function store()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';

        if (!empty($name) && !empty($email)) {
            $client = new Client($name, $email, $phone);
            $client->save();
        }
        
        header('Location: /');
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $clientData = Client::find((int)$id);
            if ($clientData) {
                $this->render('client/edit', ['client' => $clientData]);
                return;
            }
        }
        header('Location: /');
    }

    public function update()
    {
        $id = $_POST['id'] ?? null;
        if ($id) {
            $clientData = Client::find((int)$id);
            if ($clientData) {
                $client = new Client($_POST['name'] ?? '', $_POST['email'] ?? '', $_POST['phone'] ?? '');
                $client->id = (int)$id;
                $client->save();
            }
        }
        header('Location: /');
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            Client::delete((int)$id);
        }
        header('Location: /');
    }
}

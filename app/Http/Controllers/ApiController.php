<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function status()
    {
        return response()->json(
            [
                'status' => 'ok',
                'message' => 'status',
            ],
            200
        );
    }

    public function clients()
    {
        $clients = Client::paginate(10);

        return response()->json(
            [
                'status' => 'ok',
                'message' => 'api is running',
                'data' => $clients
            ],
            200
        );
    }

    public function clientById($id)
    {
        $client = Client::find($id);
        return response()->json(
            [
                'status' => 'ok',
                'message' => 'api is running',
                'data' => $client
            ],
            200
        );
    }

    public function getClient(Request $request)
    {
        if (!$request->id) {
            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'client is required',
                ],
                400
            );
        }

        $client = Client::find($request->id);
        return response()->json(
            [
                'status' => 'ok',
                'message' => 'client exist',
                'data' => $client
            ],
            200
        );
    }

    public function addClient(Request $request)
    {
        $client = new Client();
        $client->name = $request->name;
        $client->email = $request->email;
        $client->save();

        return response()->json(
            [
                'status' => 'ok',
                'message' => 'create success',
                'data' => $client
            ],
            200
        );
    }

    public function updateClient(Request $request)
    {

        if (!$request->id) {
            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'client is required',
                ],
                400
            );
        }

        $client = Client::find($request->id);
        $client->name = $request->name;
        $client->email = $request->email;
        $client->save();

        return response()->json(
            [
                'status' => 'ok',
                'message' => 'update client succefull',
                'data' => $client
            ],
            200
        );
    }

    public function deleteClient($id)
    {
        if (!$id) {
            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'client is required'
                ],
                400
            );
        }

        $client = Client::find($id);
        $client->delete();
        return response()->json(
            [
                'status' => 'ok',
                'message' => 'client deleted'
            ],
            200
        );
    }
}

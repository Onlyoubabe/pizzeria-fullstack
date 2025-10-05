<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Factories\ProductFactory;
use App\Models\Pizza;
use App\Models\Bebida;
use App\Models\Snack;
use App\Services\LoggerService; 

class ProductController extends Controller
{
    protected $logger;

    public function __construct()
    {
        $this->logger = LoggerService::getInstance();
    }

    
    public function index(Request $request)
    {
        $type = $request->query('type'); 
        switch ($type) {
            case 'pizza':
                return response()->json(Pizza::all());
            case 'bebida':
                return response()->json(Bebida::all());
            case 'snack':
                return response()->json(Snack::all());
            default:
                return response()->json(["error" => "Tipo no válido"], 400);
        }
    }

    
    public function store(Request $request)
    {
        $type = $request->input('type');
        $data = $request->all();
        $product = ProductFactory::create($type, $data);
        $product->save();

        $this->logger->log("Producto creado: {$type} - ID {$product->id}", "create");

        return response()->json($product, 201);
    }

    
    public function show(Request $request, $id)
    {
        $type = $request->query('type');
        $item = $this->getItemByType($type, $id);

        if (!$item) {
            return response()->json(["error" => "No encontrado"], 404);
        }

        return response()->json($item);
    }

    
    public function update(Request $request, $id)
    {
        $type = $request->query('type');
        $item = $this->getItemByType($type, $id);

        if (!$item) {
            return response()->json(["error" => "No encontrado"], 404);
        }

        $item->update($request->all());

        $this->logger->log("Producto actualizado: {$type} - ID {$id}", "update");

        return response()->json($item);
    }

    
    public function destroy(Request $request, $id)
    {
        $type = $request->query('type');
        $item = $this->getItemByType($type, $id);

        if (!$item) {
            return response()->json(["error" => "No encontrado"], 404);
        }

        $item->delete();

        $this->logger->log("Producto eliminado: {$type} - ID {$id}", "delete");

        return response()->json(["message" => "Eliminado correctamente"]);
    }

    
    private function getItemByType($type, $id)
    {
        switch ($type) {
            case 'pizza':
                return Pizza::find($id);
            case 'bebida':
                return Bebida::find($id);
            case 'snack':
                return Snack::find($id);
            default:
                return null;
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Producto;
use App\Models\Cliente;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsuarios = User::count();
        $totalProductos = Producto::count();
        $totalClientes = Cliente::count();
        
        return view('dashboard', compact('totalUsuarios', 'totalProductos', 'totalClientes'));
    }
}

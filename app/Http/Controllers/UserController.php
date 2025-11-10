<?php 
 
namespace App\Http\Controllers; 
 
use App\Models\User; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Hash; 
use Inertia\Inertia; 
 
class UserController extends Controller 
{ 
    public function index() 
    { 
        // Передаём props: users (пагинация) и title 
        return Inertia::render('Users/Index', [ 
            'title' => 'Список пользователей', 
            'users' => User::select('id', 'name', 'email')->orderBy('id', 'desc')->paginate(10), 
            'flash' => session('success'), // покажем флеш после создания 
        ]); 
    } 
 
    public function create() 
    { 
        // Пример передачи props на форму (например, список ролей) 
        return Inertia::render('Users/Create', [ 
            'title' => 'Новый пользователь', 
            'roles' => ['student', 'business'], // демо-данные для селекта 
        ]); 
    } 
 
    public function store(Request $request) 
    { 
        // Валидация входных данных 
        $data = $request->validate([ 
            'name'                  => ['required', 'string', 'min:2', 'max:50'], 
            'email'                 => ['required', 'email', 'max:255', 'unique:users,email'], 
            'password'              => ['required', 'string', 'min:8', 'confirmed'], // требует password_confirmation 
            'role'                  => ['nullable', 'in:student,business'], 
        ]); 
 
        // Создание пользователя 
        User::create([ 
            'name'     => $data['name'], 
            'email'    => $data['email'], 
            'password' => Hash::make($data['password']), 
        ]); 
 
        // Редирект на список с флеш-сообщением 
        return redirect()->route('users.index')->with('success', 'Пользователь успешно создан'); 
    } 
} 
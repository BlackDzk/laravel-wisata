<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    //index
    public function index(Request $request)
    {
        $query = User::query();

                                                      // Ambil nilai sort dan order dari request
        $sort  = $request->get('sort', 'created_at'); // default sort
        $order = $request->get('order', 'desc');      // default order

        // Validasi nama kolom dan order
        $allowedSorts = ['name', 'email', 'phone', 'role', 'created_at'];
        $allowedOrder = ['asc', 'desc'];

        if (in_array($sort, $allowedSorts) && in_array($order, $allowedOrder)) {
            $query->orderBy($sort, $order);
        }

        $users = DB::table('users')->when($request->keyword, function ($query) use ($request) {
            $query->where('name', 'like', "%{$request->keyword}%")
                ->orWhere('email', 'like', "%{$request->keyword}%")
                ->orWhere('phone', 'like', "%{$request->keyword}%");
        })->orderBy('id', 'desc')->paginate(10)->appends($request->query());

        // Ambil data paginated
        // $users = $query->paginate(10)->appends($request->query());

        return view('pages.users.index', compact('users', 'sort', 'order'));
    }

    //create
    public function create()
    {
        return view('pages.users.create');
    }

    //store
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'phone'    => 'required',
            'role'     => 'required',
        ]);

        User::create($request->all());
        return redirect()->route('users.index')->with('success', 'User created successfully');
    }

    //edit
    public function edit(User $user)
    {
        return view('pages.users.edit', compact('user'));
    }

    //update
    public function update(Request $request, User $user)
    {

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->role  = $request->role;
        $user->save();

        //check if phone is not empty
        if ($request->phone) {
            $user->update(['phone' => $request->phone]);
        }
        //check if password is not empty
        if ($request->password) {
            $user->update(['password' => Hash::make($request->password)]);
        }
        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    //destroy
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully');
    }
}

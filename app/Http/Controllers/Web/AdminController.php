<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Client;
use App\Models\Fixer;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function index()
    {
        $authId = Auth::user()->id;
        $admins = Admin::where('id', '!=', $authId)->paginate(9);
        $clients  = Client::withCount('orders')->paginate(9);
        $clients->getCollection()->each->append('age');

        $allFixers  = Fixer::paginate(9);
        $pendingFixers  = Fixer::where('approved', false)->paginate(9);
        $approvedFixers  = Fixer::where('approved', true)->paginate(9);
        $bannedFixers  = Fixer::where('is_banned', true)->paginate(9);

        $allOrders  = Order::with('client:id,name', 'fixer:id,name')->paginate(9);
        $pendingOrders  = Order::with('client:id,name', 'fixer:id,name')->where('status', 'pending')->paginate(9);
        $reviewingOrders  = Order::with('client:id,name', 'fixer:id,name')->where('status', 'reviewing')->paginate(9);
        $pricedOrders  = Order::with('client:id,name', 'fixer:id,name')->where('status', 'priced')->paginate(9);
        $acceptedOrders  = Order::with('client:id,name', 'fixer:id,name')->where('status', 'accepted')->paginate(9);
        $refusedOrders  = Order::with('client:id,name', 'fixer:id,name')->where('status', 'refused')->paginate(9);
        $finishedOrders  = Order::with('client:id,name', 'fixer:id,name')->where('status', 'finished')->paginate(9);

        $data = [
            'admins' => $admins,
            'clients' => $clients,
            'fixers' => [
                'allFixers' => $allFixers,
                'pendingFixers' => $pendingFixers,
                'approvedFixers' => $approvedFixers,
                'bannedFixers' => $bannedFixers,
            ],

            'orders' => [
                'allOrders' => $allOrders,
                'pendingOrders' => $pendingOrders,
                'reviewingOrders' => $reviewingOrders,
                'pricedOrders' => $pricedOrders,
                'acceptedOrders' => $acceptedOrders,
                'refusedOrders' => $refusedOrders,
                'finishedOrders' => $finishedOrders,
            ],
        ];

        return view('Admin.app', compact('data'));
    }

    public function getPaginationData(Request $request)
    {
        $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'type' => ['required', 'in:admins,fixers,clients,orders'],
        ]);

        $authId = Auth::user()->id;
        $page = $request->integer('page', 1);

        $data = match ($request->type) {
            'admins' => Admin::where('id', '!=', $authId)->paginate(9, page: $page),
            'clients' => $this->getClients($request, $page),
            'fixers' => $this->getFixers($request, $page),
            'orders' => $this->getOrders($request, $page),
            default => null
        };

        return response()->json([
            'current_page' => $data->currentPage(),
            'last_page' => $data->lastPage(),
            'total' => $data->total(),
            'from_to' => $data->firstItem() . " - " . $data->lastItem(),
            $request->type => $data->items()
        ]);
    }

    private function getClients(Request $request, int $page)
    {
        $clients = Client::withCount('orders')->paginate(9, page: $page);
        $clients->getCollection()->each->append('age');
        return $clients;
    }

    private function getFixers(Request $request, int $page)
    {
        $request->validate([
            'status' => ['required', 'in:all,pending,approved,banned']
        ]);

        $data = match ($request->status) {
            'all' => Fixer::paginate(9, page: $page),
            'pending' => Fixer::where('approved', false)->paginate(9, page: $page),
            'approved' => Fixer::where('approved', true)->paginate(9, page: $page),
            'banned' => Fixer::where('is_banned', true)->paginate(9, page: $page),
            default => null
        };

        return $data;
    }

    private function getOrders(Request $request, int $page)
    {
        $request->validate([
            'status' => ['required', 'in:all,pending,reviewing,priced,accepted,refused,finished']
        ]);

        $data = match ($request->status) {
            'all' => Order::with('client:id,name', 'fixer:id,name')->paginate(9, page: $page),
            'pending' => Order::with('client:id,name', 'fixer:id,name')->where('status', 'pending')->paginate(9, page: $page),
            'reviewing' => Order::with('client:id,name', 'fixer:id,name')->where('status', 'reviewing')->paginate(9, page: $page),
            'priced' => Order::with('client:id,name', 'fixer:id,name')->where('status', 'priced')->paginate(9, page: $page),
            'accepted' => Order::with('client:id,name', 'fixer:id,name')->where('status', 'accepted')->paginate(9, page: $page),
            'refused' => Order::with('client:id,name', 'fixer:id,name')->where('status', 'refused')->paginate(9, page: $page),
            'finished' => Order::with('client:id,name', 'fixer:id,name')->where('status', 'finished')->paginate(9, page: $page),
            default => null
        };

        return $data;
    }


    public function editInfo(Request $request)
    {
        $admin = $request->user();
        $data = $request->validate(
            [
                'name' => ['required', 'regex:/^[A-Za-z]+(?: [A-Za-z]+){1,2}$/'],
                'email' => ['required', 'regex:/^[a-zA-Z]+[0-9A-Za-z._-]*@(gmail\.com|yahoo\.org)$/', "unique:admins,email,{$admin->id},id", 'unique:fixers', 'unique:clients'],
                'gender' => ['required', 'in:male,female'],
                'photo' => ['nullable', 'mimes:jpeg,png,jpg,gif,webp']
            ],
            [
                'name.regex' => 'Name must contain 2 or 3 English words separated by a single space.',
                'email.regex' => 'Email must start with English letters and end with @gmail.com or @yahoo.org.',
                'password.regex' => 'Password must contain at least one letter, one number, and one special character',
            ]
        );

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->gender = $request->gender;

        if ($request->hasFile('photo')) {
            if ($admin->photo) {
                Storage::disk('public')->delete($admin->photo);
            }

            $data['photo'] = $this->uploadImg($request);

            if (!$data['photo']) {
                return response()->json([
                    'message' => 'failed to load image please try again'
                ], 422);
            }

            $admin->photo = $data['photo'];
        }

        $admin->save();

        return response()->json([
            'message' => 'Your Information has been updated successfully',
            'admin' => $admin->fresh()
        ]);
    }

    private function uploadImg(Request $request)
    {
        $fileName = $request->file('photo')->store('uploaded', 'public');
        return $fileName;
    }

    public function editPassword(Request $request)
    {
        $admin = $request->user();
        $data = $request->validate(
            [
                'current_password' => ['required', 'max:255'],
                'new_password' => ['required', 'max:255', 'regex:/^(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}$/'],
                'confirm_password' => ['required', 'max:255', 'regex:/^(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}$/', 'same:new_password'],
            ],
            [
                'new_password.regex' => 'Password must contain at least one letter, one number, and one special character',
                'confirm_password.regex' => 'Password must contain at least one letter, one number, and one special character',
            ]
        );

        if (!Hash::check($data['current_password'], $admin->password)) {
            throw ValidationException::withMessages(['current_password' => 'incorrect password']);
        }

        $admin->password = $data['new_password'];
        $admin->save();

        return response()->json([
            'message' => 'Your Password has been updated successfully'
        ]);
    }


    public function getDataItem(Request $request)
    {
        $request->validate([
            "type" => ['required', 'in:admin,fixer,client,order'],
            'item_id' => ['required', "exists:" . $request->type . "s,id"]
        ]);

        $data = match ($request->type) {
            "admin" => Admin::findOrFail($request->item_id),
            "fixer" => Fixer::findOrFail($request->item_id),
            "client" => Client::findOrFail($request->item_id),
            "order" => Order::with('fixer:id,name,phone,specialty', 'client:id,name,phone')->findOrFail($request->item_id),
        };

        return response()->json($data);
    }


    public function toggleBanUser(Request $request)
    {
        $request->validate([
            "type" => ['required', 'in:fixer,client,admin'],
            'user_id' => ['required', "exists:" . $request->type . "s,id"]
        ]);

        $data = match ($request->type) {
            "fixer" => Fixer::findOrFail($request->user_id),
            "client" => Client::findOrFail($request->user_id),
            "admin" => Admin::findOrFail($request->user_id),
        };

        if ($data->created_at->lte(Auth::user()->created_at) && $request->type === 'admin') {
            return response()->json([
                'message' => 'You cannot ban an admin who is older than or equal to you.'
            ], 403);
        }

        $data->is_banned = !$data->is_banned;
        $data->save();

        return response()->json([
            'message' => ucfirst($request->type) . ' has been ' . ($data->is_banned ? 'banned' : 'unbanned') . ' successfully',
            'user' => $data->fresh()
        ]);
    }

    public function approvedFixer(Request $request)
    {
        $request->validate([
            'fixer_id' => ['required', "exists:fixers,id"]
        ]);

        $fixer = Fixer::findOrFail($request->fixer_id);

        if ($fixer->approved) {
            return response()->json([
                'message' => 'This fixer is already approved.'
            ], 400);
        }

        $fixer->approved = true;
        $fixer->save();

        return response()->json([
            'message' => 'Fixer has been approved successfully',
            'fixer' => $fixer->fresh()
        ]);
    }
}

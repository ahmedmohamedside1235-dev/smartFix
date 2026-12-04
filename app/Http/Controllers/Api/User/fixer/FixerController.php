<?php

namespace App\Http\Controllers\Api\User\fixer;

use App\Events\messageSend;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Fixer;
use App\Models\Message;
use App\Models\Order;
use App\Models\System_Money_Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FixerController extends Controller
{
    public function getData(Request $request)
    {
        $request->validate([
            'category' => ['required', 'in:transactions,orders']
        ]);

        $data = match ($request->category) {
            'orders' => $this->getOrders($request),
            'transactions' => $this->getTransactions($request),
            default => null
        };

        return response()->json([
            'data' => $data
        ]);
    }

    public function getClientById(Request $request)
    {
        $request->validate([
            'client_id' => ['required', 'exists:clients,id']
        ]);

        $isOrderExists = Order::where([
            ['client_id', $request->client_id],
            ['fixer_id', $request->user()->id],
        ])->exists();

        if (!$isOrderExists) {
            return response()->json([
                'message' => 'No order exists between this client and this fixer.'
            ], 422);
        }

        $client = Client::select([
            'id',
            'name',
            'photo',
            'phone',
            'address',
            'birth_date'
        ])->findOrFail($request->client_id);

        $client->append('age');

        return response()->json($client);
    }

    private function getOrders(Request $request)
    {
        $request->validate([
            'status' => ['required', 'in:pending,reviewing,priced,accepted,refused,finished']
        ]);

        $orders = Order::where([
            ['fixer_id', $request->user()->id],
            ['status', $request->status],
        ])
            ->with('client:id,name,birth_date')
            ->paginate(10);

        return $orders;
    }

    private function getTransactions(Request $request)
    {
        $transactions = System_Money_Transaction::with('client:id,name,birth_date')
            ->where([
                ['receiver_id', $request->user()->id],
                ['receiver_type', Fixer::class],
            ])
            ->paginate(10);

        return $transactions;
    }

    public function reviewingOrder(Request $request)
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id']
        ]);

        $order = Order::findOrFail($request->order_id);

        Gate::authorize('authorizedOrderFixer', $order);

        if ($order->status != 'pending') {
            return response()->json([
                'message' => 'This action allowed for pending order only.',
                'order' => $order
            ], 403);
        }

        $order->status = 'reviewing';
        $order->save();

        return response()->json([
            'message' => 'The order has been reviewing successfully',
            'order' => $order->fresh()
        ]);
    }

    public function pricedOrder(Request $request)
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'fixer_cost' => ['required', 'numeric', 'min:1'],
            'tools_cost' => ['required', 'numeric', 'min:1'],
        ]);

        $order = Order::findOrFail($request->order_id);

        Gate::authorize('authorizedOrderFixer', $order);

        if ($order->status != 'reviewing') {
            return response()->json([
                'message' => 'This action allowed for reviewing order only.',
                'order' => $order
            ], 403);
        }

        $order->status = 'priced';
        $order->fixer_cost = $request->fixer_cost;
        $order->tools_cost = $request->tools_cost;
        $order->save();

        return response()->json([
            'message' => 'The order has been priced successfully',
            'order' => $order->fresh()
        ]);
    }

    public function getMessages(Request $request)
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
        ]);

        $order = Order::findOrFail($request->order_id);
        Gate::authorize('authorizedOrderFixer', $order);

        if (in_array($order->status, ['finished', 'refused'])) {
            return response()->json([
                'messages' => []
            ]);
        }

        $messages = Message::where('order_id', $order->id)
            ->with('receiver:id,name', 'sender:id,name')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'messages' => $messages
        ]);
    }

    public function sendMessage(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'message' => ['sometimes', 'required', 'string'],
            'image' => ['sometimes', 'image', 'mimes:jpeg,png,jpg,gif,webp'],
        ]);

        $order = Order::findOrFail($request->order_id);
        Gate::authorize('authorizedOrderFixer', $order);

        if (!$request->filled('message') && !$request->hasFile('image')) {
            return response()->json([
                'message' => 'Please send at least message or image file.'
            ], 422);
        }

        if (in_array($order->status, ['finished', 'refused'])) {
            return response()->json([
                'message' => 'The order status must be pending , priced or reviewing or accepted to chat with him.',
            ], 403);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImg($request);

            if (!$data['image']) {
                return response()->json([
                    'message' => 'failed to send image please try again'
                ], 422);
            }
        }

        $message = new Message();
        $message->order_id = $data['order_id'];
        $message->sender_id = $request->user()->id;
        $message->sender_type = Fixer::class;

        $message->receiver_id = $order->client_id;
        $message->receiver_type = Client::class;

        $message->message = $data['message'] ?? null;
        $message->image = $data['image'] ?? null;

        $message->save();

        event(new messageSend($message->fresh()));

        return response()->json([
            'message' => 'Message send successfully.',
            'data' => $message->load('receiver:id,name', 'sender:id,name')
        ]);
    }

    private function uploadImg(Request $request)
    {
        $fileName = $request->file('image')->store('uploaded/messages', 'public');
        return $fileName;
    }
}

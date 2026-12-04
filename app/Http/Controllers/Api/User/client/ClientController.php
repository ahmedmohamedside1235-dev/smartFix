<?php

namespace App\Http\Controllers\Api\User\client;

use App\Events\messageSend;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Favorite_Fixer;
use App\Models\Fixer;
use App\Models\Message;
use App\Models\Order;
use App\Models\System_Money_Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ClientController extends Controller
{
    public function getData(Request $request)
    {
        $request->validate([
            'category' => ['required', 'in:fixers,transactions,orders,favorite_fixers']
        ]);

        $data = match ($request->category) {
            'fixers' => $this->getFixers($request),
            'favorite_fixers' => $this->getFavoriteFixers($request),
            'orders' => $this->getOrders($request),
            'transactions' => $this->getTransactions($request),
            default => null
        };

        return response()->json([
            'data' => $data
        ]);
    }

    private function getFixers(Request $request)
    {
        $request->validate([
            'name' => ['sometimes', 'max:100'],
            'specialty' => ['sometimes', 'in:carpenter,plumber,electrician,house cleaner'],
            'city' => ['sometimes', 'max:100'],
            'reviewing_cost_min' => ['sometimes', 'numeric', 'min:0'],
            'reviewing_cost_max' => ['sometimes', 'numeric', 'min:0', 'gte:reviewing_cost_min'],
            'rate' => ['sometimes', 'integer', 'between:1,5'],
        ]);

        $fixers = Fixer::where([
            ['approved', true],
            ['is_banned', false],
        ])
            ->when($request->name, function ($query, $name) {
                $query->where('name', 'LIKE', "%$name%");
            })

            ->when($request->city, function ($query, $city) {
                $query->where('city', 'LIKE', "%$city%");
            })

            ->when($request->rate, function ($query, $rate) {
                $query->where('rate', $rate);
            })

            ->when($request->specialty, function ($query, $specialty) {
                $query->where('specialty', $specialty);
            })

            ->when($request->reviewing_cost_min !== null, function ($query) use ($request) {
                $query->where('reviewing_cost', '>=', $request->reviewing_cost_min);
            })

            ->when($request->reviewing_cost_max !== null, function ($query) use ($request) {
                $query->where('reviewing_cost', '<=', $request->reviewing_cost_max);
            })

            ->paginate(10);

        return $fixers;
    }

    private function getFavoriteFixers(Request $request)
    {
        $fixers = Favorite_Fixer::where('client_id', $request->user()->id)
            ->with('fixer')
            ->paginate(10);
        return $fixers;
    }

    private function getOrders(Request $request)
    {
        $request->validate([
            'status' => ['required', 'in:pending,reviewing,priced,accepted,refused,finished']
        ]);

        $orders = Order::where([
            ['client_id', $request->user()->id],
            ['status', $request->status],
        ])
            ->with('fixer:id,name')
            ->paginate(10);

        return $orders;
    }

    private function getTransactions(Request $request)
    {
        $transactions = System_Money_Transaction::with('receiver:id,name')
            ->where('client_sender_id', $request->user()->id)
            ->paginate(10);

        return $transactions;
    }

    public function toggleFavoriteFixer(Request $request)
    {
        $request->validate([
            'fixer_id' => 'required|exists:fixers,id'
        ]);

        $fixer = Fixer::where('id', $request->fixer_id)
            ->where('approved', true)
            ->where('is_banned', false)
            ->first();

        if (!$fixer) {
            return response()->json([
                'message' => 'This fixer is not available.'
            ], 403);
        }

        $Favorite_Fixer = Favorite_Fixer::where([
            ['client_id', $request->user()->id],
            ['fixer_id', $request->fixer_id],
        ]);

        if ($Favorite_Fixer->exists()) {
            $Favorite_Fixer->delete();

            return response()->json([
                'message' => 'The fixer has been removed form favorite successfully'
            ]);
        }

        $Favorite_Fixer = new Favorite_Fixer();
        $Favorite_Fixer->fixer_id = $request->fixer_id;
        $Favorite_Fixer->client_id = $request->user()->id;
        $Favorite_Fixer->save();

        return response()->json([
            'message' => 'The fixer has been added to favorite successfully'
        ]);
    }

    private function createTransaction(Request $request, string $type, Order | null $order = null, float|null $amount = null)
    {
        $result = false;

        if ($type == 'charge') {
            DB::transaction(function () use ($request, &$result) {
                $transaction = new System_Money_Transaction();
                $transaction->receiver_type = Client::class;
                $transaction->receiver_id = $request->user()->id;
                $transaction->type = 'charge_wallet';
                $transaction->amount = $request->amount;
                $transaction->save();
                $request->user()->increment('wallet', $request->amount);
                $result = true;
            });
        } else {
            DB::transaction(function () use ($request, &$result, $order, $amount) {
                $fixer = Fixer::find($order->fixer_id);

                $transaction = new System_Money_Transaction();
                $transaction->order_id = $request->order_id;
                $transaction->client_sender_id = $request->user()->id;
                $transaction->receiver_type = Fixer::class;
                $transaction->receiver_id = $order->fixer_id;
                $transaction->type = 'fixer_earning';
                $transaction->amount = $amount * 0.7;
                $transaction->save();

                $transaction = new System_Money_Transaction();
                $transaction->order_id = $request->order_id;
                $transaction->client_sender_id = $request->user()->id;
                $transaction->receiver_type = null;
                $transaction->receiver_id = null;
                $transaction->type = 'platform_commission';
                $transaction->amount = $amount * 0.3;
                $transaction->save();

                $fixer->increment('wallet', $amount * 0.7);
                $request->user()->decrement('wallet', $amount);
                $result = true;
            });
        }

        return $result;
    }

    public function chargeWallet(Request $request)
    {
        $request->validate([
            'card_name' => ['required', 'regex:/^[a-zA-Z]+\s[a-zA-Z]+$/'],
            'card_number' => ['required', 'numeric', 'regex:/^[0-9]{16}$/'],
            'card_cvc' => ['required', 'integer', 'regex:/^[0-9]{3}$/'],
            'card_expiration_date_month' => ['required', 'integer', 'between:1,12'],
            'card_expiration_date_year' => [
                'required',
                'integer',
                'regex:/^[0-9]{2}$/',
                function ($attr, $val, $fail) use ($request) {
                    $current_year = now()->format('y');
                    $current_month = now()->month;
                    $month = $request->card_expiration_date_month;

                    if ($current_year > $val || ($current_year == $val && $current_month >= $month)) {
                        $fail('Your card is expired');
                    }
                }
            ],

            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $isSuccessful = $this->createTransaction($request, 'charge', null, $request->amount);

        if ($isSuccessful) {
            return response()->json([
                'message' => 'Charge wallet successfully',
                'wallet' => $request->user()->wallet
            ]);
        }

        return response()->json([
            'message' => 'Something went wrong please try again later.',
        ], 500);
    }

    private function totalNeededCost(Request $request, float $externalCost)
    {
        $total_reviewing_cost = Order::where('client_id', $request->user()->id)
            ->whereIn('status', ['pending', 'reviewing', 'priced'])
            ->sum('reviewing_cost');

        $total_accepted = Order::where('client_id', $request->user()->id)
            ->selectRaw('COALESCE(SUM(fixer_cost + tools_cost), 0) AS total')
            ->where('status', 'accepted')
            ->value('total');

        return $total_accepted + $total_reviewing_cost + $externalCost;
    }


    public function orderFixer(Request $request)
    {

        $request->validate([
            'fixer_id' => 'required|exists:fixers,id',
            'details' => 'required|min:10',
        ]);

        // check the fixer is approved and not banned
        $fixer = Fixer::where('id', $request->fixer_id)
            ->where('approved', true)
            ->where('is_banned', false)
            ->first();

        if (!$fixer) {
            return response()->json([
                'message' => 'This fixer is not available right now.'
            ], 403);
        }

        // check if the order already exists between them 
        $order = Order::where([
            ['client_id', $request->user()->id],
            ['fixer_id', $request->fixer_id],
        ])->whereNotIn('status', ['refused', 'finished']);

        if ($order->exists()) {
            return response()->json([
                'message' => 'The fixer already ordered',
                'order' => $order->get()
            ], 403);
        }

        // sum of reviewing cost and fixer cost and tools cost
        $total_needed_cost = $this->totalNeededCost($request, $fixer->reviewing_cost);

        // check the balance
        if ($request->user()->wallet < $total_needed_cost) {
            return response()->json([
                'message' => 'Your balance does not have enough money',
                'total_needed_cost' => $total_needed_cost,
                'wallet' => $request->user()->wallet
            ], 403);
        }

        // create a new order
        $order = new Order();
        $order->client_id = $request->user()->id;
        $order->fixer_id = $request->fixer_id;
        $order->details = $request->details;
        $order->reviewing_cost = $fixer->reviewing_cost;
        $order->save();

        return response()->json([
            'message' => 'The Order has been created successfully',
            'order' => $order->fresh()
        ]);
    }

    public function refusedOrder(Request $request)
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
        ]);

        $order = Order::findOrFail($request->order_id);

        Gate::authorize('authorizedOrderClient', $order);

        if (!in_array($order->status, ['reviewing', 'priced'])) {
            return response()->json([
                'message' => 'This action allowed for reviewing or priced orders only.',
            ], 403);
        }

        $amount = $order->reviewing_cost;
        $isSuccessful = $this->createTransaction($request, 'order', $order, $amount);


        if ($isSuccessful) {
            $order->status = 'refused';
            $order->save();

            return response()->json([
                'message' => 'The order has been refused successfully',
                'order' => $order->fresh(),
                'wallet' => $request->user()->wallet
            ]);
        }

        return response()->json([
            'message' => 'Something went wrong please try again later. (call the admin 😳)',
        ], 500);
    }


    public function acceptOrder(Request $request)
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
        ]);

        $order = Order::findOrFail($request->order_id);

        Gate::authorize('authorizedOrderClient', $order);

        if ($order->status != 'priced') {
            return response()->json([
                'message' => 'This action allowed for priced orders only.',
            ], 403);
        }

        $amount = $order->fixer_cost + $order->tools_cost - $order->reviewing_cost;
        $total_needed_cost = $this->totalNeededCost($request, $amount);

        // check the balance
        if ($request->user()->wallet < $total_needed_cost) {
            return response()->json([
                'message' => 'Your balance does not have enough money',
                'total_needed_cost' => $total_needed_cost,
                'wallet' => $request->user()->wallet
            ], 403);
        }

        $order->status = 'accepted';
        $order->save();

        return response()->json([
            'message' => 'The Order has been accepted successfully',
            'order' => $order->fresh()
        ]);
    }

    public function finishOrder(Request $request)
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'notes' => ['sometimes', 'required', 'min:10'],
            'rate' => ['sometimes', 'required', 'integer', 'between:1,5'],
        ]);

        $order = Order::findOrFail($request->order_id);

        Gate::authorize('authorizedOrderClient', $order);


        if ($order->status != 'accepted') {
            return response()->json([
                'message' => 'This action allowed for finish orders only.',
            ], 403);
        }

        $amount = $order->fixer_cost + $order->tools_cost;
        $isSuccessful = $this->createTransaction($request, 'order', $order, $amount);

        if ($isSuccessful) {
            $order->status = 'finished';
            $order->notes = $request->notes;
            $order->rate = $request->rate;
            $order->save();

            $fixer_rate_avg = Order::where('fixer_id', $order->fixer_id)->avg('rate');
            $fixer = Fixer::find($order->fixer_id);
            $fixer->rate = $fixer_rate_avg;
            $fixer->save();

            return response()->json([
                'message' => 'The order has been finished successfully',
                'order' => $order->fresh(),
                'fixer_rate' => $fixer_rate_avg,
                'wallet' => $request->user()->wallet
            ]);
        }

        return response()->json([
            'message' => 'Something went wrong please try again later. (call the admin 😳)',
        ], 500);
    }

    public function getMessages(Request $request)
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
        ]);

        $order = Order::findOrFail($request->order_id);
        Gate::authorize('authorizedOrderClient', $order);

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
        Gate::authorize('authorizedOrderClient', $order);

        if (!$request->filled('message') && !$request->hasFile('image')) {
            return response()->json([
                'message' => 'Please send at least message or image file.'
            ], 422);
        }

        if (in_array($order->status, ['finished', 'refused'])) {
            return response()->json([
                'message' => 'Please request the fixer first in order to get in touch with them.',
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
        $message->sender_type = Client::class;
        $message->receiver_id = $order->fixer_id;
        $message->receiver_type = Fixer::class;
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

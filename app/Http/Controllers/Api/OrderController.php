<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'driver_id' => 'nullable|exists:drivers,id',
        ]);

        $order = $this->orderService->createOrder($request->user(), $validated);

        return new OrderResource($order);
    }

    /**
     * @param Request $request
     * @param Order $order
     * @return CommentResource
     */
    public function addComment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'body' => 'required|string|min:3',
        ]);

        $comment = $order->comments()->create([
            'body' => $validated['body'],
            'user_id' => $request->user()->id,
        ]);

        return new CommentResource($comment);
    }

    public function index(Request $request)
    {
   /*     $orders = $request->user()->orders()
            ->with('driver')
            ->byStatus($request->query('status'))
            ->search($request->query('search'))
            ->latest()
            ->paginate(10);

        return OrderResource::collection($orders);*/

        // Замер без MailiSearch {
        //    "time": 0.06356382369995117,
        //    "count": 0
        // {
        //    "time": 0.15113306045532227,
        //    "count": 10132
        //}
        //}
        // Замер c MailiSearch
        /*  {
                    "time": 0.04305887222290039,
            "count": 20
        }*/

        $q = $request->string('q');

        $start = microtime(true);

        $orders = Order::query()
            ->where('title', 'ilike', "%{$q}%")
            ->orWhere('description', 'ilike', "%{$q}%")
            //->limit(20)
            ->get();

        $time = microtime(true) - $start;

        return response()->json([
            'time' => $time,
            'count' => $orders->count(),
        ]);
    }


}

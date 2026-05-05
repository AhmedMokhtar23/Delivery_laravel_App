<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OrdersController extends Controller
{
    /**
     * Get Driver Orders
     */
    public function getOrders(Request $request)
    {
        $orders = Order::where('driver_id', $request->user()->id)
            ->when($request->has('status') && $request->input('status') != '', function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->paginate(15);

        return response()->json([
            'status' => true,
            'message' => 'تم استرجاع الطلبات بنجاح',
            'data' => [
                'orders' => OrderResource::collection($orders),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                ],
            ],
        ]);
    }

    /**
     * Get Moving Driver Orders
     */
    public function getMovingOrders(Request $request)
    {
        $orders = Order::where('driver_id', $request->user()->id)
            ->where('status', OrderStatus::Moving)
            ->get();

        $ids = [];

        foreach ($orders as $order) {
            $ids[] = $order->id;
        }

        return response()->json([
            'status' => true,
            'message' => 'تم استرجاع الطلبات بنجاح',
            'data' => [
                'orders' => $ids,
            ],
        ]);
    }

    public function UpdateOrder(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'status' => 'required|in:' . implode(',', array_column(OrderStatus::cases(), 'value')),
        ]);

        $order = Order::find($request->input('order_id'));

        if (Gate::denies('interact-with-order', $order)) {
            return response()->json([
                'status' => false,
                'message' => 'غير مسموح',
            ], 403);
        }

        $order->status = $request->input('status');
        $order->save();

        return response()->json([
            'status' => true,
            'message' => 'تم تغيير حالة الطلب',
            'data' => [
                'order' => new OrderResource($order->fresh()),
            ],
        ]);
    }



    public function UploadDeliveredImage(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'image' => 'required|image|max:5000', // 2MB max
        ]);

        $order = Order::find($request->order_id);

        if (Gate::denies('interact-with-order', $order)) {
            return response()->json([
                'status' => false,
                'message' => 'غير مسموح',
            ], 403);
        }

        if ($order->delivered_receite && Storage::disk('public')->exists($order->delivered_receite)) {
            Storage::disk('public')->delete($order->delivered_receite);
        }

        // store image
        $path = $request->file('image')->store('orders/delivered', 'public');

        $order->delivered_receite = $path;
        $order->save();

        return response()->json([
            'status' => true,
            'message' => 'تم رفع صورة التسليم بنجاح',
            'data' => [
                'order' => new OrderResource($order->fresh())
            ]
        ]);
    }


    public function UploadPickedImage(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'image' => 'required|image|max:5000',
        ]);

        $order = Order::find($request->order_id);

        if (Gate::denies('interact-with-order', $order)) {
            return response()->json([
                'status' => false,
                'message' => 'غير مسموح',
            ], 403);
        }

        if ($order->picked_receite && Storage::disk('public')->exists($order->picked_receite)) {
            Storage::disk('public')->delete($order->picked_receite);
        }

        $path = $request->file('image')->store('orders/picked', 'public');

        $order->picked_receite = $path;
        $order->save();

        return response()->json([
            'status' => true,
            'message' => 'تم رفع صورة الاستلام بنجاح',
            'data' => [
                'order' => new OrderResource($order->fresh())
            ]
        ]);
    }

    public function AddNote(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'note' => 'nullable|string',
            'audio' => 'nullable|file|mimes:mp3,wav,m4a,mp4|max:5120', // max 5MB
        ]);


        $order = Order::find($request->order_id);
        if (Gate::denies('interact-with-order', $order)) {
            return response()->json([
                'status' => false,
                'message' => 'غير مسموح',
            ], 403);
        }

        // Ensure at least one is provided
        if (!$request->filled('note') && !$request->hasFile('audio')) {
            return response()->json([
                'status' => false,
                'message' => 'You must provide either a note or an audio file'
            ], 422);
        }

        $audioPath = null;

        if ($request->hasFile('audio')) {
            $audioPath = $request->file('audio')->store('orders/notes', 'public');
        }

        $orderNote = OrderNote::create([
            'order_id' => $request->order_id,
            'note' => $request->input('note'),
            'audio_path' => $audioPath,
        ]);

        return response()->json([
            'status' => true,
            'data' => [
                'order' => new OrderResource(Order::find($orderNote->order_id))
            ]
        ]);
    }


    public function DeleteNote(Request $request)
    {
        $request->validate([
            'note_id' => 'required|exists:order_notes,id',
        ]);

        $note = OrderNote::find($request->note_id);

        // Get the related order
        $order = Order::find($note->order_id);

        if (Gate::denies('interact-with-order', $order)) {
            return response()->json([
                'status' => false,
                'message' => 'غير مسموح',
            ], 403);
        }

        // Authorization check
        if ($order->driver_id != $request->user()->id) {
            return response()->json([
                'status' => false,
                'message' => 'غير مسموح',
            ], 403);
        }

        // Delete audio file if exists
        if ($note->audio_path && Storage::disk('public')->exists($note->audio_path)) {
            Storage::disk('public')->delete($note->audio_path);
        }

        // Delete the note
        $note->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف الملاحظة بنجاح',
            'data' => [
                'order' => new OrderResource($order)
            ]
        ]);
    }
}


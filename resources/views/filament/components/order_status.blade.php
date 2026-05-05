<div class="flex items-center p-4 border-t border-cyan-600 gap-5">
    <div class="text-xl font-bold">
        حالة الطلبية
    </div>

    <div class="px-4 py-2 bg-primary-600 text-white rounded-lg">
        {{ App\Models\Order::GetStatusText($getState()) }}
    </div>
</div>
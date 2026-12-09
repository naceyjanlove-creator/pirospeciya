<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150', 'regex:/^[А-ЯЁа-яё]+\s+[А-ЯЁа-яё]+(\s+[А-ЯЁа-яё]+)?$/u'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(\+7|8)[\d\s\-\(\)]{10,16}$/'],
            'show_id' => 'required|exists:shows,id',
            'event_date' => 'required|date|after:now',
            'address' => 'required|string|min:5|max:255',
            'extras' => 'nullable|array',
            'extras.*' => 'exists:extras,id',
        ], [
            'full_name.regex' => 'Укажите корректное ФИО кириллицей (например: Иванов Иван Иванович)',
            'phone.regex' => 'Введите корректный номер телефона в формате +7 (XXX) XXX-XX-XX',
            'event_date.after' => 'Неккоректная дата',
            'address.min' => 'Укажите более подробный адрес площадки',
        ]);

        $show = DB::table('shows')->where('id', $data['show_id'])->first();
        $extrasIds = $data['extras'] ?? [];
        $extrasSum = empty($extrasIds) ? 0 : DB::table('extras')->whereIn('id', $extrasIds)->sum('price');
        $totalPrice = $show->price + $extrasSum;

        $orderId = DB::table('orders')->insertGetId([
            'user_id' => Auth::id(),
            'show_id' => $show->id,
            'client_name' => $data['full_name'],
            'client_phone' => $data['phone'],
            'event_date' => $data['event_date'],
            'address' => $data['address'],
            'total_price' => $totalPrice,
            'status' => 'Создана',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($extrasIds as $extraId) {
            DB::table('order_extras')->insert([
                'order_id' => $orderId,
                'extra_id' => $extraId,
            ]);
        }

        DB::table('order_logs')->insert([
            'user_id' => Auth::id(),
            'order_id' => $orderId,
            'event' => "Создана заявка #{$orderId} ({$show->title}, статус: Создана)",
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Auth::check()
            ? redirect()->route('profile')->with('success', "Заявка #{$orderId} успешно оформлена!")
            : back()->with('success', "Заявка #{$orderId} отправлена! Мы свяжемся с вами по телефону.");
    }

    public function profile()
    {
        $orders = DB::table('orders')
            ->join('shows', 'orders.show_id', '=', 'shows.id')
            ->where('orders.user_id', Auth::id())
            ->select('orders.*', 'shows.title as show_title')
            ->orderByDesc('orders.id')
            ->get();

        foreach ($orders as $order) {
            $order->extras_list = DB::table('order_extras')
                ->join('extras', 'order_extras.extra_id', '=', 'extras.id')
                ->where('order_extras.order_id', $order->id)
                ->pluck('extras.title')
                ->implode(', ');
        }

        return view('profile', compact('orders'));
    }

    public function adminIndex()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Доступ запрещён');
        }

        $orders = DB::table('orders')
            ->join('shows', 'orders.show_id', '=', 'shows.id')
            ->select('orders.*', 'shows.title as show_title')
            ->orderByDesc('orders.id')
            ->get();

        foreach ($orders as $order) {
            $order->extras_list = DB::table('order_extras')
                ->join('extras', 'order_extras.extra_id', '=', 'extras.id')
                ->where('order_extras.order_id', $order->id)
                ->pluck('extras.title')
                ->implode(', ');
        }

        $logs = DB::table('order_logs')
            ->leftJoin('users', 'order_logs.user_id', '=', 'users.id')
            ->select('order_logs.*', 'users.email as user_email')
            ->orderByDesc('order_logs.id')
            ->limit(30)
            ->get();

        return view('admin.index', compact('orders', 'logs'));
    }

    public function updateStatus(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Создана,Подтверждена,В работе,Выполнена,Отменена',
        ]);

        DB::table('orders')->where('id', $id)->update([
            'status' => $request->status,
            'updated_at' => now(),
        ]);

        DB::table('order_logs')->insert([
            'user_id' => Auth::id(),
            'order_id' => $id,
            'event' => "Администратор изменил статус заявки #{$id} на «{$request->status}»",
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Статус заявки #{$id} обновлён!");
    }
    public function callback(Request $request)
{
    $data = $request->validate([
        'full_name' => ['required', 'string', 'max:150', 'regex:/^[А-ЯЁа-яё]+\s+[А-ЯЁа-яё]+(\s+[А-ЯЁа-яё]+)?$/u'],
        'phone' => ['required', 'string', 'max:20', 'regex:/^(\+7|8)[\d\s\-\(\)]{10,16}$/'],
    ], [
        'full_name.regex' => 'Укажите корректное ФИО кириллицей.',
        'phone.regex' => 'Введите корректный номер телефона.',
    ]);

    DB::table('order_logs')->insert([
        'user_id' => Auth::id(),
        'event' => "Запрос обратного звонка: {$data['full_name']} ({$data['phone']})",
        'ip_address' => $request->ip(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return back()->with('success', 'Заявка на обратный звонок принята! Мы скоро с вами свяжемся.');
}
}



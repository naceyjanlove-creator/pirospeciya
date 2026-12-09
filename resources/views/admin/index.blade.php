@extends('layouts.app')

@section('title', 'Админ-панель — ПироСПЕЦиЯ')

@section('content')
<div class="container py-5" style="margin-top: 100px;">
    <h1 class="mb-4" style="font-family: 'Cygre-ExtraBold', sans-serif; color: #fff;">Панель администратора</h1>

    <!-- Таблица управления заявками -->
    <div class="card border-secondary p-4 mb-4" style="background-color: #353535; color: #fff; border-radius: 15px;">
        <h4 class="mb-3">Управление заявками клиентов</h4>
        <div class="table-responsive">
            <table class="table table-dark table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Клиент и телефон</th>
                        <th>Программа и доп. услуги</th>
                        <th>Дата и адрес</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->client_name }}<br><small class="text-secondary">{{ $order->client_phone }}</small></td>
                            <td>{{ $order->show_title }}<br><small class="text-secondary">{{ $order->extras_list ? '+ ' . $order->extras_list : '' }}</small></td>
                            <td>{{ \Carbon\Carbon::parse($order->event_date)->format('d.m.Y H:i') }}<br><small class="text-secondary">{{ $order->address }}</small></td>
                            <td>{{ number_format($order->total_price, 0, '', ' ') }} р.</td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" class="d-flex gap-2">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm bg-dark text-light">
                                        @foreach(['Создана', 'Подтверждена', 'В работе', 'Выполнена', 'Отменена'] as $st)
                                            <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-light">ОК</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-3">Заявок пока нет.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Журнал событий и безопасности -->
    <div class="card border-secondary p-4" style="background-color: #353535; color: #fff; border-radius: 15px;">
        <h4 class="mb-3">Журнал действий и безопасности</h4>
        <div class="table-responsive">
            <table class="table table-dark table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Дата и время</th>
                        <th>Пользователь / IP</th>
                        <th>Событие</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d.m.Y H:i:s') }}</td>
                            <td>{{ $log->user_email ?? 'Гость' }} ({{ $log->ip_address }})</td>
                            <td>{{ $log->event }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

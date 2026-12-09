@extends('layouts.app')

@section('title', 'Личный кабинет — ПироСПЕЦиЯ')

@section('content')
<div class="container py-5" style="margin-top: 100px;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 style="font-family: 'Cygre-ExtraBold', sans-serif; color: #fff;">Личный кабинет</h1>
        <a href="{{ route('home') }}#application" class="btn btn-primary" style="background-color: #3f1117; border-color: #3f1117;">+ Новая заявка</a>
    </div>

    <div class="card border-secondary p-4" style="background-color: #353535; color: #fff; border-radius: 15px;">
        <h4 class="mb-3">История ваших заявок</h4>
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>№ заявки</th>
                        <th>Шоу-программа</th>
                        <th>Дата и адрес</th>
                        <th>Доп. услуги</th>
                        <th>Итоговая сумма</th>
                        <th>Текущий статус</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->show_title }}</td>
                        <td>{{ \Carbon\Carbon::parse($order->event_date)->format('d.m.Y H:i') }}, {{ $order->address }}</td>
                        <td>{{ $order->extras_list ?: 'Нет' }}</td>
                        <td>{{ number_format($order->total_price, 0, '', ' ') }} р.</td>
                        <td><span class="badge bg-warning text-dark">{{ $order->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">У вас пока нет оформленных заявок.</td>
                    </tr>
                @endforelse
            </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

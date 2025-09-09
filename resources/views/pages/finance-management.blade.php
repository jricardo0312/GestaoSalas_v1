@extends('layouts.app')

@section('title', 'Financial Management')

@section('content')
    <div>
        <h1>Financial Management</h1>
        <div class="finance-summary">
            <div class="summary-card receita">
                <h3>Total Revenues</h3>
                <p>R$ {{ number_format($totalReceitas, 2, ',', '.') }}</p>
            </div>
            <div class="summary-card despesa">
                <h3>Total Expenses</h3>
                <p>R$ {{ number_format($totalDespesas, 2, ',', '.') }}</p>
            </div>
            <div class="summary-card saldo">
                <h3>Current Balance</h3>
                <p>R$ {{ number_format($saldo, 2, ',', '.') }}</p>
            </div>
        </div>
        <div class="page-header">
            <h2>All Transactions</h2>
            <a href="{{ route('transactions.create') }}" class="btn-add-user">New Transaction</a>
        </div>
        <div class="table-container">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Value</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>User</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->description }}</td>
                            <td class="{{ $transaction->type === 'Receita' ? 'text-receita' : 'text-despesa' }}">
                                R$ {{ number_format($transaction->value, 2, ',', '.') }}
                            </td>
                            <td>{{ $transaction->type }}</td>
                            <td>{{ $transaction->transactionDate }}</td>
                            <td>{{ $transaction->user->fullName }}</td>
                            <td>{{ $transaction->category }}</td>
                            <td class="actions">
                                <a href="{{ route('transactions.edit', $transaction->id) }}" class="btn-edit">Edit</a>
                                <form method="POST" action="{{ route('transactions.destroy', $transaction->id) }}"
                                    style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No transactions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

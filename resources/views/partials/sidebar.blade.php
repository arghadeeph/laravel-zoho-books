<aside class="sidebar p-3" style="width: 260px;">
    <div class="text-white fw-bold mb-4">Menu</div>
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('budgets.index') }}" class="{{ request()->routeIs('budgets.*') ? 'active' : '' }}">Budgets</a>
    <a href="{{ route('reports.profit-loss') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Profit & Loss Report</a>
    <a href="{{ route('transactions.show', 'invoices') }}" class="{{ request()->is('transactions/invoices*') ? 'active' : '' }}">Invoices</a>
    <a href="{{ route('transactions.show', 'bills') }}" class="{{ request()->is('transactions/bills*') ? 'active' : '' }}">Bills</a>
    <a href="{{ route('zoho.connect') }}">Zoho Connect</a>
</aside>

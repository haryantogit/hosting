<div>
    <!-- HEADER -->
    <x-mary-header title="Hello, {{ auth()->user()->name }}!" subtitle="Welcome to your digital infinity dashboard."
        separator progress-indicator />

    <!-- STATS -->
    <div class="grid gap-5 lg:grid-cols-3">
        <x-mary-stat title="Active Services" value="3" icon="o-server" tooltip="You have 3 active hosting plans" />
        <x-mary-stat title="Unpaid Invoices" value="0" icon="o-credit-card" class="text-green-500" />
        <x-mary-stat title="Support Tickets" value="1" icon="o-chat-bubble-left-right" />
    </div>

    <div class="mt-10">
        <x-mary-header title="Recent Activity" size="text-xl" separator />
        <x-mary-card shadow class="bg-base-100">
            <p>You don't have any recent activity to show yet.</p>
        </x-mary-card>
    </div>
</div>
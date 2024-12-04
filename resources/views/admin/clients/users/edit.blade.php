<x-app-layout>
    <div class="xl:px-10 2xl:px-20">
        <div class="grid grid-cols-2 items-center p-4 bg-gray-100">
            <span class="text-lg font-semibold"></span>
            <div class="text-right">
                <button onclick="window.history.back();" class="btn">Devolver</button>
            </div>
        </div>
    </div>
    <livewire:Admin.Clients.ClientsUsersEditLivewire lazy :id="$id" :user_id="$user_id" />
</x-app-layout>

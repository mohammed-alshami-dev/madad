<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight inline justify-between">
                {{ __('admin.messages') }}
            </h2>
        </div>

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div
                        class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                        <table class="w-full text-sm text-left rtl:text-right text-body">
                            <thead
                                class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3 font-medium text-center">
                                        {{ __('admin.id') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium text-left ">
                                        {{ __('admin.name') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium text-left ">
                                        {{ __('admin.email') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium text-left ">
                                        {{ __('admin.subject') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium text-center">
                                        {{ __('admin.received_at') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium text-center">
                                        {{ __('admin.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($messages as $message)
                                    <tr
                                        class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                                        <th scope="row"
                                            class="px-6 py-4 font-medium text-heading whitespace-nowrap px-6 py-4 text-center">
                                            {{ $message->id }}
                                        </th>
                                        <td class="px-6 py-4 text-left font-medium">
                                            {{ $message->name }}
                                        </td>
                                        <td class="px-6 py-4 text-left font-medium">
                                            {{ $message->email }}
                                        </td>
                                        <td class="px-6 py-4 text-left font-medium">
                                            {{ $message->subject }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            {{ $message->created_at->diffForHumans() }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <x-primary-button x-data=""
                                                x-on:click.prevent="$dispatch('open-modal', 'show-message-{{ $message->id }}')">{{ __('admin.show_message') }}</x-primary-button>

                                            <x-modal name="show-message-{{ $message->id }}" focusable>
                                                <form method="post"
                                                    action="{{ route('dashboard.messages.delete', $message->id) }}"
                                                    class="p-6">
                                                    @csrf
                                                    @method('delete')

                                                    <h2 class="text-lg font-medium text-gray-900">
                                                        {{ $message->subject }}
                                                    </h2>
                                                    <p class="text-sm text-gray-500">{{ $message->name }} &lt;<span dir="ltr">{{ $message->email }}</span>&gt; · {{ $message->created_at->format('Y-m-d H:i') }}</p>

                                                    <p class="mt-4 text-gray-700 whitespace-pre-line">
                                                        {{ $message->message }}
                                                    </p>

                                                    <div class="mt-6 flex justify-end">
                                                        <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}"
                                                            class="inline-flex items-center px-4 py-2 bg-emerald-600 rounded-md text-xs text-white uppercase tracking-widest hover:bg-emerald-700 me-3">
                                                            <i class="fa-solid fa-reply me-2"></i>{{ __('admin.reply') }}
                                                        </a>
                                                        <x-secondary-button x-on:click="$dispatch('close')">
                                                            {{ __('admin.close') }}
                                                        </x-secondary-button>

                                                        <x-danger-button class="ms-3">
                                                            {{ __('admin.delete') }}
                                                        </x-danger-button>
                                                    </div>
                                                </form>
                                            </x-modal>
                                        </td>
                                    </tr>
                                @empty
                                    <tr
                                        class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                                        <td colspan="6" class="px-6 py-4">
                                            {{ __('admin.no_data') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="p-4">{{ $messages->links('pagination::tailwind') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

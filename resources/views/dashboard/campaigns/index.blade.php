<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight inline justify-between">
                {{ __('admin.campaigns') }}
            </h2>
            <a class="font-semibold text-m text-gray-400 leading-tight bg-green-600 p-2 px-8 rounded text-white hover:bg-green-700 duration-200"
                href="{{ route('dashboard.campaigns.create') }}">{{ __('admin.add campaigns') }}</a>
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
                                    <th scope="col" class="px-6 py-3 font-medium text-center ">
                                        {{ __('admin.image') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium text-left ">
                                        {{ __('admin.title') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium text-center">
                                        {{ __('admin.created_at') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium text-center">
                                        {{ __('admin.updated_at') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium text-center">
                                        {{ __('admin.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($campaigns as $campaign)
                                    <tr
                                        class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                                        <th scope="row"
                                            class="px-6 py-4 font-medium text-heading whitespace-nowrap px-6 py-4 text-center">
                                            {{ $campaign->id }}
                                        </th>
                                        <td class="px-6 py-4 text-center">
                                            {{-- <img width="100px" src="{{ asset($campaign->image->path) }}" alt=""> --}}
                                            <img class="w-24 h-16 object-cover rounded-md border"
                                                src="{{ asset($campaign->image->path ?? 'uploads/default/slider.webp') }}"
                                                alt="campaign image">

                                        </td>
                                        <td class="px-6 py-4 text-left font-medium">
                                            {{ $campaign->title_trans }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            {{ $campaign->created_at->format('d/m/y') }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            {{ $campaign->updated_at->diffForHumans() }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex justify-center gap-2">
                                                {{-- flex justify-center gap-2 --}}
                                                {{-- inline-flex space-x-2 --}}
                                                <!-- Edit Button -->
                                                <a href="{{ route('dashboard.campaigns.edit', $campaign->id) }}"
                                                    class="w-9 h-9 flex items-center justify-center bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-md shadow hover:scale-105 transition {{ app()->getLocale() == 'ar' ? 'me-2' : '' }}">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>

                                                <!-- Delete Button -->
                                                <form
                                                    action="{{ route('dashboard.campaigns.destroy', $campaign->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" onclick="return confirm(@js(__('admin.confirm_delete')))"
                                                        class="w-9 h-9 flex items-center justify-center bg-gradient-to-br from-red-500 to-red-700 text-white rounded-md shadow hover:scale-105 transition">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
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
                        <div class="p-4">{{ $campaigns->links('pagination::tailwind') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

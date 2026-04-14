<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            User Management
        </h2>
    </x-slot>

    <div class="p-6">

        <!-- Tombol Tambah -->
        <a href="{{ route('user-management.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded">
            Tambah User
        </a>

        <!-- Tabel -->
        <div class="mt-4">
            <table class="min-w-full bg-white border">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border">No</th>
                        <th class="py-2 px-4 border">Nama</th>
                        <th class="py-2 px-4 border">Email</th>
                        <th class="py-2 px-4 border">Kelas</th>
                        <th class="py-2 px-4 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $index => $user)
                        <tr>
                            <td class="border px-4 py-2">
                                {{ $index + 1 }}
                            </td>

                            <td class="border px-4 py-2">
                                {{ $user->name }}
                            </td>

                            <td class="border px-4 py-2">
                                {{ $user->email }}
                            </td>

                            <td class="border px-4 py-2">
                                {{ $user->kelas->nama_kelas ?? '-' }}
                            </td>

                            <td class="border px-4 py-2">
                                <!-- Edit -->
                                <a href="{{ route('user-management.edit', $user->id) }}" 
                                   class="bg-yellow-400 px-2 py-1 rounded">
                                    Edit
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('user-management.destroy', $user->id) }}" 
                                      method="POST" 
                                      class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Yakin hapus?')" 
                                            class="bg-red-500 text-white px-2 py-1 rounded">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $users->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
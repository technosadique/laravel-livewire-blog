<div class="max-w-3xl mx-auto mt-10">

    @if (session('success'))
        <p class="text-green-600 mb-4">{{ session('success') }}</p>
    @endif

    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}" class="space-y-4">

    <input type="text" wire:model="title" placeholder="Title" class="w-full border px-3 py-2 rounded">

    @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

    <textarea wire:model="body" placeholder="Body" class="w-full border px-3 py-2 rounded"></textarea>

    @error('body') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

    <div class="flex space-x-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            {{ $isEdit ? 'Update' : 'Save' }}
        </button>

        @if($isEdit)
            <button type="button"
                    wire:click="resetForm"
                    class="bg-gray-500 text-white px-4 py-2 rounded">
                Cancel
            </button>
        @endif
    </div>
</form>


    <hr class="my-6">

    <h2 class="text-xl font-bold mb-3">Blogs</h2>

    <table class="min-w-full border border-gray-300 mt-6">
		<thead class="bg-gray-100">
			<tr>
				<th class="border px-4 py-2 text-left">#</th>
				<th class="border px-4 py-2 text-left">Title</th>
				<th class="border px-4 py-2 text-left">Body</th>
				<th class="border px-4 py-2">Action</th>
			</tr>
		</thead>

		<tbody>
			@forelse ($blogs as $row)
				<tr class="hover:bg-gray-50">
					<td class="border px-4 py-2">
						{{ $row->id }}
					</td>
					<td class="border px-4 py-2 font-semibold">
						{{ $row->title }}
					</td>
					<td class="border px-4 py-2">
						{{ $row->body }}
					</td>
					<td class="border px-4 py-2 space-x-2">
						<button wire:click="edit({{ $row->id }})" class="bg-blue-500 text-white px-3 py-1 rounded">Edit</button>

						<button wire:click="confirmDelete({{ $row->id }})"	class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>

						@if($deleteId === $row->id)
						<div class="mt-2 text-sm text-red-600">Are you sure?<button wire:click="delete({{ $row->id }})"class="ml-2 bg-red-600 text-white px-2 py-1 rounded">
						Yes
						</button>
						<button wire:click="$set('deleteId', null)"	class="ml-2 bg-gray-500 text-white px-2 py-1 rounded">
						No
						</button>
						</div>
						@endif
						</td>
				</tr>
			@empty
				<tr>
					<td colspan="3" class="border px-4 py-2 text-center text-gray-500">
						No blogs found
					</td>
				</tr>
			@endforelse
		</tbody>
	</table>
</div>

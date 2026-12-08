{{-- Shared form partial — Modern Light --}}

{{-- Room Name --}}
<div>
    <label for="name" class="block text-sm font-bold text-[#334155] mb-2">
        Room Name <span class="text-red-500">*</span>
    </label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $room->name ?? '') }}"
           required maxlength="255"
           placeholder="e.g., Dewan Mutiara"
           class="auth-input pl-4 pr-4 {{ $errors->has('name') ? 'is-error' : '' }}">
    @error('name')
        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- Capacity --}}
<div>
    <label for="capacity" class="block text-sm font-bold text-[#334155] mb-2">
        Capacity <span class="text-red-500">*</span>
    </label>
    <input type="number" id="capacity" name="capacity"
           value="{{ old('capacity', $room->capacity ?? '') }}"
           required min="1"
           placeholder="e.g., 30"
           class="auth-input pl-4 pr-4 {{ $errors->has('capacity') ? 'is-error' : '' }}">
    @error('capacity')
        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- PIC --}}
<div>
    <label for="pic" class="block text-sm font-bold text-[#334155] mb-2">
        Unit/Dept in Charge <span class="text-[#94a3b8] font-medium">(optional)</span>
    </label>
    <input type="text" id="pic" name="pic"
           value="{{ old('pic', $room->pic ?? '') }}"
           maxlength="255"
           placeholder="Management Unit"
           class="auth-input pl-4 pr-4">
    @error('pic')
        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- PIC Email --}}
<div>
    <label for="pic_email" class="block text-sm font-bold text-[#334155] mb-2">
        Unit/Dept Email <span class="text-[#94a3b8] font-medium">(optional)</span>
    </label>
    <input type="email" id="pic_email" name="pic_email"
           value="{{ old('pic_email', $room->pic_email ?? '') }}"
           placeholder="adminhpd@moh.gov.my"
           class="auth-input pl-4 pr-4">
    @error('pic_email')
        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- Building --}}
<div>
    <label for="building" class="block text-sm font-bold text-[#334155] mb-2">
        Building <span class="text-[#94a3b8] font-medium">(optional)</span>
    </label>
    <input type="text" id="building" name="building"
           value="{{ old('building', $room->building ?? '') }}"
           maxlength="255"
           placeholder="e.g., Kompleks Pengurusan"
           class="auth-input pl-4 pr-4">
    @error('building')
        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- Description --}}
<div>
    <label for="description" class="block text-sm font-bold text-[#334155] mb-2">
        Description <span class="text-[#94a3b8] font-medium">(optional)</span>
    </label>
    <textarea id="description" name="description" rows="3"
              placeholder="Describe the room overview, layout, etc."
              class="auth-input pl-4 pr-4 resize-none">{{ old('description', $room->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- Room Facilities --}}
@php
    $defaultFacilities = [
        ['name' => 'Chairs (Kerusi)', 'qty' => ''],
        ['name' => 'Tables (Meja)', 'qty' => ''],
        ['name' => 'Projector', 'qty' => ''],
        ['name' => 'PC / Desktop', 'qty' => ''],
        ['name' => 'PA System', 'qty' => ''],
    ];
    $existingFacilities = old('facilities', isset($room) && is_array($room->facilities) && count($room->facilities) > 0
        ? $room->facilities
        : $defaultFacilities);
@endphp

<div class="p-5 bg-[#fafbff] border border-[#eef1f8] rounded-2xl">
    <div class="flex items-center justify-between mb-3">
        <div>
            <label class="block text-sm font-bold text-[#334155]">
                Room Facilities <span class="text-[#94a3b8] font-medium">(optional)</span>
            </label>
            <p class="text-xs text-[#94a3b8] mt-0.5">Specify quantity available (leave blank or 0 if not available).</p>
        </div>
        <button type="button" onclick="addFacilityRow()"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-purple-100 hover:bg-purple-200 text-xs font-bold text-purple-700 transition-colors cursor-pointer">
            + Add Item
        </button>
    </div>

    <div id="facilities-container" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        @foreach($existingFacilities as $idx => $fac)
            @php
                $facName = is_array($fac) ? ($fac['name'] ?? '') : $fac;
                $facQty  = is_array($fac) ? ($fac['qty'] ?? '') : '';
            @endphp
            <div class="facility-row flex items-center gap-2 bg-white p-2.5 rounded-xl border border-[#e2e7f0]">
                <input type="text" name="facilities[{{ $idx }}][name]"
                       value="{{ $facName }}"
                       placeholder="Equipment name (e.g., Whiteboard)"
                       class="w-full text-sm font-semibold text-[#334155] bg-transparent border-0 focus:ring-0 px-2">
                <input type="number" name="facilities[{{ $idx }}][qty]"
                       value="{{ $facQty }}"
                       min="0" placeholder="Qty"
                       class="w-20 text-sm font-bold text-center text-[#0f1419] bg-[#fafbff] border border-[#e2e7f0] rounded-lg py-1.5 px-2 focus:border-purple-500 focus:ring-0">
                <button type="button" onclick="this.closest('.facility-row').remove()"
                        class="p-1.5 text-[#94a3b8] hover:text-red-500 transition-colors cursor-pointer" title="Remove">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endforeach
    </div>
</div>

{{-- Active Toggle --}}
<div class="flex items-center gap-3 p-4 bg-[#fafbff] border border-[#eef1f8] rounded-xl">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1"
           {{ old('is_active', isset($room) ? $room->is_active : true) ? 'checked' : '' }}
           class="h-5 w-5 rounded border-[#cbd2e0] text-purple-600 cursor-pointer accent-purple-600">
    <label for="is_active" class="text-sm font-bold text-[#334155] cursor-pointer">
        Room is active (visible to users for booking)
    </label>
</div>

{{-- Images Upload (Boleh Pilih Berkali-kali + Preview + Draft) --}}
<div class="pt-4 border-t border-[#eef1f8]">
    <div class="flex items-center justify-between mb-2">
        <label class="block text-sm font-bold text-[#334155]">
            Upload Images <span class="text-[#94a3b8] font-medium">(can add multiple times before saving)</span>
        </label>
        <span id="draft-badge" class="hidden text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700">
            Draft unsaved
        </span>
    </div>

    <input type="file" id="images" name="images[]" multiple accept="image/*" class="hidden">

    <div class="flex items-center gap-3 p-3 bg-[#fafbff] rounded-xl border border-[#e2e7f0]">
        <button type="button" onclick="document.getElementById('image-picker').click()"
                class="py-2 px-4 rounded-xl text-sm font-bold bg-purple-100 text-purple-700 hover:bg-purple-200 transition-colors cursor-pointer">
            + Select Images
        </button>
        <span id="selected-count" class="text-sm text-[#64748b] font-medium">No new images selected</span>
    </div>
    <input type="file" id="image-picker" multiple accept="image/*" class="hidden">

    <p class="mt-2 text-xs text-[#94a3b8] font-medium">Max size: 2MB per image · JPG, PNG, WebP. Click "+ Select Images" again to add more photos.</p>

    @error('images.*')
        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
    @enderror

    {{-- Preview Gambar Baharu (Belum Save) --}}
    <div id="new-images-preview-wrapper" class="hidden mt-5">
        <h4 class="text-xs font-bold text-purple-600 uppercase tracking-widest mb-3">New Images Ready to Upload (Preview)</h4>
        <div id="new-images-preview" class="grid grid-cols-2 md:grid-cols-4 gap-3"></div>
    </div>

    {{-- Gambar Sedia Ada Dalam Database --}}
    @if(isset($room) && $room->images && count($room->images) > 0)
        <div class="mt-6">
            <h4 class="text-xs font-bold text-[#94a3b8] uppercase tracking-widest mb-3">Current Saved Images</h4>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach($room->images as $imagePath)
                    <div class="relative group aspect-video rounded-xl bg-[#fafbff] border border-[#eef1f8] overflow-hidden">
                        <img src="{{ $room->imageUrl($imagePath) }}" alt="Room Image" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-[#0f1419]/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <button type="button"
                                    onclick="if(confirm('Delete this image?')) { document.getElementById('delete-image-{{ $loop->index }}').submit(); }"
                                    class="bg-red-500 hover:bg-red-600 text-white p-2.5 rounded-xl shadow-lg transition-colors cursor-pointer">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
    // 1. Tambah baris fasiliti dinamik
    let facilityIndex = {{ count($existingFacilities) }};
    function addFacilityRow() {
        const container = document.getElementById('facilities-container');
        const row = document.createElement('div');
        row.className = 'facility-row flex items-center gap-2 bg-white p-2.5 rounded-xl border border-[#e2e7f0]';
        row.innerHTML = `
            <input type="text" name="facilities[${facilityIndex}][name]" placeholder="Equipment name"
                   class="w-full text-sm font-semibold text-[#334155] bg-transparent border-0 focus:ring-0 px-2">
            <input type="number" name="facilities[${facilityIndex}][qty]" min="0" placeholder="Qty"
                   class="w-20 text-sm font-bold text-center text-[#0f1419] bg-[#fafbff] border border-[#e2e7f0] rounded-lg py-1.5 px-2 focus:border-purple-500 focus:ring-0">
            <button type="button" onclick="this.closest('.facility-row').remove()"
                    class="p-1.5 text-[#94a3b8] hover:text-red-500 transition-colors cursor-pointer" title="Remove">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        `;
        container.appendChild(row);
        facilityIndex++;
    }

    // 2. Kumpul gambar berkali-kali menggunakan DataTransfer
    const picker = document.getElementById('image-picker');
    const actualInput = document.getElementById('images');
    const previewWrapper = document.getElementById('new-images-preview-wrapper');
    const previewGrid = document.getElementById('new-images-preview');
    const countLabel = document.getElementById('selected-count');
    const draftBadge = document.getElementById('draft-badge');
    let fileBuffer = new DataTransfer();

    picker.addEventListener('change', function () {
        for (const file of this.files) {
            fileBuffer.items.add(file);
        }
        actualInput.files = fileBuffer.files;
        this.value = '';
        renderNewPreviews();
    });

    function removeBufferedFile(index) {
        const updatedBuffer = new DataTransfer();
        Array.from(fileBuffer.files).forEach((file, i) => {
            if (i !== index) updatedBuffer.items.add(file);
        });
        fileBuffer = updatedBuffer;
        actualInput.files = fileBuffer.files;
        renderNewPreviews();
    }

    function renderNewPreviews() {
        previewGrid.innerHTML = '';
        const files = Array.from(fileBuffer.files);

        if (files.length === 0) {
            previewWrapper.classList.add('hidden');
            countLabel.textContent = 'No new images selected';
            draftBadge.classList.add('hidden');
            return;
        }

        previewWrapper.classList.remove('hidden');
        draftBadge.classList.remove('hidden');
        countLabel.textContent = `${files.length} new image(s) queued`;

        files.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const card = document.createElement('div');
                card.className = 'relative group aspect-video rounded-xl bg-[#fafbff] border-2 border-purple-300 overflow-hidden';
                card.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover">
                    <span class="absolute top-2 left-2 bg-purple-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-md">New</span>
                    <button type="button" onclick="removeBufferedFile(${index})"
                            class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white p-1.5 rounded-lg shadow cursor-pointer">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                `;
                previewGrid.appendChild(card);
            };
            reader.readAsDataURL(file);
        });
    }

    // 3. Auto-save draf teks ke localStorage supaya tak hilang jika belum save
    const draftKey = 'room_form_draft_{{ $room->id ?? "create" }}';
    const formEl = actualInput.closest('form');
    const textFields = ['name', 'capacity', 'pic', 'pic_email', 'building', 'description'];

    window.addEventListener('DOMContentLoaded', () => {
        const saved = JSON.parse(localStorage.getItem(draftKey) || '{}');
        textFields.forEach(id => {
            const el = document.getElementById(id);
            if (el && saved[id] && !el.value) el.value = saved[id];
        });
    });

    textFields.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', () => {
                const current = JSON.parse(localStorage.getItem(draftKey) || '{}');
                current[id] = el.value;
                localStorage.setItem(draftKey, JSON.stringify(current));
                draftBadge.classList.remove('hidden');
            });
        }
    });

    if (formEl) {
        formEl.addEventListener('submit', () => localStorage.removeItem(draftKey));
    }
</script>
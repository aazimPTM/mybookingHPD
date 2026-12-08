{{-- Shared form partial for create & edit user — Modern Light --}}

<style>
    .switch { position: relative; display: inline-block; width: 52px; height: 28px; }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd2e0; transition: .3s; border-radius: 34px; }
    .slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 4px; bottom: 4px; background-color: white; transition: .3s; border-radius: 50%; box-shadow: 0 1px 3px rgba(0,0,0,0.2); }
    input:checked + .slider { background: linear-gradient(135deg, #7c3aed, #6366f1); }
    input:checked + .slider:before { transform: translateX(24px); }
</style>

{{-- Name --}}
<div>
    <label for="name" class="block text-sm font-bold text-[#334155] mb-2">Name <span class="text-red-500">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required maxlength="255"
           placeholder="e.g., Ahmad Fauzi"
           class="auth-input pl-4 pr-4 {{ $errors->has('name') ? 'is-error' : '' }}">
    @error('name')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
</div>

{{-- Email --}}
<div>
    <label for="email" class="block text-sm font-bold text-[#334155] mb-2">Email <span class="text-red-500">*</span></label>
    <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
           placeholder="user@moh.gov.my"
           class="auth-input pl-4 pr-4 {{ $errors->has('email') ? 'is-error' : '' }}">
    @error('email')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
</div>

{{-- Phone --}}
<div>
    <label for="phone" class="block text-sm font-bold text-[#334155] mb-2">Phone Number <span class="text-red-500">*</span></label>
    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}" required
           placeholder="0123456789"
           class="auth-input pl-4 pr-4 {{ $errors->has('phone') ? 'is-error' : '' }}">
    @error('phone')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
</div>

{{-- Office Ext --}}
<div>
    <label for="office_no" class="block text-sm font-bold text-[#334155] mb-2">Ext <span class="text-[#94a3b8] font-medium">(optional)</span></label>
    <input type="text" id="office_no" name="office_no" value="{{ old('office_no', $user->office_no ?? '') }}"
           placeholder="301"
           class="auth-input pl-4 pr-4">
    @error('office_no')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
</div>

{{-- Password --}}
<div>
    <label for="password" class="block text-sm font-bold text-[#334155] mb-2">
        {!! $user ? 'New Password <span class="text-[#94a3b8] font-medium">(leave blank to keep current)</span>' : 'Password <span class="text-red-500">*</span>' !!}
    </label>
    <div class="relative">
        <input type="password" id="password" name="password" {{ $user ? '' : 'required' }}
               minlength="8"
               autocomplete="new-password"
               placeholder="{{ $user ? 'Enter new password (min. 8 characters)' : 'Min. 8 characters' }}"
               class="auth-input pl-4 pr-12 {{ $errors->has('password') ? 'is-error' : '' }}">
        <button type="button" onclick="toggleUserPassword()"
                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#94a3b8] hover:text-purple-600 transition-colors cursor-pointer"
                title="Show / Hide Password">
            <svg id="eye-icon-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            <svg id="eye-icon-closed" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
            </svg>
        </button>
    </div>
    @error('password')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
</div>

{{-- Is Admin Toggle --}}
<div class="flex items-center gap-3 p-4 bg-purple-50 border border-purple-200 rounded-xl">
    <input type="hidden" name="is_admin" value="0">
    <input type="checkbox" id="is_admin" name="is_admin" value="1"
           {{ old('is_admin', isset($user) ? $user->is_admin : false) ? 'checked' : '' }}
           onchange="toggleAdminFields(this.checked)"
           class="h-5 w-5 rounded border-purple-300 text-purple-600 cursor-pointer accent-purple-600">
    <label for="is_admin" class="text-sm font-bold text-purple-800 cursor-pointer">
        This user is an Admin (PIC Bilik)
    </label>
</div>

{{-- Assigned Rooms --}}
<div id="assigned-rooms-section" style="{{ old('is_admin', isset($user) ? $user->is_admin : false) ? '' : 'display: none;' }}" class="mt-4 pt-4 border-t border-[#eef1f8]">
    <label class="block text-sm font-bold text-[#334155] mb-2">
        Assigned Rooms <span class="text-red-500">*</span>
        <span class="text-[#94a3b8] text-xs font-medium block mt-1">Select which rooms this admin can manage</span>
    </label>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 bg-[#fafbff] rounded-xl p-4 border border-[#eef1f8] max-h-60 overflow-y-auto">
        @foreach($rooms as $room)
            <label class="flex items-center gap-2.5 p-2.5 rounded-lg hover:bg-purple-50 transition-colors cursor-pointer border border-transparent hover:border-purple-200">
                <input type="checkbox" name="assigned_rooms[]" value="{{ $room->id }}"
                       {{ in_array($room->id, old('assigned_rooms', isset($user) ? $user->assigned_rooms ?? [] : [])) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-[#cbd2e0] text-purple-600 cursor-pointer accent-purple-600">
                <span class="text-sm font-medium text-[#334155]">
                    {{ $room->name }}
                    <span class="text-xs text-[#94a3b8] block font-normal">{{ $room->building ?? 'No building' }}</span>
                </span>
            </label>
        @endforeach
    </div>
    @error('assigned_rooms')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
</div>

{{-- Description --}}
<div>
    <label for="description" class="block text-sm font-bold text-[#334155] mb-2">Description <span class="text-[#94a3b8] font-medium">(optional)</span></label>
    <textarea id="description" name="description" rows="3" placeholder="User's department, office location, etc."
              class="auth-input pl-4 pr-4 resize-none">{{ old('description', $user->description ?? '') }}</textarea>
    @error('description')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
</div>

{{-- Active Toggle --}}
<div class="flex items-center justify-between p-4 bg-[#fafbff] border border-[#eef1f8] rounded-xl">
    <div>
        <p class="text-sm font-bold text-[#334155]">Account Status</p>
        <p class="text-xs text-[#94a3b8] mt-0.5 font-medium">Toggle to activate or deactivate this account</p>
    </div>
    <label class="switch">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', isset($user) ? $user->is_active : true) ? 'checked' : '' }}>
        <span class="slider"></span>
    </label>
</div>

<script>
    function toggleAdminFields(isAdmin) {
        const section = document.getElementById('assigned-rooms-section');
        if (isAdmin) {
            section.style.display = 'block';
        } else {
            section.style.display = 'none';
            document.querySelectorAll('input[name="assigned_rooms[]"]').forEach(cb => cb.checked = false);
        }
    }

    function toggleUserPassword() {
        const input = document.getElementById('password');
        const eyeOpen = document.getElementById('eye-icon-open');
        const eyeClosed = document.getElementById('eye-icon-closed');

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    }
</script>
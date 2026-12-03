<div class="form-grid">
    <label>Full name<input name="full_name" value="{{ old('full_name', $user->full_name) }}" maxlength="100" required placeholder="User name"></label>
    <label>Username<input name="username" value="{{ old('username', $user->username) }}" maxlength="50" autocomplete="username" required placeholder="username"></label>
    <label>Password <span class="field-hint">{{ $user->exists ? 'Leave blank to keep current password' : 'At least 8 characters' }}</span><input type="password" name="password" {{ $user->exists ? '' : 'required' }} minlength="8" autocomplete="new-password"></label>
    <label>Confirm password<input type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }} minlength="8" autocomplete="new-password"></label>
    <label class="span-two">Avatar <span class="field-hint">Optional · image up to 5 MB</span><input type="file" name="avatar" accept="image/*">@if($user->avatar)<img class="upload-preview avatar-preview" src="{{ Storage::url($user->avatar) }}" alt="Current avatar">@endif</label>
</div>
<div class="form-actions"><a class="button secondary" href="{{ route('users.index') }}">Cancel</a><button type="submit" class="button primary">{{ $button }} <span>→</span></button></div>

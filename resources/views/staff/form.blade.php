<div class="form-grid">
    <label>Full name<input name="full_name" value="{{ old('full_name', $member->full_name) }}" maxlength="100" required placeholder="Staff member name"></label>
    <label>Username<input name="username" value="{{ old('username', $member->username) }}" maxlength="50" autocomplete="username" required placeholder="username"></label>
    <label>Password <span class="field-hint">{{ $member->exists ? 'Leave blank to keep current password' : 'At least 8 characters' }}</span><input type="password" name="password" {{ $member->exists ? '' : 'required' }} minlength="8" autocomplete="new-password"></label>
    <label>Confirm password<input type="password" name="password_confirmation" {{ $member->exists ? '' : 'required' }} minlength="8" autocomplete="new-password"></label>
    <label class="span-two">Avatar <span class="field-hint">Optional · image up to 5 MB</span><input type="file" name="avatar" accept="image/*">@if($member->avatar)<img class="upload-preview avatar-preview" src="{{ Storage::url($member->avatar) }}" alt="Current avatar">@endif</label>
</div>
<div class="form-actions"><a class="button secondary" href="{{ route('staff.index') }}">Cancel</a><button type="submit" class="button primary">{{ $button }} <span>→</span></button></div>

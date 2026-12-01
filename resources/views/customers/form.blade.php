<div class="form-grid">
    <label class="span-two">Full name<input name="full_name" value="{{ old('full_name', $customer->full_name) }}" maxlength="100" required placeholder="Customer name"></label>
    <label>Email address<input type="email" name="email" value="{{ old('email', $customer->email) }}" maxlength="100" required placeholder="name@example.com"></label>
    <label>Phone number <span class="field-hint">Optional</span><input name="phone" value="{{ old('phone', $customer->phone) }}" maxlength="20" placeholder="+1 555 000 0000"></label>
</div>
<div class="form-actions"><a class="button secondary" href="{{ route('customers.index') }}">Cancel</a><button type="submit" class="button primary">{{ $button }} <span>→</span></button></div>

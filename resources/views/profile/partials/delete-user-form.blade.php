<h2 class="h5 mb-2 text-danger">حذف الحساب</h2>
<p class="text-muted small">
    لو حذفت حسابك، كل بياناته هتتمسح نهائياً. اكتب كلمة المرور للتأكيد.
</p>

<form method="post" action="{{ route('profile.destroy') }}"
      onsubmit="return confirm('هل أنت متأكد من حذف الحساب نهائياً؟');">
    @csrf
    @method('delete')

    <div class="mb-3">
        <label for="delete_password" class="form-label">كلمة المرور</label>
        <input type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror"
               id="delete_password" name="password" placeholder="كلمة المرور">
        @error('password', 'userDeletion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-outline-danger">حذف الحساب</button>
</form>

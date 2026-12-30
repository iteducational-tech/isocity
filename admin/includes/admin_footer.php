  </div><!-- /.admin-content -->
</div><!-- /.admin-main -->

<script>
// ── Confirm delete ──────────────────────────────────────
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', function(e) {
    if (!confirm(this.dataset.confirm || 'Are you sure?')) e.preventDefault();
  });
});

// ── Auto-generate slug from name field ──────────────────
const nameField = document.getElementById('name_en');
const slugField = document.getElementById('slug');
if (nameField && slugField) {
  nameField.addEventListener('input', function () {
    if (!slugField.dataset.manual) {
      slugField.value = this.value
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s\-]/g, '')
        .replace(/[\s\-]+/g, '-')
        .replace(/^-+|-+$/g, '');
    }
  });
  slugField.addEventListener('input', () => { slugField.dataset.manual = '1'; });
}

// ── Dynamic specs rows ──────────────────────────────────
window.addSpec = function() {
  const tbody = document.getElementById('specsBody');
  if (!tbody) return;
  const row = document.createElement('tr');
  row.className = 'spec-row';
  row.innerHTML = `
    <td><input type="text" name="spec_key[]"   class="form-control" placeholder="e.g. Processor"></td>
    <td><input type="text" name="spec_value[]" class="form-control" placeholder="e.g. Intel Core i5"></td>
    <td><input type="text" name="spec_key_ar[]"   class="form-control" dir="rtl" placeholder="مثال: المعالج"></td>
    <td><input type="text" name="spec_value_ar[]" class="form-control" dir="rtl" placeholder="مثال: Intel Core i5"></td>
    <td><button type="button" class="btn-remove-spec" onclick="this.closest('tr').remove()">×</button></td>`;
  tbody.appendChild(row);
};

// ── Preview uploaded image ──────────────────────────────
document.querySelectorAll('input[type=file][data-preview]').forEach(inp => {
  inp.addEventListener('change', function() {
    const target = document.getElementById(this.dataset.preview);
    if (!target || !this.files[0]) return;
    target.src = URL.createObjectURL(this.files[0]);
    target.style.display = 'block';
  });
});
</script>
</body>
</html>

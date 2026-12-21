document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebar');
  const scrim = document.getElementById('mobileScrim');
  const closeMenu = () => { sidebar?.classList.remove('open'); scrim?.classList.remove('show'); };
  toggle?.addEventListener('click', () => { sidebar?.classList.toggle('open'); scrim?.classList.toggle('show'); });
  scrim?.addEventListener('click', closeMenu);

  document.querySelectorAll('.table-filter').forEach(input => input.addEventListener('input', () => {
    const table = input.closest('.panel')?.querySelector('tbody');
    const query = input.value.toLocaleLowerCase('id');
    table?.querySelectorAll('tr').forEach(row => { row.hidden = !row.textContent.toLocaleLowerCase('id').includes(query); });
  }));

  document.querySelectorAll('.edit-employee').forEach(button => button.addEventListener('click', () => {
    let record;
    try { record = JSON.parse(button.dataset.record); } catch { return; }
    for (const key of ['id','employee_code','full_name','email','department','position','employment_status','marital_status','base_salary','bank_name','bank_account_masked']) {
      const field = document.getElementById(key === 'id' ? 'employee_id' : key);
      if (field) field.value = record[key] ?? '';
    }
    document.getElementById('employeeForm')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }));
  document.querySelector('[data-scroll-form]')?.addEventListener('click', () => document.getElementById('employeeForm')?.scrollIntoView({ behavior: 'smooth', block: 'start' }));

  const search = document.getElementById('globalSearch');
  search?.addEventListener('input', () => {
    const q = search.value.toLocaleLowerCase('id');
    document.querySelectorAll('.nav-link').forEach(link => { link.hidden = q && !link.textContent.toLocaleLowerCase('id').includes(q); });
  });
  document.addEventListener('keydown', event => { if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') { event.preventDefault(); search?.focus(); } });
});

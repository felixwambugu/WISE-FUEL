document.addEventListener('DOMContentLoaded', () => {
  // Live preview of litres multiplied by price per litre.
  const litres = document.getElementById('litres');
  const price = document.getElementById('price');
  const total = document.getElementById('fuel-total');
  const updateTotal = () => {
    if (!litres || !price || !total) return;
    const amount = (Number(litres.value) || 0) * (Number(price.value) || 0);
    total.textContent = 'KSh ' + amount.toLocaleString('en-KE', {minimumFractionDigits: 2, maximumFractionDigits: 2});
  };
  litres?.addEventListener('input', updateTotal);
  price?.addEventListener('input', updateTotal);

  // Simple client-side table search.
  document.querySelectorAll('[data-table-search]').forEach(input => {
    input.addEventListener('input', () => {
      const table = document.getElementById(input.dataset.tableSearch);
      if (!table) return;
      const term = input.value.toLowerCase();
      table.querySelectorAll('tbody tr').forEach(row => {
        row.hidden = !row.textContent.toLowerCase().includes(term);
      });
    });
  });
});

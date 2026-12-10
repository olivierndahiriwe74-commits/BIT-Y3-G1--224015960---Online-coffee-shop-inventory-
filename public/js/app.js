document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  });

  document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
      }
    });
  });

  const search = document.getElementById('productSearch');
  const results = document.getElementById('productResults');
  const empty = document.getElementById('emptySearch');
  if (search && results) {
    let timer;
    search.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(async () => {
        try {
          const response = await fetch(`api/search_products.php?q=${encodeURIComponent(search.value)}`, {
            headers: {'Accept':'application/json'}
          });
          if (!response.ok) throw new Error('Search request failed');
          const data = await response.json();
          results.replaceChildren();
          data.results.forEach(product => {
            const row = document.createElement('tr');
            const cells = [
              `${product.name} #${product.product_id}`,
              product.category,
              product.stock,
              `${Number(product.price).toLocaleString()} RWF`,
              Number(product.stock) === 0 ? 'Out of stock' : (Number(product.stock) <= Number(product.reorder_level) ? 'Low stock' : 'In stock')
            ];
            cells.forEach((value, index) => {
              const cell = document.createElement('td');
              cell.textContent = value;
              if (index === 4) cell.className = Number(product.stock) === 0 || Number(product.stock) <= Number(product.reorder_level) ? 'text-danger' : 'text-success';
              row.appendChild(cell);
            });
            if (data.can_manage) {
              const action = document.createElement('td');
              const link = document.createElement('a');
              link.className = 'btn tiny light';
              link.href = `index.php?page=products&edit=${encodeURIComponent(product.product_id)}`;
              link.textContent = 'Edit';
              action.appendChild(link);
              row.appendChild(action);
            }
            results.appendChild(row);
          });
          empty.hidden = data.results.length !== 0;
        } catch (error) {
          empty.hidden = false;
          empty.textContent = 'Live search is temporarily unavailable.';
        }
      }, 250);
    });
  }

  document.querySelectorAll('[data-filter-table]').forEach(input => {
    input.addEventListener('input', () => {
      const table = document.getElementById(input.dataset.filterTable);
      if (!table) return;
      const query = input.value.toLowerCase();
      table.querySelectorAll('tbody tr').forEach(row => {
        row.hidden = !row.textContent.toLowerCase().includes(query);
      });
    });
  });
});

// Show supplier only for incoming stock movements.
document.addEventListener('DOMContentLoaded', () => {
  const typeSelect = document.querySelector('select[name="type"]');
  const supplierField = document.getElementById('supplierField');
  const supplierSelect = supplierField?.querySelector('select');
  if (!typeSelect || !supplierField) return;
  const updateSupplierField = () => {
    const incoming = typeSelect.value === 'IN';
    supplierField.hidden = !incoming;
    if (!incoming && supplierSelect) supplierSelect.value = '';
  };
  typeSelect.addEventListener('change', updateSupplierField);
  updateSupplierField();
});
